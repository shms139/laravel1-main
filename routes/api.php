w<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});



Route::post('register', 'AuthController@register');
Route::post('login', 'AuthController@login');


Route::get('date', 'DateController@index');
Route::get('date/day', 'DateController@date_for_day');



Route::get('expertise', 'ExpertiseController@index');





Route::middleware('auth:api')->group(function () {

    Route::post('logout',  'AuthController@logout');




    Route::post('user/change_language','UserController@change_language');
    Route::get('user/get_language','UserController@get_language');
    Route::get('user/wallet_info','UserController@wallet_info');
    
    Route::get('user/profile', 'UserController@show_my_profile');
    Route::get('user', 'UserController@index');
    Route::get('user/{id}', 'UserController@show');
    Route::post('user', 'UserController@update');
    Route::delete('user', 'UserController@destroy');



    Route::get('expert/profile', 'ExpertController@show_my_profile');
    Route::get('expert', 'ExpertController@index');
    Route::get('expert/expertise/{expertise_id}', 'ExpertController@expert_of_expertise');
    Route::get('expert/{id}', 'ExpertController@show');
    Route::post('expert', 'ExpertController@update');
    Route::delete('expert', 'ExpertController@destroy');
    Route::get('search', 'ExpertController@search');


    Route::post('rate', 'UserRateExpertController@store');


    Route::get('favourite', 'FavouriteController@index');
    Route::post('favourite', 'FavouriteController@store');
    Route::delete('favourite/{id}', 'FavouriteController@destroy');



    Route::get('availableappointment/mine', 'AvailableAppointmentController@show_my_available_appointmen');
    Route::get('availableappointment/{id}', 'AvailableAppointmentController@show');
    Route::post('availableappointment', 'AvailableAppointmentController@store');
    Route::put('availableappointment', 'AvailableAppointmentController@update');
    Route::delete('availableappointment/{id}', 'AvailableAppointmentController@destroy');


    Route::get('reservingappointment/expert','ReservingAppointmentController@show_reserving_appointment_for_expert');
    Route::get('reservingappointment/user','ReservingAppointmentController@show_reserving_appointment_for_user');
    Route::put('reservingappointment','ReservingAppointmentController@update');
    Route::post('reservingappointment','ReservingAppointmentController@store');
    
});





//admin
Route::middleware('auth:api')->group(function () {

    Route::post('expertise', 'ExpertiseController@store');
    Route::put('expertise/{id}', 'ExpertiseController@update');
    Route::delete('expertise/{id}', 'ExpertiseController@destroy');




    Route::put('date/{id}', 'DateController@update');
    Route::post('date', 'DateController@store');
    Route::delete('date/{id}', 'DateController@destroy');
});
