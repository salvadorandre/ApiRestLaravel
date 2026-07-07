<?php

use App\Http\Controllers\Api\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get("/students", [StudentController::class, "index"])->name("students.index");

Route::get("/students/{id}", [StudentController::class, "show"])->name("students.show");


Route::post("/students", [StudentController::class, "store"])->name("students.store"); 

Route::put("/students/{id}", [StudentController::class, "update"])->name("students.update"); 

Route::patch("/students/{id}", [StudentController::class,"updatePartial"])->name("students.updatePartial");

Route::delete("/students/{id}", [StudentController::class,"delete"])->name("students.delete");