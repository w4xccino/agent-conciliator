<?php

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    $this->withoutMiddleware(PreventRequestForgery::class);
});

test('the upload page is public', function () {
    $this->get('/')->assertOk();
});

test('a supported photo is stored on the public disk', function () {
    $response = $this->post('/photos', [
        'photo' => UploadedFile::fake()->image('foto.webp'),
    ]);

    $response->assertRedirect('/');
    $response->assertSessionHas('photoUrl');
    expect(Storage::disk('public')->allFiles('photos'))->toHaveCount(1);
});

test('unsupported files are rejected', function () {
    $this->post('/photos', [
        'photo' => UploadedFile::fake()->create('documento.pdf', 100, 'application/pdf'),
    ])->assertSessionHasErrors('photo');

    expect(Storage::disk('public')->allFiles('photos'))->toBeEmpty();
});
