<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClientRequest;
use App\Http\Requests\UpdateClientRequest;
use App\Http\Resources\ClientResource;
use App\Modules\Identity\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ClientController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->ensureAdmin($request);

        return ClientResource::collection(Client::query()->latest()->paginate());
    }

    public function store(StoreClientRequest $request): JsonResponse
    {
        $client = Client::create($request->validated())->refresh();

        return (new ClientResource($client))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Request $request, Client $client): ClientResource
    {
        $this->ensureAdmin($request);

        return new ClientResource($client);
    }

    public function update(UpdateClientRequest $request, Client $client): ClientResource
    {
        $client->update($request->validated());

        return new ClientResource($client->refresh());
    }

    public function destroy(Request $request, Client $client): Response
    {
        $this->ensureAdmin($request);

        abort_if(
            $client->users()->exists()
                || $client->kandang()->exists()
                || $client->ternak()->exists()
                || $client->petugas()->exists()
                || $client->healthRecords()->exists()
                || $client->productionRecords()->exists(),
            Response::HTTP_CONFLICT,
            'Client masih memiliki data terkait.'
        );

        $client->delete();

        return response()->noContent();
    }

    private function ensureAdmin(Request $request): void
    {
        abort_unless($request->user()->role === 'admin', Response::HTTP_FORBIDDEN);
    }
}
