<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePetugasRequest;
use App\Http\Requests\UpdatePetugasRequest;
use App\Http\Resources\PetugasResource;
use App\Modules\Operations\Models\Petugas;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PetugasController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        return PetugasResource::collection($this->query($request)->latest()->paginate());
    }

    public function store(StorePetugasRequest $request): JsonResponse
    {
        $petugas = Petugas::create([
            ...$request->validated(),
            'client_id' => $request->user()->client_id,
        ]);

        return (new PetugasResource($petugas))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, Petugas $petugas): PetugasResource
    {
        return new PetugasResource($this->findForClient($request, $petugas));
    }

    public function update(UpdatePetugasRequest $request, Petugas $petugas): PetugasResource
    {
        $petugas = $this->findForClient($request, $petugas);
        $petugas->update($request->validated());

        return new PetugasResource($petugas->refresh());
    }

    public function destroy(Request $request, Petugas $petugas): Response
    {
        $petugas = $this->findForClient($request, $petugas);

        abort_if(
            $petugas->healthRecords()->exists(),
            Response::HTTP_CONFLICT,
            'Petugas masih digunakan oleh catatan kesehatan.'
        );

        $petugas->delete();

        return response()->noContent();
    }

    private function query(Request $request): Builder
    {
        return Petugas::query()->where('client_id', $request->user()->client_id);
    }

    private function findForClient(Request $request, Petugas $petugas): Petugas
    {
        return $this->query($request)->findOrFail($petugas->id);
    }
}
