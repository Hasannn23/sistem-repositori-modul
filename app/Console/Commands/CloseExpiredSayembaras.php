<?php

namespace App\Console\Commands;

use App\Models\Sayembara;
use Illuminate\Console\Command;

class CloseExpiredSayembaras extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sayembara:close-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Menutup otomatis seluruh sayembara modul yang tanggal batas waktunya telah terlewat.';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $closedCount = Sayembara::closeExpired();

        $this->info("Sayembara kedaluwarsa yang ditutup otomatis: {$closedCount}");

        return self::SUCCESS;
    }
}
