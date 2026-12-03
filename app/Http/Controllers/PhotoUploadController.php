<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PhotoUploadController extends Controller
{
    /**
     * Show the photo upload page.
     */
    public function create(): Response
    {
        return Inertia::render('PhotoUpload', [
            'photoUrl' => session('photoUrl'),
        ]);
    }

    /**
     * Store the uploaded photo on the public disk.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'photo' => ['required', 'file', 'mimes:png,webp,jpg,jpeg', 'max:10240'],
        ]);

        $path = $validated['photo']->store('photos', 'public');

        return to_route('home')->with('photoUrl', asset("storage/{$path}"));
    }
}
