<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisProduksiRequest;
use App\Http\Requests\UpdateJenisProduksiRequest;
use App\Http\Resources\JenisProduksiResource;
use App\Modules\Operations\Models\JenisProduksi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class JenisProduksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        return JenisProduksiResource::collection(
            JenisProduksi::query()->orderBy('nama')->paginate()
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreJenisProduksiRequest $request): JsonResponse
    {
        return (new JenisProduksiResource(JenisProduksi::create($request->validated())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * Display the specified resource.
     */
    public function show(JenisProduksi $jenisProduksi): JenisProduksiResource
    {
        return new JenisProduksiResource($jenisProduksi);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateJenisProduksiRequest $request, JenisProduksi $jenisProduksi): JenisProduksiResource
    {
        $jenisProduksi->update($request->validated());

        return new JenisProduksiResource($jenisProduksi->refresh());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JenisProduksi $jenisProduksi): Response
    {
        abort_if(
            $jenisProduksi->productionRecords()->exists(),
            Response::HTTP_CONFLICT,
            'Jenis produksi masih digunakan oleh catatan produksi.'
        );

        $jenisProduksi->delete();

        return response()->noContent();
    }
}
