<?php 


use Illuminate\Support\Facades\Route;
use Mimhab\Tag\Http\Controllers\TagController;
Route::get("/check",[TagController::class,"create"]);