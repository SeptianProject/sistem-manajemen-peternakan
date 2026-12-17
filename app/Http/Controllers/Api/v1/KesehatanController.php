<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreKesehatanRequest;
use App\Http\Requests\UpdateKesehatanRequest;
use App\Http\Resources\KesehatanResource;
use App\Modules\Operations\Models\HealthRecord;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class KesehatanController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return KesehatanResource::collection($this->query($request)->latest('tgl_pemeriksaan')->paginate());
    }

    public function store(StoreKesehatanRequest $request): JsonResponse
    {
        $kesehatan = HealthRecord::create([
            ...$request->validated(),
            'client_id' => $request->user()->client_id,
        ]);

        return (new KesehatanResource($kesehatan))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, HealthRecord $kesehatan): KesehatanResource
    {
        return new KesehatanResource($this->findForClient($request, $kesehatan));
    }

    public function update(UpdateKesehatanRequest $request, HealthRecord $kesehatan): KesehatanResource
    {
        $kesehatan = $this->findForClient($request, $kesehatan);
        $kesehatan->update($request->validated());

        return new KesehatanResource($kesehatan->refresh());
    }

    public function destroy(Request $request, HealthRecord $kesehatan): Response
    {
        $this->findForClient($request, $kesehatan)->delete();

        return response()->noContent();
    }

    private function query(Request $request): Builder
    {
        return HealthRecord::query()->where('client_id', $request->user()->client_id);
    }

    private function findForClient(Request $request, HealthRecord $kesehatan): HealthRecord
    {
        return $this->query($request)->findOrFail($kesehatan->id);
    }
}
