<?php

namespace App\Http\Controllers;

use Inertia\Inertia;

abstract class Controller
{
    /** Show a snackbar on the next page. */
    protected function toast(string $message, string $kind = 'success'): void
    {
        Inertia::flash('toast', compact('kind', 'message'));
    }
}
