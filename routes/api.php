<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/test',function(){
    return "Hello world API";
});

Route::get('/product',function () {
    return 'Hello world Product';
});

Route::get('/square/{number}',function ($number) {
    return response()->json([
        'number'=> $number,
        'square'=> $number * $number,
    ]);
});

Route::get('square/{number?}',function($number = 2 ) {
    return response()->json([
        'number' => $number,
        'square' => $number * $number,
    ],200);
});

Route::get('/add/{a?}/{b?}',function ($a=1,$b=2){
        if (!is_numeric($a) || !is_numeric($b) ) {
            return response()->json([
                'message' => 'parameter must be number'
            ],442);
        }
        return response()->json([
            'add' => $a + $b,
            ],200);
});

