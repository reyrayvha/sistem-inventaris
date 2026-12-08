<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\SupplierRequest;
use App\Http\Resources\SupplierResource;
use App\Models\Supplier;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class SupplierController extends Controller
{
    // GET /api/suppliers
    public function index(): AnonymousResourceCollection
    {
        return SupplierResource::collection(Supplier::query()->orderBy('nama_supplier')->get());
    }

    // POST /api/suppliers (balasan 201)
    public function store(SupplierRequest $request): SupplierResource
    {
        // validated() hanya berisi kolom yang lolos aturan; kolom lain diabaikan.
        return new SupplierResource(Supplier::create($request->validated()));
    }

    // PUT /api/suppliers/{supplier}
    public function update(SupplierRequest $request, Supplier $supplier): SupplierResource
    {
        $supplier->update($request->validated());

        return new SupplierResource($supplier);
    }

    // DELETE /api/suppliers/{supplier}
    public function destroy(Supplier $supplier): Response
    {
        // Supplier yang sudah pernah memasok harus tetap ada demi riwayat.
        if ($supplier->transactions()->exists()) {
            throw new ApiException(409, 'RESOURCE_IN_USE', 'Supplier sudah punya transaksi.');
        }

        $supplier->delete();

        return response()->noContent();
    }
}
