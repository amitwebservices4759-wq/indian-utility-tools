<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\PdfToolController;

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/all-tools', function () {
    return view('pages.all-tools');
})->name('all-tools');

Route::get('/categories', function () {
    return view('pages.categories');
})->name('categories');

// Calculator Category
Route::view('/categories/calculators', 'pages.categories.calculators')
    ->name('categories.calculators');

Route::view('/categories/pdf-tools', 'pages.categories.pdf-tools')
    ->name('categories.pdf-tools');    

// Calculator directory alias
Route::get('/calculators', function () {
    return redirect()->route('categories.calculators');
})->name('calculators.index');

// Individual Calculators
Route::prefix('calculators')->name('calculators.')->group(function () {

    Route::get('/age-calculator', [CalculatorController::class, 'age'])
        ->name('age');

    Route::get('/percentage-calculator', [CalculatorController::class, 'percentage'])
        ->name('percentage');

    Route::get('/emi-calculator', [CalculatorController::class, 'emi'])
        ->name('emi');

    Route::get('/gst-calculator', [CalculatorController::class, 'gst'])
        ->name('gst');

    Route::get('/salary-calculator', [CalculatorController::class, 'salary'])
        ->name('salary');

    Route::get('/discount-calculator', [CalculatorController::class, 'discount'])
        ->name('discount');

    Route::get('/interest-calculator', [CalculatorController::class, 'interest'])
    ->name('interest'); 
    
    Route::get('/income-tax-calculator', [CalculatorController::class, 'incomeTax'])
    ->name('income-tax');

    Route::get('/sip-calculator', [CalculatorController::class, 'sip'])
    ->name('sip');

    Route::get('/bmi-calculator', [CalculatorController::class, 'bmi'])
    ->name('bmi');

    Route::get('/loan-eligibility-calculator', [CalculatorController::class, 'loanEligibility'])
    ->name('loan-eligibility');

});

Route::get('/pdf-tools/merge-pdf', [PdfToolController::class, 'merge'])
    ->name('pdf.merge');

Route::post('/pdf-tools/merge-pdf', [PdfToolController::class, 'mergeFiles'])
    ->name('pdf.merge.process');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');