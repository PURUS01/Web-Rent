<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\productController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\userController;
use App\Http\Controllers\AdminController;



Route::get("/",[productController::class,'index']);

Route::get("/sales",[productController::class,'sales_form']);
Route::get("/contact",[productController::class,'contact'])->name('contact');

Route::get('product/view_product/{category_type}/{id}',[productController::class,'view_product'])->name('product/view_product');
// Route::get('category/{category}',[productController::class,'addShowProduct']);
Route::prefix('category')->group(function () {
    Route::get('{category}',[productController::class,'ShowAllProduct'])->name('category');

});

Route::get('Show',[productController::class,'showProduct']);

Route::get('user/forgot_password',[LoginController::class,'forgot_form'])->name('user/forgot_password');

Route::get('user/Login',[LoginController::class,'login_form'])->name('user/Login')->middleware('alreadyLoggedIn');
Route::get('user/Register',[RegisterController::class,'register_form'])->name('user/Register')->middleware('alreadyLoggedIn');

Route::post('user/register',[RegisterController::class,'register'])->name('user.register');
Route::post('user/login',[LoginController::class,'login'])->name('user.login');

Route::get('admin/admin_form',[AdminController::class,'admin_form'])->name('admin/admin_form')->middleware('preventBack','isLoggedIn');
Route::get('admin/profile_form',[AdminController::class,'profile_form'])->name('admin/profile_form')->middleware('preventBack','isLoggedIn');
Route::get('admin/add_admin',[AdminController::class,'add_admin'])->name('admin/add_admin')->middleware('preventBack','isLoggedIn');
Route::get('admin/user_details',[AdminController::class,'user_details'])->name('admin/user_details')->middleware('preventBack','isLoggedIn');


Route::get('user/Logout',[LoginController::class,'logout'])->name('user/Logout');


Route::get('user/user_form',[userController::class,'user_form'])->name('user/user_form')->middleware('preventBack','isLoggedIn');
Route::get('user/profile_form',[userController::class,'profile_form'])->name('user.profile_form')->middleware('preventBack','isLoggedIn');

Route::post('user/update_details/{id}',[userController::class,'update_details'])->name('user.update_details');
Route::post('user/update_profile/{id}',[userController::class,'update_profile'])->name('user.update_profile');
Route::post('user/update_password/{id}',[userController::class,'update_password'])->name('user.update_password');
Route::get('/user/remove_profile/{id}',[userController::class,'remove_profile'])->name('user.remove_profile');


Route::get('user/add_product',[userController::class,'addProduct_form'])->name('user.add_product')->middleware('preventBack','isLoggedIn');
Route::get('user/delete_product/{category}/{id}',[userController::class,'delete_products'])->name('user/delete_product');
Route::post('user/add_products/{id}',[userController::class,'add_products'])->name('user.add_products');

Route::get('user/sales_product_details',[userController::class,'salesProductDetails_form'])->name('user.sales_product_details')->middleware('preventBack','isLoggedIn');
Route::get('user/rent_product_details',[userController::class,'rentProductDetails_form'])->name('user.rent_product_details');

Route::get('user/requests_details',[userController::class,'request_form'])->name('user/requests_details');

Route::get('user/sent_requests',[userController::class,'sent_request_form'])->name('user/sent_requests');

Route::post('user/requested/{category}/{to_id}/{product_id}',[productController::class,'requested'])->name('user/requested');