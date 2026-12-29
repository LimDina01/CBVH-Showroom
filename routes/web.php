<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BcApiController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\DraftQuoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('quotes.index'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::post('/catalog/sync', [CatalogController::class, 'sync'])->name('catalog.sync');
    Route::get('/catalog/photo/{itemNo}', [CatalogController::class, 'photo'])->name('catalog.photo');

    Route::get('/quotes', [DraftQuoteController::class, 'index'])->name('quotes.index');
    Route::get('/quotes/create', [DraftQuoteController::class, 'create'])->name('quotes.create');
    Route::post('/quotes', [DraftQuoteController::class, 'store'])->name('quotes.store');
    Route::get('/quotes/{draftQuote}', [DraftQuoteController::class, 'show'])->name('quotes.show');
    Route::put('/quotes/{draftQuote}', [DraftQuoteController::class, 'update'])->name('quotes.update');
    Route::delete('/quotes/{draftQuote}', [DraftQuoteController::class, 'destroy'])->name('quotes.destroy');
    Route::post('/quotes/{draftQuote}/sync-bc', [DraftQuoteController::class, 'syncToBc'])->name('quotes.sync-bc');
    Route::post('/quotes/{draftQuote}/refresh-prices', [DraftQuoteController::class, 'refreshPrices'])->name('quotes.refresh-prices');
    Route::get('/quotes/{draftQuote}/print', [DraftQuoteController::class, 'print'])->name('quotes.print');
    Route::get('/quotes/{draftQuote}/pdf', [DraftQuoteController::class, 'pdf'])->name('quotes.pdf');

    // Live Business Central lookup endpoints (proxied through Laravel backend)
    Route::prefix('api/bc')->group(function () {
        Route::get('/items/find', [BcApiController::class, 'findItem'])->name('api.bc.items.find');
        Route::get('/items/search', [BcApiController::class, 'searchItems'])->name('api.bc.items.search');
        Route::get('/customers/search', [BcApiController::class, 'searchCustomers'])->name('api.bc.customers.search');
        Route::post('/customers', [BcApiController::class, 'createCustomer'])->name('api.bc.customers.create');
    });
});
