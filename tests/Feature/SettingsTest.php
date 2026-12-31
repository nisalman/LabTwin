<?php

namespace Tests\Feature;

use App\Support\DatabaseBackups;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_an_admin_edits_the_imprint(): void
    {
        $this->actingAsAdmin();

        $this->put('/settings/imprint', ['html' => '<p>Provider</p>'])->assertInertiaFlash('toast.message', 'Imprint saved.');

        $this->get('/imprint')->assertInertia(fn (Assert $view) => $view->where('html', '<p>Provider</p>'));
    }

    public function test_backups_are_listed_downloaded_and_deleted(): void
    {
        $directory = storage_path('framework/testing/backups');
        File::ensureDirectoryExists($directory);
        File::put("{$directory}/one.sql", 'dump');
        $this->partialMock(DatabaseBackups::class)->shouldReceive('directory')->andReturn($directory);
        $this->actingAsAdmin();

        $this->get('/settings/backups')->assertInertia(fn (Assert $view) => $view->where('backups.0.name', 'one.sql'));
        $this->get('/settings/backups/one.sql')->assertDownload('one.sql');
        $this->get('/settings/backups/two.sql')->assertNotFound();
        $this->get('/settings/backups/..%2F..%2F.gitignore')->assertNotFound();

        $this->delete('/settings/backups/one.sql');
        $this->assertFileDoesNotExist("{$directory}/one.sql");
        File::deleteDirectory($directory);
    }
}
