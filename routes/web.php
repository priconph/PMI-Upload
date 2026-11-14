<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

// Controllers
use App\Http\Controllers\UserModelController;

Route::get('/', function () {
    return view('upload_section');
})->name('upload_section');

Route::get('/upload_section', function () {
    return view('upload_section');
})->name('upload_section');

Route::controller(UserModelController::class)->group(function () {
    // USER MANAGEMENT
    Route::get('/view_image', 'viewImage')->name('view_image');
    Route::get('/view_signature', 'viewSignature')->name('view_signature');

    Route::post('/upload-signature', 'uploadSignature')->name('signature.upload');
    Route::post('/upload-image', 'uploadImage')->name('image.upload');
    Route::get('/signature/preview', 'getSignaturePreview')->name('signature.preview');

    Route::post('/bulk-upload-image', 'bulkUploadImage')->name('bulk.image.upload');
    Route::post('/bulk-upload-signature', 'bulkUploadSignature')->name('bulk.signature.upload');
});