<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTernakRequest;
use App\Http\Requests\UpdateTernakRequest;
use App\Http\Resources\TernakResource;
use App\Modules\Livestock\Models\Ternak;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TernakController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return TernakResource::collection($this->query($request)->latest()->paginate());
    }

    public function store(StoreTernakRequest $request): JsonResponse
    {
        $ternak = Ternak::create([
            ...$request->validated(),
            'client_id' => $request->user()->client_id,
        ])->refresh();

        return (new TernakResource($ternak))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, Ternak $ternak): TernakResource
    {
        return new TernakResource($this->findForClient($request, $ternak));
    }

    public function update(UpdateTernakRequest $request, Ternak $ternak): TernakResource
    {
        $ternak = $this->findForClient($request, $ternak);
        $ternak->update($request->validated());

        return new TernakResource($ternak->refresh());
    }

    public function destroy(Request $request, Ternak $ternak): Response
    {
        $ternak = $this->findForClient($request, $ternak);

        abort_if(
            $ternak->healthRecords()->exists() || $ternak->productionRecords()->exists(),
            Response::HTTP_CONFLICT,
            'Ternak masih memiliki catatan kesehatan atau produksi.'
        );

        $ternak->delete();

        return response()->noContent();
    }

    private function query(Request $request): Builder
    {
        return Ternak::query()->where('client_id', $request->user()->client_id);
    }

    private function findForClient(Request $request, Ternak $ternak): Ternak
    {
        return $this->query($request)->findOrFail($ternak->id);
    }
}
