<?php

declare(strict_types=1);

use App\Livewire\Admin\LabAppManager;
use App\Livewire\Admin\LabSettingsEditor;
use App\Livewire\Admin\TechStackManager;
use App\Livewire\PublicLabPortal;
use Illuminate\Support\Facades\Route;

Route::get('/', PublicLabPortal::class)->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('admin/apps', LabAppManager::class)->name('admin.apps');
    Route::get('admin/tech-stacks', TechStackManager::class)->name('admin.tech-stacks');
    Route::get('admin/settings', LabSettingsEditor::class)->name('admin.settings');
});

require __DIR__.'/settings.php';
