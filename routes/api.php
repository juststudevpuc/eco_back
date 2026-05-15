<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\DeliveryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductDetailController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post("/register", [AuthController::class, "register"]);
Route::post("/login", [AuthController::class, "login"]);

Route::prefix("auth")->middleware("auth:sanctum")->group(function () {
    Route::post("/logout", [AuthController::class, "logout"]);
    Route::get("/me", [AuthController::class, "me"]);
});

// Route::prefix("product")->middleware("auth:sanctum")->group(function () {
//     Route::get("/search", [ProductController::class, "search"]);
//     Route::get("/", [ProductController::class, "index"]);
//     Route::post("/", [ProductController::class, "store"]);
//     Route::get("/{id}", [ProductController::class, "show"]);
//     Route::put("/{id}", [ProductController::class, "update"]);
//     Route::delete("/{id}", [ProductController::class, "destroy"]);
// });
//user
Route::prefix("product")->group(function () {
    Route::get("/search", [ProductController::class, "search"]);
    Route::get("/", [ProductController::class, "index"]);
    Route::get("/{id}", [ProductController::class, "show"]);
});
Route::prefix("productDetail")->group(function () {
    Route::get("/", [ProductDetailController::class, "index"]);

    Route::get("/{id}", [ProductDetailController::class, "show"]);
});
// admin
Route::prefix("admin/product")->middleware(["auth:sanctum", "checkAdmin"])->group(function () {
    Route::post("/", [ProductController::class, "store"]);
    Route::put("/{id}", [ProductController::class, "update"]);
    Route::delete("/{id}", [ProductController::class, "destroy"]);
});

Route::prefix("category")->middleware("auth:sanctum")->group(function () {
    Route::get("/", [CategoryController::class, "index"]);
    Route::post("/", [CategoryController::class, "store"]);
    Route::get("/{id}", [CategoryController::class, "show"]);
    Route::put("/{id}", [CategoryController::class, "update"]);
    Route::delete("/{id}", [CategoryController::class, "destroy"]);
});

Route::prefix("productDetail")->group(function () {
    Route::get("/", [ProductDetailController::class, "index"]);
    Route::post("/", [ProductDetailController::class, "store"]);
    Route::get("/{id}", [ProductDetailController::class, "show"]);
    Route::put("/{id}", [ProductDetailController::class, "update"]);
    Route::delete("/{id}", [ProductDetailController::class, "destroy"]);
});

Route::prefix("order")->middleware("auth:sanctum")->group(function () {
    Route::get("/", [OrderController::class, "index"]);
    Route::post("/", [OrderController::class, "store"]);
    Route::get("/{id}", [OrderController::class, "show"]);
    Route::put("/{id}", [OrderController::class, "update"]);
    Route::delete("/{id}", [OrderController::class, "destroy"]);
});

Route::prefix("delivery")->group(function () {
    Route::get("/search", [DeliveryController::class, "search"]);
    Route::get("/", [DeliveryController::class, "index"]);
    Route::post("/", [DeliveryController::class, "store"]);
    Route::get("/{id}", [DeliveryController::class, "show"]);
    Route::put("/{id}", [DeliveryController::class, "update"]);
    Route::delete("/{id}", [DeliveryController::class, "destroy"]);
});
