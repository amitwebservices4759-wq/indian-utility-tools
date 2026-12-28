<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CalculatorController;
use App\Http\Controllers\PdfToolController;
use App\Http\Controllers\ImageToolController;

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

Route::view('/categories/developer-tools', 'pages.categories.developer-tools')
    ->name('categories.developer-tools');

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

Route::get('/pdf-tools/split-pdf', [PdfToolController::class, 'split'])
    ->name('pdf.split');

Route::post('/pdf-tools/split-pdf', [PdfToolController::class, 'splitFiles'])
    ->name('pdf.split.process');

Route::get('/pdf-tools/compress-pdf', [PdfToolController::class, 'compress'])
    ->name('pdf.compress');

Route::post('/pdf-tools/compress-pdf', [PdfToolController::class, 'compressFile'])
    ->name('pdf.compress.process');    
 
Route::get('/pdf-tools/pdf-to-word', [PdfToolController::class, 'pdfToWord'])
    ->name('pdf.to-word');

Route::post('/pdf-tools/pdf-to-word', [PdfToolController::class, 'convertToWord'])
    ->name('pdf.to-word.process'); 
    
Route::get('/pdf-tools/word-to-pdf', [PdfToolController::class, 'wordToPdf'])
    ->name('pdf.word-to-pdf');

Route::post('/pdf-tools/word-to-pdf', [PdfToolController::class, 'convertWordToPdf'])
    ->name('pdf.word-to-pdf.process');  
    
Route::get('/pdf-tools/pdf-to-jpg', [PdfToolController::class, 'pdfToJpg'])
    ->name('pdf.to-jpg');

Route::post('/pdf-tools/pdf-to-jpg', [PdfToolController::class, 'convertPdfToJpg'])
    ->name('pdf.to-jpg.process');   
    
Route::get('/pdf-tools/jpg-to-pdf', [PdfToolController::class, 'jpgToPdf'])
    ->name('pdf.jpg-to-pdf');

Route::post('/pdf-tools/jpg-to-pdf', [PdfToolController::class, 'convertJpgToPdf'])
    ->name('pdf.jpg-to-pdf.process'); 
    
Route::get('/pdf-tools/rotate-pdf', [PdfToolController::class, 'rotatePdf'])
    ->name('pdf.rotate');

Route::post('/pdf-tools/rotate-pdf', [PdfToolController::class, 'rotatePdfFile'])
    ->name('pdf.rotate.process'); 
    
Route::get('/pdf-tools/protect-pdf', [PdfToolController::class, 'protectPdf'])
    ->name('pdf.protect');

Route::post('/pdf-tools/protect-pdf', [PdfToolController::class, 'protectPdfFile'])
    ->name('pdf.protect.process');
    
Route::get('/pdf-tools/unlock-pdf', [PdfToolController::class, 'unlockPdf'])
    ->name('pdf.unlock');

Route::post('/pdf-tools/unlock-pdf', [PdfToolController::class, 'unlockPdfFile'])
    ->name('pdf.unlock.process'); 
    
Route::get('/pdf-tools/add-watermark', [PdfToolController::class, 'addWatermark'])
    ->name('pdf.watermark');

Route::post('/pdf-tools/add-watermark', [PdfToolController::class, 'addWatermarkToPdf'])
    ->name('pdf.watermark.process');
    
Route::get('/pdf-tools/add-page-numbers', [PdfToolController::class, 'addPageNumbers'])
    ->name('pdf.page-numbers');

Route::post('/pdf-tools/add-page-numbers', [PdfToolController::class, 'addPageNumbersToPdf'])
    ->name('pdf.page-numbers.process');
  
Route::get('/pdf-tools/organize-pdf', [PdfToolController::class, 'organizePdf'])
    ->name('pdf.organize');

Route::post('/pdf-tools/organize-pdf', [PdfToolController::class, 'organizePdfFile'])
    ->name('pdf.organize.process');
    

Route::get('/pdf-tools/extract-pdf-pages', [PdfToolController::class, 'extractPages'])
    ->name('pdf.extract-pages');

Route::post('/pdf-tools/extract-pdf-pages', [PdfToolController::class, 'extractPagesFile'])
    ->name('pdf.extract-pages.process');


Route::get('/pdf-tools/pdf-metadata', [PdfToolController::class, 'metadata'])
    ->name('pdf.metadata');

Route::post('/pdf-tools/pdf-metadata', [PdfToolController::class, 'viewMetadata'])
    ->name('pdf.metadata.process');

Route::get('/pdf-tools/repair-pdf', [PdfToolController::class, 'repairPdf'])
    ->name('pdf.repair');

Route::post('/pdf-tools/repair-pdf', [PdfToolController::class, 'repairPdfFile'])
    ->name('pdf.repair.process');

Route::view('/categories/image-tools', 'pages.categories.image-tools')
    ->name('categories.image-tools');

// IMAGE RESIZER
Route::get('/image-resizer', [ImageToolController::class, 'resizeForm'])
    ->name('image.resize');

Route::post('/image-resizer', [ImageToolController::class, 'resize'])
    ->name('image.resize.process');  
    
// IMAGE COMPRESSOR
Route::get('/image-compressor', [ImageToolController::class, 'compressForm'])
    ->name('image.compress');

Route::post('/image-compressor', [ImageToolController::class, 'compress'])
    ->name('image.compress.process');

// IMAGE CONVERTER
Route::get('/image-converter', [ImageToolController::class, 'convertForm'])
    ->name('image.convert');

Route::post('/image-converter', [ImageToolController::class, 'convert'])
    ->name('image.convert.process');

Route::get('/image-cropper', [ImageToolController::class, 'cropForm'])
    ->name('image.crop');   
    
Route::view('/rotate-image', 'pages.image-tools.rotate')
    ->name('image.rotate');
    
Route::view('/image-watermark', 'pages.image-tools.watermark')
    ->name('image.watermark');
    
Route::get('/image-to-pdf', [ImageToolController::class, 'imageToPdfForm'])
    ->name('image.to.pdf');

Route::post('/image-to-pdf', [ImageToolController::class, 'convertImagesToPdf'])
    ->name('image.to.pdf.convert');
    
Route::view('/image-filters', 'pages.image-tools.filters')
    ->name('image.filters');
    
Route::view('/blur-image', 'pages.image-tools.blur')
    ->name('image.blur');  
    
Route::view('/image-metadata-viewer', 'pages.image-tools.metadata')
    ->name('image.metadata');
    
Route::view('/pixelate-image', 'pages.image-tools.pixelate')
    ->name('image.pixelate'); 
    
Route::view('/image-collage-maker', 'pages.image-tools.collage')
    ->name('image.collage'); 
    
Route::get('/passport-photo-maker', [ImageToolController::class, 'passportPhotoForm'])
    ->name('image.passport');    

Route::get('/signature-maker', [ImageToolController::class, 'signatureMaker'])
    ->name('image.signature'); 
    
    
Route::view('/json-formatter', 'pages.developer-tools.json-formatter')
    ->name('developer.json-formatter');    

Route::view(
    '/html-encoder-decoder',
    'pages.developer-tools.html-encoder-decoder'
)->name('developer.html-encoder-decoder');    

Route::view('/css-minifier', 'pages.developer-tools.css-minifier')
    ->name('developer.css-minifier');

Route::view(
    '/javascript-minifier',
    'pages.developer-tools.javascript-minifier'
)->name('developer.javascript-minifier');

Route::view(
    '/javascript-beautifier',
    'pages.developer-tools.javascript-beautifier'
)->name('developer.javascript-beautifier');

Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
