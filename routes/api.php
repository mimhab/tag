<?php 


use Illuminate\Support\Facades\Route;
use Mimhab\Tag\Http\Controllers\TagController;
Route::post("/tag/store",[TagController::class,"store"]);