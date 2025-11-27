<?php

namespace App\Helpers;

class ResponseHelper
{
    public static function successResponse($data, $message = 'Success', $statusCode = 200)
    {
        return response()->json([
            'success' => true,
            'data' => $data,
            'message' => $message
        ], $statusCode);
    }

    public static function errorResponse($message, $statusCode = 400, $data = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data
        ], $statusCode);
    }

    public static function exceptionResponse(\Exception $e, $statusCode = 400, $message = null)
    {
        return response()->json([
            'success' => false,
            'message' => $message ?? $e->getMessage(),
            'error' => $e->getMessage(),
            'code' => $e->getCode(),
        ], $statusCode);
    }
}
