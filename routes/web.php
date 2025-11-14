<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('about', function () {
    return 'about us';
});

// Route::get('detials/teacher', function(){
//     return 'teacher detial';
// });
// Route::get('detials/student', function(){
//     return 'student detial';
// });

Route::prefix('detials')->group(function () {

    Route::get('teacher', function () {
        return 'teacher detial';
    })-> name('teacher-detials');
    Route::get('student', function () {
        return 'student detial';
    })->name('student-detials');
});

// Route Param and Dynamic Routing
Route::get('student/{id}/{reg}', function($id, $reg){
    return 'student number: ' .$id . 'Registation number : ' .$reg;
});
//Fallback route => When Page is not found
Route::fallback(function(){
    return 'This page is not founded Please try again';
});


// Route::get('aboutus', function(){

//     return view('contactus');
// });

// Route::view('contact-us','contactus');


Route::get('contactus', function(){
   $name = "tester";
   $email = 'test@gmail.com';
    // return view('contactus')->with('name',$name)->with('email', $email);
    // return view('contactus', compact('name', 'email'));
    return view('contactus', ['name' => $name, 'email' => $email]);
});

Route::view('aboutus', 'aboutus', ['name'=>'tester', 'email'=>'tester@gmail.com']);
