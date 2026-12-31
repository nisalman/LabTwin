<?php

namespace App\Http\Controllers;

use App\Support\DatabaseBackups;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\File;
use Inertia\Inertia;
use Inertia\Response;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class BackupController extends Controller
{
    public function __construct(private readonly DatabaseBackups $backups) {}

    public function index(): Response
    {
        return Inertia::render('settings/Backups', ['backups' => $this->backups->all()]);
    }

    public function store(): RedirectResponse
    {
        try {
            $this->toast("Saved {$this->backups->create()}.");
        } catch (RuntimeException $exception) {
            report($exception);
            $this->toast('The backup failed. The reason is in the application log.', 'error');
        }

        return back();
    }

    public function show(string $backup): BinaryFileResponse
    {
        return response()->download($this->backups->path($backup) ?? abort(404));
    }

    public function destroy(string $backup): RedirectResponse
    {
        File::delete($this->backups->path($backup) ?? abort(404));
        $this->toast("{$backup} deleted.");

        return back();
    }
}
