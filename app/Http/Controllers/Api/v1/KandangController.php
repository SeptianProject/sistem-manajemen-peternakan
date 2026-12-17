<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKandangRequest;
use App\Http\Requests\UpdateKandangRequest;
use App\Http\Resources\KandangResource;
use App\Modules\Livestock\Models\Kandang;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class KandangController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return KandangResource::collection(
            $this->query($request)->orderBy('nama')->paginate()
        );
    }

    public function store(StoreKandangRequest $request): JsonResponse
    {
        $kandang = Kandang::create([
            ...$request->validated(),
            'client_id' => $request->user()->client_id,
        ])->refresh();

        return (new KandangResource($kandang))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, Kandang $kandang): KandangResource
    {
        return new KandangResource($this->findForClient($request, $kandang));
    }

    public function update(UpdateKandangRequest $request, Kandang $kandang): KandangResource
    {
        $kandang = $this->findForClient($request, $kandang);
        $kandang->update($request->validated());

        return new KandangResource($kandang->refresh());
    }

    public function destroy(Request $request, Kandang $kandang): Response
    {
        $kandang = $this->findForClient($request, $kandang);

        abort_if(
            $kandang->ternak()->exists() || $kandang->productionRecords()->exists(),
            Response::HTTP_CONFLICT,
            'Kandang masih digunakan oleh data ternak atau produksi.'
        );

        $kandang->delete();

        return response()->noContent();
    }

    private function query(Request $request): Builder
    {
        return Kandang::query()->where('client_id', $request->user()->client_id);
    }

    private function findForClient(Request $request, Kandang $kandang): Kandang
    {
        return $this->query($request)->findOrFail($kandang->id);
    }
}
