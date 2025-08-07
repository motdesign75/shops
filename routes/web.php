<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Livewire\Volt\Volt;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\StoreController;
use App\Models\Voucher;
use App\Models\Store;
use App\Models\Redemption;

/*
|--------------------------------------------------------------------------
| Öffentliche Routen
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => view('welcome'))->name('home');

// Gutschein einlösen über QR-Link (alter Modus – optional)
Route::get('/vouchers/redeem/{code}', [VoucherController::class, 'redeem'])->name('vouchers.redeem');

// QR-Scanner (Blade-Version für Gäste ohne Login)
Route::view('/vouchers/scan', 'vouchers.scanner')->name('vouchers.scan');

// Store-QR-Einlösung über Dauerlink (neues Prinzip)
Route::get('/redeem/s/{code}', function ($code) {
    $store = Store::where('code', $code)->firstOrFail();

    Redemption::create([
        'store_id' => $store->id,
        'user_id' => auth()->id(), // optional
        'redeemed_at' => now(),
    ]);

    return view('redeem.success', ['store' => $store]);
})->name('store.redeem.qr');

// Auth-Routen (Laravel Breeze)
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Geschützte Routen (nur für eingeloggte Benutzer)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Redirect von alter URL
    Route::redirect('settings', 'settings/profile');

    /*
    |--------------------------------------------------------------------------
    | ⚙️ Einstellungen (Volt)
    |--------------------------------------------------------------------------
    */
    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');

    /*
    |--------------------------------------------------------------------------
    | 🎫 Gutschein-Verwaltung
    |--------------------------------------------------------------------------
    */
    Route::get('/vouchers', [VoucherController::class, 'index'])->name('vouchers.index');
    Route::get('/vouchers/create', [VoucherController::class, 'create'])->name('vouchers.create');
    Route::post('/vouchers', [VoucherController::class, 'store'])->name('vouchers.store');
    Route::get('/vouchers/stats', [VoucherController::class, 'stats'])->name('vouchers.stats');
    Route::get('/vouchers/{voucher}/print', [VoucherController::class, 'print'])->name('vouchers.print');

    // Scanner-Ansicht (Livewire Volt)
    Volt::route('scanner', 'voucher-scanner')->name('scanner');

    // NEU: Einlösemasken für Stores (veraltet, kann später entfernt werden)
    Volt::route('store/redeem', 'redeem-voucher')->name('store.voucher.redeem');

    // Gutschein einlösen via API (klassisch, über Code)
    Route::post('/voucher/redeem/{code}', function ($code, Request $request) {
        $voucher = Voucher::where('code', $code)->first();

        if (! $voucher) {
            return response()->json(['message' => '❌ Gutschein ungültig.'], 404);
        }

        if (! $voucher->sold) {
            return response()->json([
                'message' => '⚠️ Gutschein wurde noch nicht verkauft.'
            ], 422);
        }

        if ($voucher->redeemed) {
            return response()->json([
                'message' => '⚠️ Gutschein wurde bereits am ' . $voucher->redeemed_at->format('d.m.Y H:i') . ' eingelöst.'
            ], 409);
        }

        $voucher->update([
            'redeemed' => true,
            'redeemed_at' => now(),
            'redeemed_by' => auth()->id(),
        ]);

        return response()->json([
            'message' => '✅ Gutschein erfolgreich eingelöst bei: ' . optional(auth()->user()->store)->name
        ]);
    })->name('voucher.redeem.post');

    /*
    |--------------------------------------------------------------------------
    | 👤 Benutzerverwaltung (Blade)
    |--------------------------------------------------------------------------
    */
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');

    /*
    |--------------------------------------------------------------------------
    | 🏪 Store-Verwaltung (Volt)
    |--------------------------------------------------------------------------
    */
    Volt::route('stores', 'stores.index')->name('stores.index');

    // ✅ QR-Code Übersicht für Stores
    Route::get('/stores/qr-codes', [StoreController::class, 'qrCodes'])->name('stores.qrcodes');

    // ✅ PDF-Export der QR-Codes für Etikettendruck
    Route::get('/stores/qr-codes/pdf', [StoreController::class, 'qrCodesPdf'])->name('stores.qrcodes.pdf');

    /*
    |--------------------------------------------------------------------------
    | 🧭 Dashboard
    |--------------------------------------------------------------------------
    */
    Route::view('/dashboard', 'dashboard')->middleware(['verified'])->name('dashboard');
});
