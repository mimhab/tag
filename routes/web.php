<?php 


use Illuminate\Support\Facades\Route;
use Mimha\Tag\Http\Controllers\TagController;
Route::get("/check",[TagController::class,"create"]);