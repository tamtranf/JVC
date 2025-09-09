<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
  return Inertia::render('Home/Index');
})->name('home.index');


Route::get('/shire', function () {
  return Inertia::render('Shire/Index');
})->name('shire.index');
Route::get('/shire/manual', function () {
  return Inertia::render('Shire/ManualInputStep1');
})->name('shire.manual');
Route::get('/shire/manual_s2', function () {
  return Inertia::render('Shire/ManualInputStep2');
})->name('shire.manual_s2');
Route::get('/shire/manual_s3/review/{shohinCd}', function ($shohinCd) {
  return Inertia::render('Shire/ManualInputStep3', ['shohinCd' => $shohinCd, 'mode' => 'review']);
})->name('shire.manual_s3_review');

Route::get('/shire/manual_s3/{shohinCd}', function ($shohinCd) {
  return Inertia::render('Shire/ManualInputStep3', ['shohinCd' => $shohinCd, 'mode' => 'edit']);
})->name('shire.manual_s3');


Route::get('/shire/manual_s3b/{shohinCd}', function ($shohinCd) {
  return Inertia::render('Shire/ManualInputStep3b', [
    'shohinCd' => $shohinCd,
    'mode' => 'edit',
    'expectedLength' => (int) request()->query('expectedLength', 0),
    'productQuantity' => (int) request()->query('productQuantity', 0)
  ]);
})->name('shire.manual_s3b');

Route::get('/shire/list', function () {
  return Inertia::render('Shire/HistoryList');
})->name('shire.list');

Route::get('/shire/list/detail/', function () {
  return Inertia::render('Shire/ManualInputStep4', ["mode" => "detail"]);
})->name('shire.list.detail');


Route::get('/shire/manual_s4', function () {
  return Inertia::render('Shire/ManualInputStep4', ['mode' => 'edit']);
})->name('shire.manual_s4');

Route::get('/tests', function () {
  return Inertia::render('Tests/Index');
})->name('tests.index');
