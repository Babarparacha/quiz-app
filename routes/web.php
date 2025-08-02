<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
// home page 
Route::get('/',[UserController::class,'welcome']);
// user sign up 
// Route::view('/user-signup','user-signup');
// user sign up form 
Route::POST("user-signup",[UserController::class,'userSignup']);
// user sign up form if return from quiz start page
Route::get("user-signup-quiz",[UserController::class,'userSignupQuiz']);
// user sign in form if return from quiz start page
Route::get("user-sigin-quiz",[UserController::class,'userSigninQuiz']);
// user Quiz list 
Route::get('user-quiz-list/{id}/{category}', [UserController::class, 'userQuizList']);
// start a quiz route
Route::get('start-quiz/{id}/{name}', [UserController::class, 'startQuiz']);
// category page 
Route::get("categories",[UserController::class,'categoryPage']);
// get certificate
Route::get("certificate",[UserController::class,'getCertificate']);
// download certificate 
Route::get("dowload-certificate",[UserController::class,'DownloadCertificate']);
// user login 
Route::get('user-login',function(){
    if(!session('user')){
        return view('user-login');
    }else{
        return redirect('/');

    }
});
Route::get('user-signup',function(){
    if(!session('user')){
        return view('user-signup');
    }else{
        return redirect('/');

    }
});
// Route::view('user-login','user-login');
Route::POST('user-login', [UserController::class, 'userLogin']);
// user logout 
// search quiz 
Route::get('search-quiz', [UserController::class, 'searchQuiz']);
Route::get('verify-user/{email}', [UserController::class, 'verifyUser']);
// user forget password 
Route::view('user-forget-password','user-forget-password');
// user forget password form
Route::POST('user-forget-password',[UserController::class,'userForgetPassword']);
// user forget password email send route
Route::get('user-forget-password/{email}',[UserController::class,'userResetForgetPassword']);
// user set forget password 
Route::POST('user-set-forget-password',[UserController::class,'userSetForgetPassword']);

// define middleware for authentication of user 
Route::middleware('CheckUserAuth')->group(function(){
    Route::get('user-logout', [UserController::class, 'logout']);
    // user detail page 
    Route::get('user-detail',[UserController::class,'userDetails']);
    // submit a mcqs 
    Route::POST('submit-next/{id}',[UserController::class,'submitandNext']);
    // route for starting a quiz 
    Route::get('mcq-page/{id}/{name}',[UserController::class,'mcq']);
    
});

// define middleware for authentication of admin
Route::middleware('CheckAdminAuth')->group(function(){
Route::GET("dashboard",[AdminController::class,'dashboard']);
Route::GET("admin-categories",[AdminController::class,'categories']);
// add category 
Route::POST("add-category",[AdminController::class,'addCategory']);
Route::GET('category/delete/{id}',[AdminController::class,'deleteCateory']);
// routes for quiz 
Route::GET('add-quiz',[AdminController::class,'addQuiz']);
// add mcqs 
Route::POST("add-mcq",[AdminController::class,'addMCQS']);
// end quiz 
Route::GET("end-quiz",[AdminController::class,'endQuiz']);
// get all quizes 
Route::GET("show-quiz/{id}/{quizName}",[AdminController::class,'showQuiz']);

// Accept both ID and category name in the URL
Route::get('quiz-list/{id}/{category}', [AdminController::class, 'quizList']);
// admin logout 
Route::GET("admin-logout",[AdminController::class,'logout']);
});
// admin routes 

Route::view('admin-login','admin-login');
Route::POST("admin-login",[AdminController::class,'login']);

