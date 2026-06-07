<?php

namespace App\Services\Imports;

use App\Models\Mahasiswa;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MahasiswaImporter
{
    public function __construct(
        private readonly CsvReader $reader = new CsvReader(),
    ) {}

    /**
     * @param  callable(int, int, int): void|null  $onProgress  (processed, imported, skipped)
     * @return array{imported: int, skipped: int, errors: array<int, string>}
     */
    public function import(string $path, int $chunkSize = 500, ?callable $onProgress = null): array
    {
        $this->reader->assertReadable($path);

        $header = array_map('strtolower', array_map('trim', $this->reader->readHeader($path)));

        $nimIndex = $this->columnIndex($header, ['nim']);
        $namaIndex = $this->columnIndex($header, ['nama']);
        $emailIndex = $this->columnIndex($header, ['email_mhs', 'email']);
        $statusIndex = $this->columnIndex($header, ['status_akademik', 'status']);

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $processed = 0;

        foreach ($this->reader->batches($path, $chunkSize) as $chunk) {
            DB::transaction(function () use (
                $chunk,
                $nimIndex,
                $namaIndex,
                $emailIndex,
                $statusIndex,
                &$imported,
                &$skipped,
                &$errors
            ) {
                foreach ($chunk as $lineNumber => $row) {
                    $nim = trim($row[$nimIndex] ?? '');
                    $nama = trim($row[$namaIndex] ?? '');
                    $email = Str::lower(trim($row[$emailIndex] ?? ''));
                    $statusRaw = trim($row[$statusIndex] ?? '');

                    if ($nim === '' || $nama === '' || $email === '') {
                        $skipped++;
                        continue;
                    }

                    if (strlen($nim) > 20) {
                        $errors[$lineNumber] = "NIM terlalu panjang ({$nim})";
                        $skipped++;
                        continue;
                    }

                    if (User::where('email', $email)->exists() || Mahasiswa::where('nim', $nim)->exists()) {
                        $skipped++;
                        continue;
                    }

                    try {
                        $user = User::create([
                            'role_id' => Role::ROLE_USER,
                            'nama' => Str::limit($nama, 100, ''),
                            'email' => Str::limit($email, 100, ''),
                            'jenis_kelamin' => null,
                            'tanggal_lahir' => null,
                        ]);

                        Mahasiswa::create([
                            'user_id' => $user->id,
                            'nim' => $nim,
                            'fakultas' => null,
                            'prodi' => null,
                            'status_mahasiswa' => $this->mapStatus($statusRaw),
                        ]);

                        $imported++;
                    } catch (\Throwable $exception) {
                        $errors[$lineNumber] = $exception->getMessage();
                        $skipped++;
                    }
                }
            });

            $processed += count($chunk);

            if ($onProgress !== null) {
                $onProgress($processed, $imported, $skipped);
            }
        }

        return compact('imported', 'skipped', 'errors');
    }

    private function mapStatus(string $status): ?string
    {
        $normalized = Str::lower(trim($status));

        return match ($normalized) {
            'aktif' => 'Aktif',
            'mangkir' => 'Mangkir',
            'lulus' => 'Lulus',
            'keluar' => 'Keluar',
            'do', 'drop out', 'dropout' => 'Keluar',
            default => in_array($status, ['Aktif', 'Mangkir', 'Lulus', 'Keluar'], true) ? $status : null,
        };
    }

    /**
     * @param  array<int, string>  $header
     * @param  array<int, string>  $candidates
     */
    private function columnIndex(array $header, array $candidates): int
    {
        foreach ($candidates as $name) {
            $index = array_search($name, $header, true);
            if ($index !== false) {
                return $index;
            }
        }

        throw new \InvalidArgumentException('Kolom tidak ditemukan: '.implode(', ', $candidates));
    }
}
