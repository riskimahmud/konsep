<?php

use App\Http\Livewire\Content\Member\Dashboard\DashboardIndex;
use App\Http\Livewire\Content\Member\Menu\MenuCategoryIndex;
use App\Http\Livewire\Content\Member\Barcode\BarcodeIndex;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'member', 'middleware' => ['guest']], function () {

    // MAIN MENU
    Route::get('/dashboard', DashboardIndex::class)->name('member.dashboard.index');
    Route::get('/category/{id}', MenuCategoryIndex::class)->name('member.category.index');
    Route::get('/menu', BarcodeIndex::class)->name('member.menu.index');

});