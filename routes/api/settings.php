<?php

use Illuminate\Support\Facades\Route;

Route::group([
  'middleware'=>[],
  'as' => 'public.api.'
],function(){
  
  Route::withoutMiddleware(['throttle:api'])->group(function(){
    Route::get('/public',function(){
      if( empty(config('constants.ORG_NAME',''))
          || empty(config('constants.ORG_LOGO_URL',''))
          || empty(config('constants.ORG_TYPE',''))
          || empty(config('constants.ORG_REGION_CODE',''))
        ){
          return response()->json([
            'status' => 'error',
            'message' => 'Invalid environment setting from api, please contact admin!',
            'data' => null 
          ],500);
      }

      return response()->json([
        'status' => 'success',
        'message' => 'Data berhasil didapat!',
        'data' => [
          'name' => config('constants.ORG_NAME',''),
          'logo_url' => asset(config('constants.ORG_LOGO_URL','')),
          'type' => config('constants.ORG_TYPE',''),
          'region_code' => config('constants.ORG_REGION_CODE',''),
        ]
      ]);
    });
  });
  
  
});