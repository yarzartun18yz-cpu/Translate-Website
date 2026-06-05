<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LanguageController;

// ပထမဆုံး Website ထဲဝင်ဝင်ချင်း ဘာသာပြန်တဲ့ စာမျက်နှာ (translate.blade.php) ကို ပြပေးမယ့် Route
Route::get('/', [LanguageController::class, 'index'])->name('translate.index');

// User က စာသားတွေရိုက်ပြီး Translate Button နှိပ်လိုက်ရင် အလုပ်လုပ်မယ့် Route
Route::post('/translate', [LanguageController::class, 'translate'])->name('translate.action');