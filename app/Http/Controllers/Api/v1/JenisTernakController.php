<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJenisTernakRequest;
use App\Http\Requests\UpdateJenisTernakRequest;
use App\Http\Resources\JenisTernakResource;
use App\Modules\Livestock\Models\JenisTernak;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class JenisTernakController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return JenisTernakResource::collection(JenisTernak::query()->orderBy('nama')->paginate());
    }

    public function store(StoreJenisTernakRequest $request): JsonResponse
    {
        return (new JenisTernakResource(JenisTernak::create($request->validated())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(JenisTernak $jenisTernak): JenisTernakResource
    {
        return new JenisTernakResource($jenisTernak);
    }

    public function update(UpdateJenisTernakRequest $request, JenisTernak $jenisTernak): JenisTernakResource
    {
        $jenisTernak->update($request->validated());

        return new JenisTernakResource($jenisTernak->refresh());
    }

    public function destroy(JenisTernak $jenisTernak): Response
    {
        abort_if(
            $jenisTernak->ternak()->exists(),
            Response::HTTP_CONFLICT,
            'Jenis ternak masih digunakan oleh data ternak.'
        );

        $jenisTernak->delete();

        return response()->noContent();
    }
}
