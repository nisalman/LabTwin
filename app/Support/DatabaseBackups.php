<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Number;
use RuntimeException;
use Symfony\Component\Finder\SplFileInfo;

/** Database dumps in storage/app/backups. */
class DatabaseBackups
{
    public function directory(): string
    {
        $directory = storage_path('app/backups');
        File::ensureDirectoryExists($directory);

        return $directory;
    }

    /** @return list<array{name: string, size: string, created_at: string}> */
    public function all(): array
    {
        return collect(File::files($this->directory()))
            ->sortByDesc(fn (SplFileInfo $file) => $file->getMTime())
            ->map(fn (SplFileInfo $file) => [
                'name' => $file->getFilename(),
                'size' => Number::fileSize($file->getSize(), 1),
                'created_at' => date(DATE_ATOM, $file->getMTime()),
            ])
            ->values()
            ->all();
    }

    /** Full path of an existing backup, or null. Never leaves the directory. */
    public function path(string $name): ?string
    {
        $path = $this->directory().'/'.basename($name);

        return is_file($path) ? $path : null;
    }

    /** @return string name of the new file */
    public function create(): string
    {
        $connection = DB::connection();
        $driver = $connection->getDriverName();
        $name = 'labtwin-'.now()->format('Y-m-d-His').($driver === 'sqlite' ? '.sqlite' : '.sql');
        $path = $this->directory().'/'.$name;

        match ($driver) {
            'sqlite' => $connection->statement('VACUUM INTO ?', [$path]),
            'mysql', 'mariadb' => $this->dumpMysql($connection->getConfig(), $path),
            default => throw new RuntimeException("Backups are not supported for {$driver}."),
        };

        return $name;
    }

    /** @param array<string, mixed> $config */
    private function dumpMysql(array $config, string $path): void
    {
        $result = Process::timeout(300)
            // Through the environment, so it does not show up in the process list.
            ->env(['MYSQL_PWD' => (string) $config['password']])
            ->run([
                'mysqldump',
                '--host='.$config['host'],
                '--port='.$config['port'],
                '--user='.$config['username'],
                '--single-transaction',
                '--no-tablespaces',
                '--result-file='.$path,
                $config['database'],
            ]);

        if ($result->failed()) {
            File::delete($path);

            throw new RuntimeException('mysqldump failed: '.trim($result->errorOutput()));
        }
    }
}
