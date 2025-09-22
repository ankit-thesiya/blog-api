<?php

namespace App\Traits;

trait ApiResponseTrait
{
    // ✅ Success response
    public function successResponse($message = 'Success', $data = [], $code = 200)
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $code);
    }

    // ❌ Error response
    public function errorResponse($message = 'Error', $error = null, $code = 500)
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'error' => $error
        ], $code);
    }

    // 🚫 Unauthorized (401)
    public function unauthorizedResponse($message = 'Unauthorized')
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 401);
    }

    // ⛔ Forbidden (403)
    public function forbiddenResponse($message = 'Forbidden')
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 403);
    }

    // 🔍 Not Found (404)
    public function notFoundResponse($message = 'Resource not found')
    {
        return response()->json([
            'success' => false,
            'message' => $message
        ], 404);
    }

    // 📛 Validation Error (422)
    public function validationErrorResponse($errors = [], $message = 'Validation failed')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'errors' => $errors
        ], 422);
    }
}