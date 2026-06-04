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

        $nipIndex = $this->columnIndex($header, ['nip']);
        $namaIndex = $this->columnIndex($header, ['nama']);
        $email1Index = $this->columnIndex($header, ['email1']);
        $email2Index = $this->columnIndex($header, ['email2']);

        $imported = 0;
        $skipped = 0;
        $errors = [];

        foreach (array_chunk($dataRows, $chunkSize, true) as $chunk) {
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
                    $rowNumber = $lineNumber + 2;

                    $nip = trim($row[$nipIndex] ?? '');
                    $nama = trim($row[$namaIndex] ?? '');
                    $email1 = $this->normalizeEmail($row[$email1Index] ?? '');
                    $email2Raw = $this->normalizeEmail($row[$email2Index] ?? '');

                    if ($nip === '' || $nama === '') {
                        $skipped++;
                        continue;
                    }

                    if ($email1 === '' && $email2Raw === '') {
                        $skipped++;
                        continue;
                    }

                    $email = $email1 !== '' ? $email1 : $email2Raw;
                    $email2 = null;

                    if ($email1 !== '' && $email2Raw !== '') {
                        $email2 = $email2Raw;
                    }

                    if (strlen($nip) > self::NIP_MAX_LENGTH) {
                        $errors[$rowNumber] = "NIP terlalu panjang ({$nip})";
                        $skipped++;
                        continue;
                    }

                    if ($this->isDuplicate($email, $nip)) {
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
                            'jenis_pegawai' => null,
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

    private function normalizeEmail(string $value): string
    {
        return Str::lower(trim($value));
    }

    private function isDuplicate(string $email, string $nip): bool
    {
        if (Pegawai::where('nip', $nip)->exists()) {
            return true;
        }

        return User::query()
            ->where('email', $email)
            ->orWhere('email2', $email)
            ->exists();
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
