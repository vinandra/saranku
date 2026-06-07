<?php

namespace App\Services\Imports;

use Generator;
use RuntimeException;

class CsvReader
{
    public function assertReadable(string $path): void
    {
        if (! is_file($path) || ! is_readable($path)) {
            throw new RuntimeException("File tidak ditemukan atau tidak bisa dibaca: {$path}");
        }
    }

    public function countDataRows(string $path): int
    {
        $this->assertReadable($path);

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("Gagal membuka file: {$path}");
        }

        $count = 0;

        while (fgets($handle) !== false) {
            $count++;
        }

        fclose($handle);

        return max(0, $count - 1);
    }

    /**
     * @return array<int, string>
     */
    public function readHeader(string $path): array
    {
        $this->assertReadable($path);

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("Gagal membuka file: {$path}");
        }

        $header = fgetcsv($handle);
        fclose($handle);

        if ($header === false) {
            throw new RuntimeException("File CSV kosong: {$path}");
        }

        return $header;
    }

    /**
     * Baca CSV baris demi baris, dikembalikan per batch tanpa memuat seluruh file ke memori.
     *
     * @return Generator<int, array<int, array<int, string>>, mixed, void>
     */
    public function batches(string $path, int $batchSize): Generator
    {
        $this->assertReadable($path);

        $handle = fopen($path, 'r');

        if ($handle === false) {
            throw new RuntimeException("Gagal membuka file: {$path}");
        }

        fgetcsv($handle);

        $batch = [];
        $lineNumber = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $lineNumber++;

            if ($this->isEmptyRow($row)) {
                continue;
            }

            $batch[$lineNumber] = $row;

            if (count($batch) >= $batchSize) {
                yield $batch;
                $batch = [];
            }
        }

        fclose($handle);

        if ($batch !== []) {
            yield $batch;
        }
    }

    /**
     * @param  array<int, string|null>|false  $row
     */
    private function isEmptyRow(array|false $row): bool
    {
        if ($row === false) {
            return true;
        }

        return array_filter($row, static fn ($value) => trim((string) $value) !== '') === [];
    }
}
