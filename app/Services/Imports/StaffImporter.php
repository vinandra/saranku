<?php

namespace App\Services\Imports;

use App\Models\Pegawai;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StaffImporter
{
    private const NIP_MAX_LENGTH = 35;

    private const JENIS_PEGAWAI = 'dosen';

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

        $nipIndex = $this->columnIndex($header, ['nip']);
        $namaIndex = $this->columnIndex($header, ['nama']);
        $email1Index = $this->columnIndex($header, ['email1']);
        $email2Index = $this->columnIndex($header, ['email2']);

        $imported = 0;
        $skipped = 0;
        $errors = [];
        $processed = 0;

        foreach ($this->reader->batches($path, $chunkSize) as $chunk) {
            DB::transaction(function () use (
                $chunk,
                $nipIndex,
                $namaIndex,
                $email1Index,
                $email2Index,
                &$imported,
                &$skipped,
                &$errors
            ) {
                foreach ($chunk as $lineNumber => $row) {
                    $nip = trim($row[$nipIndex] ?? '');
                    $nama = trim($row[$namaIndex] ?? '');
                    $email1 = $this->normalizeEmail($row[$email1Index] ?? '');
                    $email2Raw = $this->normalizeEmail($row[$email2Index] ?? '');

                    if ($nip === '' || $nama === '') {
                        $skipped++;
                        continue;
                    }

                    $email = $email1 !== '' ? $email1 : $email2Raw;
                    $email2 = null;

                    if ($email1 !== '' && $email2Raw !== '' && $email1 !== $email2Raw) {
                        $email2 = $email2Raw;
                    }

                    if (strlen($nip) > self::NIP_MAX_LENGTH) {
                        $errors[$lineNumber] = "NIP terlalu panjang ({$nip})";
                        $skipped++;
                        continue;
                    }

                    $existingPegawai = Pegawai::where('nip', $nip)->first();
                    if ($existingPegawai !== null) {
                        if ($existingPegawai->jenis_pegawai !== self::JENIS_PEGAWAI) {
                            $existingPegawai->update(['jenis_pegawai' => self::JENIS_PEGAWAI]);
                            $imported++;
                        } else {
                            $skipped++;
                        }

                        continue;
                    }

                    if ($email === '') {
                        $email = $this->generateEmailFromNip($nip);
                    }

                    if ($this->isDuplicateEmail($email)) {
                        $skipped++;
                        continue;
                    }

                    try {
                        $user = User::create([
                            'role_id' => Role::ROLE_USER,
                            'nama' => Str::limit($nama, 100, ''),
                            'email' => Str::limit($email, 100, ''),
                            'email2' => $email2 !== null ? Str::limit($email2, 100, '') : null,
                            'jenis_kelamin' => null,
                            'tanggal_lahir' => null,
                        ]);

                        Pegawai::create([
                            'user_id' => $user->id,
                            'departemen_id' => null,
                            'nip' => $nip,
                            'jenis_pegawai' => self::JENIS_PEGAWAI,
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

    private function normalizeEmail(string $value): string
    {
        $normalized = Str::lower(trim($value));

        if ($normalized === '' || $normalized === '-') {
            return '';
        }

        return $normalized;
    }

    private function isDuplicateEmail(string $email): bool
    {
        return User::query()
            ->where('email', $email)
            ->orWhere('email2', $email)
            ->exists();
    }

    private function generateEmailFromNip(string $nip): string
    {
        $local = str_replace('.', '', $nip);
        $candidate = Str::limit("{$local}@dsn.dinus.ac.id", 100, '');
        $suffix = 1;

        while ($this->isDuplicateEmail($candidate)) {
            $candidate = Str::limit("{$local}{$suffix}@dsn.dinus.ac.id", 100, '');
            $suffix++;
        }

        return $candidate;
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
