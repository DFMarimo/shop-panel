<?php

namespace App\Exceptions\Category;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

abstract class CategoryException extends Exception
{
    abstract public function statusCode(): int;

    public function render(Request $request): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'message' => $this->getMessage(),
            ], $this->statusCode());
        }

        return back()
            ->withInput()
            ->withErrors(['category' => $this->getMessage()]);
    }

    public function report(): void
    {
        Log::error($this->getMessage(), [
            'exception' => static::class,
            'status' => $this->statusCode(),
        ]);
    }
}
