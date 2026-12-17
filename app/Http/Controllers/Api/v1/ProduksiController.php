<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProduksiRequest;
use App\Http\Requests\UpdateProduksiRequest;
use App\Http\Resources\ProduksiResource;
use App\Modules\Operations\Models\ProductionRecord;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProduksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $produksi = ProductionRecord::query()
            ->where('client_id', $request->user()->client_id)
            ->latest('tgl_produksi')
            ->paginate();

        return ProduksiResource::collection($produksi);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProduksiRequest $request): JsonResponse
    {
        $produksi = ProductionRecord::create([
            ...$request->validated(),
            'client_id' => $request->user()->client_id,
        ]);

        return (new ProduksiResource($produksi))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, ProductionRecord $produksi): ProduksiResource
    {
        $produksi = ProductionRecord::query()
            ->where('client_id', $request->user()->client_id)
            ->findOrFail($produksi->id);

        return new ProduksiResource($produksi);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProduksiRequest $request, ProductionRecord $produksi): ProduksiResource
    {
        $produksi = ProductionRecord::query()
            ->where('client_id', $request->user()->client_id)
            ->findOrFail($produksi->id);

        $produksi->update($request->validated());

        return new ProduksiResource($produksi->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, ProductionRecord $produksi): Response
    {
        $produksi = ProductionRecord::query()
            ->where('client_id', $request->user()->client_id)
            ->findOrFail($produksi->id);

        $produksi->delete();

        return response()->noContent();
    }
}
