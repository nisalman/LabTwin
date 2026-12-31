<?php

namespace App\Console\Commands;

use App\Support\DatabaseBackups;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('backup:database')]
#[Description('Save a copy of the database to storage/app/backups')]
class BackupDatabase extends Command
{
    public function handle(DatabaseBackups $backups): int
    {
        $this->components->info("Saved {$backups->create()}.");

        return self::SUCCESS;
    }
}
