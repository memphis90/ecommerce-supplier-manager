<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class DocsController extends Controller
{
    public function __invoke(): Response
    {
        $markdown = file_get_contents(base_path('README.md'));

        return Inertia::render('Docs', [
            'html' => Str::markdown($markdown),
        ]);
    }
}
