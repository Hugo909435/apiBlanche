<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;

class BaseController extends Controller
{
    protected function sendResponse($result, $message='')
    {
        return response()->json([
            'success' => $result,
        ]);
    }

    protected function sendError($errors, $errorMessage = '', $code = 404)
    {
        return response()->json([
            'errors'  => $errors,
        ], $code);
    }

}
