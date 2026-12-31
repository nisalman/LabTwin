<?php

namespace App\Http\Controllers;

use App\Models\Impressum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ImprintController extends Controller
{
    public function show(): Response
    {
        return Inertia::render('Imprint', ['html' => Impressum::html()]);
    }

    public function edit(): Response
    {
        return Inertia::render('settings/Imprint', ['html' => Impressum::html()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate(['html' => ['nullable', 'string']]);

        Impressum::updateOrCreate(['id' => 1], ['page_data' => $request->string('html')->value()]);
        $this->toast('Imprint saved.');

        return back();
    }
}
