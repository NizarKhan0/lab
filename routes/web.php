<?php

declare(strict_types=1);

use App\Livewire\Admin\LabAppManager;
use App\Livewire\Admin\LabSettingsEditor;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('admin/apps', LabAppManager::class)->name('admin.apps');
    Route::get('admin/settings', LabSettingsEditor::class)->name('admin.settings');
});

require __DIR__.'/settings.php';
