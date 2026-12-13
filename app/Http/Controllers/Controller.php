<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;

abstract class Controller
{
    /**
     * Bentuk daftar berhalaman sesuai API Contract: { data: [...], meta: {...} }.
     *
     * @param  class-string<\Illuminate\Http\Resources\Json\JsonResource>  $resource
     */
    protected function paginated(LengthAwarePaginator $halaman, string $resource): JsonResponse
    {
        return response()->json([
            'data' => $resource::collection($halaman->getCollection())->resolve(),
            'meta' => [
                'current_page' => $halaman->currentPage(),
                'per_page' => $halaman->perPage(),
                'total' => $halaman->total(),
                'last_page' => $halaman->lastPage(),
            ],
        ]);
    }
}
