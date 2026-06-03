<?php

namespace App\Console\Commands;

use App\Services\Imports\MahasiswaImporter;
use Illuminate\Console\Command;

class ImportMahasiswaCommand extends Command
{
    protected $signature = 'import:mahasiswa
                            {--path=storage/imports/mhs.xlsx : Path file Excel mahasiswa}
                            {--chunk=500 : Jumlah baris per transaksi}';

    protected $description = 'Import data mahasiswa dari file Excel (mhs.xlsx)';

    public function handle(MahasiswaImporter $importer): int
    {
        $path = base_path($this->option('path'));

        $this->info("Memulai import mahasiswa dari: {$path}");

        $result = $importer->import($path, (int) $this->option('chunk'));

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
