<?php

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

//Route::get('/', function () {
//    return view('welcome');
//});
use Illuminate\Support\Facades\Route;

Route::post('insertstore','MainController@postInsert');
Route::post('formstore','MainController@postForm');
Route::post('store', 'MainController@postStore');
Route::get('company','MainController@getCompany');
Route::get('generate', 'MainController@getGenerate');
Route::get('topic','MainController@getTopic');
Route::get('insert','MainController@getInsert');
Route::get('companynames','MainController@getCname');
Route::get('topicnames','MainController@getTname');
Route::get('image','MainController@getTrack');
Route::get('index','MainController@getForm');
Route::get('indexx','MainController@getFormm');
Route::post('formstoree','MainController@postFormm');
Route::get('thanks','MainController@getThanks');
Route::get('/', 'MainController@getIndex');
