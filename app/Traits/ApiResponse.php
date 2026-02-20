<?php

namespace App\Traits;



trait ApiResponse {

    protected function successResponse($data, $message = "Berhasil", $code = 200){
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    protected function errorResponse($message = 'Gagal', $code = 400, $data = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data'    => $data
        ], $code);
    }
}
