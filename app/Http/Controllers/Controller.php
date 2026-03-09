<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class Controller
{
    protected function jsonResponse(mixed $data): JsonResponse
    {
        return new JsonResponse($data, 200, [], JSON_PRETTY_PRINT);
    }
}
