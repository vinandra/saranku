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
        private readonly XlsxReader $reader = new XlsxReader(),
    ) {}

    /**
     * @return array{imported: int, skipped: int, errors: array<int, string>}
     */
    public function import(string $path, int $chunkSize = 500): array
    {
        $rows = $this->reader->readRows($path);
        $header = array_map('strtolower', array_map('trim', $rows[0] ?? []));
        $dataRows = array_slice($rows, 1);

        $nimIndex = $this->columnIndex($header, ['nim']);
        $namaIndex = $this->columnIndex($header, ['nama']);
        $emailIndex = $this->columnIndex($header, ['email_mhs', 'email']);
        $statusIndex = $this->columnIndex($header, ['status_akademik', 'status']);

        $imported = 0;
        $skipped = 0;
        $errors = [];

        foreach (array_chunk($dataRows, $chunkSize, true) as $chunk) {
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
                    $rowNumber = $lineNumber + 2;

                    $nim = trim($row[$nimIndex] ?? '');
                    $nama = trim($row[$namaIndex] ?? '');
                    $email = Str::lower(trim($row[$emailIndex] ?? ''));
                    $statusRaw = trim($row[$statusIndex] ?? '');

                    if ($nim === '' || $nama === '' || $email === '') {
                        $skipped++;
                        continue;
                    }

                    if (strlen($nim) > 20) {
                        $errors[$rowNumber] = "NIM terlalu panjang ({$nim})";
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
                        $errors[$rowNumber] = $exception->getMessage();
                        $skipped++;
                    }
                }
            });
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
