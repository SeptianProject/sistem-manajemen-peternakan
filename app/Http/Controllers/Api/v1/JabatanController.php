<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreJabatanRequest;
use App\Http\Requests\UpdateJabatanRequest;
use App\Http\Resources\JabatanResource;
use App\Modules\Operations\Models\Jabatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class JabatanController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return JabatanResource::collection(Jabatan::query()->orderBy('nama')->paginate());
    }

    public function store(StoreJabatanRequest $request): JsonResponse
    {
        return (new JabatanResource(Jabatan::create($request->validated())))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Jabatan $jabatan): JabatanResource
    {
        return new JabatanResource($jabatan);
    }

    public function update(UpdateJabatanRequest $request, Jabatan $jabatan): JabatanResource
    {
        $jabatan->update($request->validated());

        return new JabatanResource($jabatan->refresh());
    }

    public function destroy(Jabatan $jabatan): Response
    {
        abort_if(
            $jabatan->petugas()->exists(),
            Response::HTTP_CONFLICT,
            'Jabatan masih digunakan oleh data petugas.'
        );

        $jabatan->delete();

        return response()->noContent();
    }
}
