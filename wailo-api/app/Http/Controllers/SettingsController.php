<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateSettingsRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        return response()->json($request->user()->settings);
    }

    public function update(UpdateSettingsRequest $request): JsonResponse
    {
        $settings = $request->user()->settings;
        $settings->update($request->validated());

        return response()->json($settings);
    }
}
