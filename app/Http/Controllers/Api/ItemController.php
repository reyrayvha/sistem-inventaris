<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Http\Resources\ItemResource;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ItemController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Item::query()->with('category')->orderBy('id');

        if ($request->filled('search')) {
            $search = $request->string('search')->toString();
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('status')) {
            $status = strtoupper($request->string('status')->toString());
            if ($status === 'MINIMUM') {
                $query->whereColumn('stok_saat_ini', '<=', 'stok_minimum');
            } elseif ($status === 'AMAN') {
                $query->whereColumn('stok_saat_ini', '>', 'stok_minimum');
            }
        }

        return ItemResource::collection($query->get());
    }

    public function show(Item $item): ItemResource
    {
        $item->load('category');

        return new ItemResource($item);
    }

    public function store(StoreItemRequest $request): JsonResponse
    {
        $item = Item::create($request->validated());
        $item->load('category');

        return (new ItemResource($item))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateItemRequest $request, Item $item): ItemResource
    {
        $item->update($request->validated());

        return new ItemResource($item->fresh('category'));
    }

    public function destroy(Item $item): Response
    {
        if ($item->transactions()->exists()) {
            throw new ApiException(
                409,
                'RESOURCE_IN_USE',
                'Barang masih digunakan oleh transaksi.'
            );
        }

        $item->delete();

        return response()->noContent();
    }
}