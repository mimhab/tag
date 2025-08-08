<?php 


use Illuminate\Support\Facades\Route;
use Mimha\Tag\Http\Controllers\TagController;
Route::post("/tag/store",[TagController::class,"store"]);