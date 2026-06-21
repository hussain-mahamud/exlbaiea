<?php

namespace App\Providers;

use App\Models\GalleryAlbum;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Laravel resource routes name the param after the singular resource name.
        // "gallery" resource creates {gallery} but controller uses GalleryAlbum $album.
        Route::bind('gallery', fn ($value) => GalleryAlbum::findOrFail($value));
    }
}
