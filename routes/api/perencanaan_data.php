<?php

use App\Http\Controllers\KuisionerController;
use App\Http\Controllers\PerencanaanDataController;
use Illuminate\Support\Facades\Route;

Route::group([
  'middleware'=>[],
  'as' => 'perencanaan_data.'
],function(){
  Route::get('',[PerencanaanDataController::class, 'getDataList']);


  Route::post('/store-informasi-umum', [PerencanaanDataController::class, 'storeInformasiUmumData']);
  Route::get('/informasi-umum/{id}', [PerencanaanDataController::class, 'getInformasiUmumByPerencanaanId']);
  Route::post('/store-identifikasi-kebutuhan', [PerencanaanDataController::class, 'storeIdentifikasiKebutuhan']);
  Route::get('/get-identifikasi-kebutuhan/{id}', [PerencanaanDataController::class, 'getIdentifikasiKebutuhanStored']);

  Route::get('/get-data-vendor/{id}', [PerencanaanDataController::class, 'getAllDataVendor']);
  Route::post('/store-shortlist-vendor', [PerencanaanDataController::class, 'selectDataVendor']);
  Route::get('/perencanaan-data-result', [PerencanaanDataController::class, 'perencanaanDataResult']);
  Route::get('/shortlist-detail-identifikasi', [PerencanaanDataController::class, 'getShortlistVendorSumberDaya']);
  Route::post('/adjust-identifikasi-kebutuhan', [PerencanaanDataController::class, 'adjustShortlistVendor']);
  Route::post('/save-perencanaan-data/{id}', [PerencanaanDataController::class, 'changeStatusPerencanaan']);
  Route::get('/table-list-prencanaan-data', [PerencanaanDataController::class, 'tableListPerencanaan']);
  Route::get('/get-kuisioner-informasi-umum/{id}', [KuisionerController::class, 'getInformasiUmum']);
  Route::get('/get-kuisioner-material/{id}', [KuisionerController::class, 'getMaterial']);
  Route::get('/get-kuisioner-peralatan/{id}', [KuisionerController::class, 'getPeralatan']);
  Route::get('/get-kuisioner-tenaga-kerja/{id}', [KuisionerController::class, 'getTenagaKerja']);
  Route::get('/get-kuisioner-short-list-vendor/{id}', [KuisionerController::class, 'getShortListVendor']);
  Route::post('/generate-pdf-sunting/{id}', [KuisionerController::class, 'generatePdf']);

});

