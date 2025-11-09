<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
   return view('Home');
});


Route::get('/Category/NS', function () {
   return view('Category.NS');
})->name('Category.NS');

Route::get('Home', function () {
   return view("Home");
})->name("Home");

Route::get("/Category/DS", function () {
   return view("Category.DS");
})->name("Category.DS");

Route::get("about", function () {
   return view("about");
})->name("about");

Route::get("writers", function () {
   return view("writers");
})->name("writers");

Route::get("/EduContent/PSDView", function () {
   return view("EduContent.PSDView");
})->name("EduContent.PSDView");

Route::get("/EduContent/HCIView", function () {
   return view("EduContent.HCIView");
})->name("EduContent.HCIView");

Route::get("/EduContent/AgileView", function () {
   return view("EduContent.AgileView");
})->name("EduContent.AgileView");

Route::get("/EduContent/CodeReView", function () {
   return view("EduContent.CodeReView");
})->name("EduContent.CodeReView");

Route::get("/EduContent/DITView", function () {
   return view("EduContent.DITView");
})->name("EduContent.DITView");

Route::get("/EduContent/UXView", function () {
   return view("EduContent.UXView");
})->name("EduContent.UXView");

Route::get("/EduContent/MLView", function () {
   return view("EduContent.MLView");
})->name("EduContent.MLView");

Route::get("/EduContent/DLView", function () {
   return view("EduContent.DLView");
})->name("EduContent.DLView");

Route::get("/EduContent/NLPView", function () {
   return view("EduContent.NLPView");
})->name("EduContent.NLPView");

Route::get("/EduContent/NetworkAdminView", function () {
   return view("EduContent.NetworkAdminView");
})->name("EduContent.NetworkAdminView");

Route::get("/EduContent/SSView", function () {
   return view("EduContent.SSView");
})->name("EduContent.SSView");

Route::get("/EduContent/PNTView", function () {
   return view("EduContent.PNTView");
})->name("EduContent.PNTView");

Route::get("/Writers/Jason", function () {
   return view("Writers.Jason");
})->name("Writers.Jason");

Route::get("/Writers/Theo", function () {
   return view("Writers.Theo");
})->name("Writers.Theo");

Route::get("/Writers/Nixon", function () {
   return view("Writers.Nixon");
})->name("Writers.Nixon");

Route::fallback(function () {
   return response()->view('error404', [], 404);
});
