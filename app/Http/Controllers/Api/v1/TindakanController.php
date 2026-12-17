<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTindakanRequest;
use App\Http\Requests\UpdateTindakanRequest;
use App\Http\Resources\TindakanResource;
use App\Modules\Operations\Models\Tindakan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TindakanController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return TindakanResource::collection(Tindakan::query()->orderBy('nama')->paginate());
    }

    public function store(StoreTindakanRequest $request): JsonResponse
    {
        return (new TindakanResource(Tindakan::create($request->validated())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Tindakan $tindakan): TindakanResource
    {
        return new TindakanResource($tindakan);
    }

    public function update(UpdateTindakanRequest $request, Tindakan $tindakan): TindakanResource
    {
        $tindakan->update($request->validated());

        return new TindakanResource($tindakan->refresh());
    }

    public function destroy(Tindakan $tindakan): Response
    {
        abort_if(
            $tindakan->healthRecords()->exists(),
            Response::HTTP_CONFLICT,
            'Tindakan masih digunakan oleh catatan kesehatan.'
        );

        $tindakan->delete();

        return response()->noContent();
    }
}
