<?php

namespace App\Console\Commands;

use App\Services\Imports\StaffImporter;
use Illuminate\Console\Command;

class ImportStaffCommand extends Command
{
    protected $signature = 'import:staff
                            {--path=storage/imports/staff.xlsx : Path file Excel staff/pegawai}
                            {--chunk=500 : Jumlah baris per transaksi}';

    protected $description = 'Import data pegawai/staff dari file Excel (staff.xlsx)';

    public function handle(StaffImporter $importer): int
    {
        $path = base_path($this->option('path'));

        $this->info("Memulai import staff dari: {$path}");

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
