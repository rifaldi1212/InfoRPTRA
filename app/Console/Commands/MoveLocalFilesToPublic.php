<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class MoveLocalFilesToPublic extends Command
{
    protected $signature = 'app:move-local-files-to-public';
    protected $description = 'Pindahkan semua file dari disk local ke disk public';

    public function handle()
    {
        // Ambil semua file dari disk local
        $files = Storage::disk('local')->allFiles();

        if (empty($files)) {
            $this->info('Tidak ada file di disk local.');
            return;
        }

        foreach ($files as $file) {
            // Ambil isi file
            $content = Storage::disk('local')->get($file);

            // Simpan ke disk public dengan nama yang sama
            Storage::disk('public')->put($file, $content);

            // Hapus file di disk local
            Storage::disk('local')->delete($file);

            $this->info("File {$file} dipindahkan ke public.");
        }

        $this->info('Semua file berhasil dipindahkan.');
    }
}