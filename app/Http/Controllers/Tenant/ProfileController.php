<?php

declare(strict_types=1);

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Profile;
use Illuminate\Http\JsonResponse;

class ProfileController extends Controller
{
    /**
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $profiles = Profile::query()->get();

        return $this->jsonResponse($profiles);
    }
}
