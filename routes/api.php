<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


//=========================OTOMATIS====================
Route::prefix('v1')->group(function(){

    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    //user only

    Route::middleware('auth:sanctum')->group(function(){
        Route::post('/logout',             [AuthController::class, 'logout']);
        Route::get('/me',                  [AuthController::class, 'me']);

        Route::get('/products',            [ProductController::class, 'index']);
        Route::get('/products/{id}',       [ProductController::class, 'show']);

        Route::get('/orders',              [OrderController::class, 'index']);
        Route::get('/orders/{id}',         [OrderController::class, 'show']);
        Route::post('/orders',             [OrderController::class, 'store']);
        Route::patch('/orders/{id}/cancel',[OrderController::class, 'cancel']);
    });

    //admin only

    Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
        Route::post('/products',            [ProductController::class, 'store']);
        Route::put('/products/{id}',        [ProductController::class, 'update']);
        Route::delete('/products/{id}',     [ProductController::class, 'destroy']);
    });
});

//============================================

//=====================MANUAL===========================
// Route::get('/users', [UserController::class, "index"]);
// Route::post('/users', [UserController::class, "store"]);
// Route::get('/users/{id}', [UserController::class, "show"]);
// Route::put('/users/{id}', [UserController::class, "update"]);
// Route::delete('/users/{id}', [UserController::class, "destroy"]);
//===================================================================

// Route::get('/hello', function(){
//     return response()->json([
//         'success' => true,
//         'message' => 'Hello ini adalah response dari rest api'
//     ]);
// });

// Route::get('/users', function(){
//     return response()->json([
//         'success' => true,
//         'data' => [
//             [
//                 'id' => 1,
//                 'name' => 'John Doe',
//                 'email' => 'john@example.com'
//             ],
//             [
//                 'id' => 2,
//                 'name' => 'Jane Doe',
//                 'email' => 'jane@example.com'
//             ]
//         ]
//     ]);
// });

// Route::post('/users', function(){
//     return response()->json([
//         'success' => true,
//         'message' => 'User berhasil dibuat'
//     ]);
// });


// Route::put('/users/{id}', function(){
//     return response()->json([
//         'success' => true,
//         'message' => 'User berhasil diupdate'
//     ]);
// });


// Route::patch('/users/{id}', function(){
//     return response()->json([
//         'success' => true,
//         'message' => 'User berhasil diupdate'
//     ]);
// });


// Route::delete('/users/{id}', function(){
//     return response()->json([
//         'success' => true,
//         'message' => 'User berhasil dihapus'
//     ]);
// });

// //get lebih dari 1 paramater

// Route::get('/users/{id}/{name}', function($id, $name){
//     return response()->json([
//         'success' => true,
//         'data' => [
//             'id' => $id,
//             'name' => $name
//         ]
//     ]);
// });


// //route pakai prefix

// Route::prefix('v1')->group(function(){

//     Route::get('/users', function(){
//         return response()->json([
//             'success' => true,
//             'data' => [
//                 [
//                     'id' => 1,
//                     'name' => 'John Doe',
//                     'email' => 'john@example.com'
//                 ],
//                 [
//                     'id' => 2,
//                     'name' => 'Jane Doe',
//                     'email' => 'jane@example.com'
//                 ]
//             ]
//         ]);
//     });

//     Route::post('/users', function(){
//         return response()->json([
//             'success' => true,
//             'message' => 'User berhasil dibuat'
//         ]);
//     });

//     Route::put('/users/{id}', function(){
//         return response()->json([
//             'success' => true,
//             'message' => 'User berhasil diupdate'
//         ]);
//     });

//     Route::patch('/users/{id}', function(){
//         return response()->json([
//             'success' => true,
//             'message' => 'User berhasil diupdate'
//         ]);
//     });

//     Route::delete('/users/{id}', function(){
//         return response()->json([
//             'success' => true,
//             'message' => 'User berhasil dihapus'
//         ]);
//     });

//     //get user query
//     Route::get('/users', function(Request $request){
//         $users = $request->query('name');
//         return response()->json([
//             'success' => true,
//             'data' => $users
//         ]);
//     });

//     //post with parameter
//     Route::post('/users', function(Request $request){
//         $name = $request->input('name');
//         $email = $request->input('email');
//         return response()->json([
//             'success' => true,
//             'message' => 'User berhasil dibuat',
//             'data' => [
//                 'name' => $name,
//                 'email' => $email
//             ]
//         ]);
//     });
// });

