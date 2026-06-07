<?php

namespace App\Console\Commands;

use App\Services\Imports\CsvReader;
use App\Services\Imports\MahasiswaImporter;
use Illuminate\Console\Command;

class ImportMahasiswaCommand extends Command
{
    protected $signature = 'import:mahasiswa
                            {--path=storage/imports/mhs.csv : Path file CSV mahasiswa}
                            {--chunk=500 : Jumlah baris per transaksi}';

    protected $description = 'Import data mahasiswa dari file CSV (mhs.csv)';

    public function handle(MahasiswaImporter $importer, CsvReader $reader): int
    {
        $path = base_path($this->option('path'));
        $chunkSize = (int) $this->option('chunk');

        $this->info("Memulai import mahasiswa dari: {$path}");

        try {
            $reader->assertReadable($path);
            $totalRows = $reader->countDataRows($path);
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->line("Total baris data: {$totalRows}");
        $this->line("Batch size: {$chunkSize}");
        $this->newLine();

        $bar = $this->output->createProgressBar($totalRows);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% | diimport: %message%');
        $bar->setMessage('0 | dilewati: 0');
        $bar->start();

        $result = $importer->import($path, $chunkSize, function (int $processed, int $imported, int $skipped) use ($bar): void {
            $bar->setProgress($processed);
            $bar->setMessage("{$imported} | dilewati: {$skipped}");
        });

        $bar->finish();
        $this->newLine(2);

        $this->info("Berhasil diimport: {$result['imported']}");
        $this->warn("Dilewati: {$result['skipped']}");

        if ($result['errors'] !== []) {
            $this->error('Beberapa baris gagal:');
            foreach (array_slice($result['errors'], 0, 20, true) as $row => $message) {
                $this->line("  Baris {$row}: {$message}");
            }

            if (count($result['errors']) > 20) {
                $this->line('  ... dan '.(count($result['errors']) - 20).' error lainnya.');
            }
        }

        return self::SUCCESS;
    }
}
