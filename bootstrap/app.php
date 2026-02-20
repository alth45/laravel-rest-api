<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',

        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {

         $exceptions->render(function (AuthenticationException $e, Request $request) {
            if ($request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda belum login atau token tidak valid',
                    'data'    => null
                ], 401);
            }
        });

        //api not found
        $exceptions->render(function (NotFoundHttpException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Endpoint atau Data tidak ditemukan',
                    'data' => null
                ], 404);
            }
        });

        //model not found
        $exceptions->render(function (ModelNotFoundHttpException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Model Data tidak ditemukan',
                    'data' => null
                ], 404);
            }
        });


        //method tidak di izinkan
        $exceptions->render(function (MethodNotAllowedHttpException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Method tidak di izinkan',
                    'data' => null
                ], 405);
            }
        });

        //validasi gagal
        $exceptions->render(function (ValidationException $e, Request $request){
            if($request->is('api/*')){
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'data' => null
                ], 422);
            }
        });

        //internal server eror
        $exceptions->render(function (\Throwable $e, Request $request) {
            if ($request->is('api/*')) {
                // kalau ini AuthenticationException jangan tangkap disini
                if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Anda belum login atau token tidak valid',
                        'data'    => null
                    ], 401);
                }

                return response()->json([
                    'success' => false,
                    'message' => app()->environment('production')
                                    ? 'Terjadi kesalahan pada server'
                                    : $e->getMessage(),
                    'data'    => null
                ], 500);
            }
        });

    })->create();
