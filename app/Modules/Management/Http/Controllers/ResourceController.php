<?php

namespace App\Modules\Management\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Models\Client;
use App\Modules\Identity\Models\User;
use App\Modules\Livestock\Models\JenisTernak;
use App\Modules\Livestock\Models\Kandang;
use App\Modules\Livestock\Models\Ternak;
use App\Modules\Operations\Models\HealthRecord;
use App\Modules\Operations\Models\Jabatan;
use App\Modules\Operations\Models\JenisProduksi;
use App\Modules\Operations\Models\Petugas;
use App\Modules\Operations\Models\ProductionRecord;
use App\Modules\Operations\Models\Tindakan;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ResourceController extends Controller
{
    private const DETAIL_RELATIONS = [
        'users' => ['client_id' => ['client', 'nama_peternakan']],
        'ternak' => [
            'client_id' => ['client', 'nama_peternakan'],
            'jenis_ternak_id' => ['jenisTernak', 'nama'],
            'kandang_id' => ['kandang', 'nama'],
        ],
        'kandang' => ['client_id' => ['client', 'nama_peternakan']],
        'health-records' => [
            'client_id' => ['client', 'nama_peternakan'],
            'ternak_id' => ['ternak', 'kode'],
            'petugas_id' => ['petugas.user', 'nama'],
            'tindakan_id' => ['tindakan', 'nama'],
        ],
        'production-records' => [
            'client_id' => ['client', 'nama_peternakan'],
            'ternak_id' => ['ternak', 'kode'],
            'jenis_produksi_id' => ['jenisProduksi', 'nama'],
            'kandang_id' => ['kandang', 'nama'],
        ],
        'petugas' => [
            'client_id' => ['client', 'nama_peternakan'],
            'user_id' => ['user', 'nama'],
            'jabatan_id' => ['jabatan', 'nama'],
        ],
    ];

    private const FIELD_LABELS = [
        'nama_peternakan' => 'Nama Peternakan',
        'client_id' => 'Peternakan',
        'no_telp' => 'Nomor Telepon',
        'nama' => 'Nama',
        'username' => 'Username',
        'role' => 'Peran',
        'kode' => 'Kode Ternak',
        'jenis_ternak_id' => 'Jenis Ternak',
        'kandang_id' => 'Kandang',
        'jenis_kelamin' => 'Jenis Kelamin',
        'tgl_lahir' => 'Tanggal Lahir',
        'jenis_produksi_id' => 'Jenis Produksi',
        'ternak_id' => 'Ternak',
        'petugas_id' => 'Petugas',
        'tindakan_id' => 'Tindakan',
        'tgl_pemeriksaan' => 'Tanggal Pemeriksaan',
        'berat_badan' => 'Berat Badan',
        'suhu_badan' => 'Suhu Badan',
        'diagnosa' => 'Diagnosa',
        'tgl_produksi' => 'Tanggal Produksi',
        'jumlah' => 'Jumlah',
        'suhu_min' => 'Suhu Minimum',
        'suhu_max' => 'Suhu Maksimum',
        'satuan' => 'Satuan',
        'kapasitas' => 'Kapasitas',
        'lokasi' => 'Lokasi',
        'alamat' => 'Alamat',
        'status' => 'Status',
        'user_id' => 'Nama Petugas',
        'jabatan_id' => 'Jabatan',
    ];

    public const CONFIG = [
        'clients' => [Client::class, 'Peternakan', ['nama_peternakan', 'alamat', 'no_telp', 'status'], ['nama_peternakan' => 'required|string|max:100', 'alamat' => 'required|string|max:255', 'no_telp' => 'required|string|max:20', 'status' => 'required|in:aktif,nonaktif']],
        'users' => [User::class, 'Pengguna', ['client_id', 'nama', 'no_telp', 'username', 'password', 'role', 'status'], ['client_id' => 'nullable|exists:clients,id', 'nama' => 'required|string|max:100', 'no_telp' => 'nullable|string|max:20', 'username' => 'required|string|max:30', 'password' => 'nullable|string|min:8', 'role' => 'required|in:admin,pemilik,petugas,pengepul', 'status' => 'required|in:aktif,nonaktif']],
        'ternak' => [Ternak::class, 'Ternak', ['kode', 'jenis_ternak_id', 'kandang_id', 'jenis_kelamin', 'tgl_lahir', 'status'], ['kode' => 'required|string|max:30', 'jenis_ternak_id' => 'required|exists:jenis_ternak,id', 'kandang_id' => 'required|exists:kandang,id', 'jenis_kelamin' => 'required|in:jantan,betina', 'tgl_lahir' => 'required|date', 'status' => 'required|in:aktif,terjual,mati']],
        'kandang' => [Kandang::class, 'Kandang', ['nama', 'lokasi', 'kapasitas', 'status'], ['nama' => 'required|string|max:100', 'lokasi' => 'required|string|max:255', 'kapasitas' => 'required|integer|min:1', 'status' => 'required|in:aktif,nonaktif']],
        'health-records' => [HealthRecord::class, 'Rekam Kesehatan', ['ternak_id', 'petugas_id', 'tindakan_id', 'tgl_pemeriksaan', 'berat_badan', 'suhu_badan', 'diagnosa'], ['ternak_id' => 'required|exists:ternak,id', 'petugas_id' => 'required|exists:petugas,id', 'tindakan_id' => 'nullable|exists:tindakan,id', 'tgl_pemeriksaan' => 'required|date', 'berat_badan' => 'required|numeric|min:0', 'suhu_badan' => 'required|numeric|min:0', 'diagnosa' => 'required|string']],
        'production-records' => [ProductionRecord::class, 'Rekam Produksi', ['ternak_id', 'jenis_produksi_id', 'kandang_id', 'tgl_produksi', 'jumlah'], ['ternak_id' => 'required|exists:ternak,id', 'jenis_produksi_id' => 'required|exists:jenis_produksi,id', 'kandang_id' => 'required|exists:kandang,id', 'tgl_produksi' => 'required|date', 'jumlah' => 'required|numeric|min:0']],
        'petugas' => [Petugas::class, 'Petugas', ['user_id', 'jabatan_id'], ['user_id' => 'required|exists:users,id', 'jabatan_id' => 'required|exists:jabatan,id']],
        'jenis-ternak' => [JenisTernak::class, 'Jenis Ternak', ['nama', 'suhu_min', 'suhu_max'], ['nama' => 'required|string|max:50', 'suhu_min' => 'nullable|numeric', 'suhu_max' => 'nullable|numeric']],
        'jenis-produksi' => [JenisProduksi::class, 'Jenis Produksi', ['nama', 'satuan'], ['nama' => 'required|string|max:50', 'satuan' => 'required|string|max:20']],
        'tindakan' => [Tindakan::class, 'Tindakan', ['nama'], ['nama' => 'required|string|max:100']],
        'jabatan' => [Jabatan::class, 'Jabatan', ['nama'], ['nama' => 'required|string|max:50']],
    ];

    public function index(Request $request): View
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label] = $this->config($resource);
        $items = $this->query($model)->latest()->paginate(10);

        return view('modules.management.index', compact('items', 'resource', 'label'));
    }

    public function create(Request $request): View
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label, $fields] = $this->config($resource);

        return view('modules.management.form', ['resource' => $resource, 'label' => $label, 'fields' => $fields, 'item' => null, ...$this->lookups($resource)]);
    }

    public function show(Request $request, int $id): View
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label, $fields] = $this->config($resource);
        $relationMap = self::DETAIL_RELATIONS[$resource] ?? [];
        $relations = array_unique(array_map(
            static fn (array $relation): string => $relation[0],
            array_values($relationMap),
        ));
        $item = $this->query($model)
            ->with($relations)
            ->findOrFail($id);
        $details = [];

        foreach ($fields as $field) {
            if (in_array($field, ['password', 'remember_token'], true)) {
                continue;
            }

            $relation = $relationMap[$field] ?? null;
            $value = $relation === null
                ? $item->getAttribute($field)
                : data_get($item, $relation[0].'.'.$relation[1]);

            $details[] = [
                'label' => self::FIELD_LABELS[$field] ?? ucfirst(str_replace('_', ' ', $field)),
                'value' => filled($value) ? (string) $value : '—',
            ];
        }

        if (! in_array('client_id', $fields, true) && $item->getAttribute('client_id') !== null) {
            $clientName = data_get($item, 'client.nama_peternakan');
            $details[] = [
                'label' => 'Peternakan',
                'value' => filled($clientName) ? (string) $clientName : '—',
            ];
        }

        $details[] = ['label' => 'Dibuat', 'value' => $item->created_at?->format('d/m/Y H:i') ?? '—'];
        $details[] = ['label' => 'Terakhir Diperbarui', 'value' => $item->updated_at?->format('d/m/Y H:i') ?? '—'];

        return view('modules.management.show', compact('details', 'item', 'label', 'resource'));
    }

    public function store(Request $request): RedirectResponse
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label, $fields, $rules] = $this->config($resource);
        $data = $request->validate($this->rules($resource, $rules));
        $this->scopeData($data);
        if ($resource === 'users' && blank($data['password'] ?? null)) {
            $data['password'] = 'password';
        }
        $model::create($data);

        return redirect()->route($this->routeName($resource, 'index'))->with('success', $label.' berhasil ditambahkan.');
    }

    public function edit(Request $request, int $id): View
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label, $fields] = $this->config($resource);
        $item = $this->query($model)->findOrFail($id);

        return view('modules.management.form', ['resource' => $resource, 'label' => $label, 'fields' => $fields, 'item' => $item, ...$this->lookups($resource)]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label, , $rules] = $this->config($resource);
        $item = $this->query($model)->findOrFail($id);
        $data = $request->validate($this->rules($resource, $rules, true));
        $this->scopeData($data);
        if ($resource === 'users' && blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        $item->update($data);

        return redirect()->route($this->routeName($resource, 'index'))->with('success', $label.' berhasil diperbarui.');
    }

    public function destroy(Request $request, int $id): RedirectResponse
    {
        $resource = $request->route('resource');
        $this->authorize($resource);
        [$model, $label] = $this->config($resource);
        $this->query($model)->findOrFail($id)->delete();

        return redirect()->route($this->routeName($resource, 'index'))->with('success', $label.' berhasil dihapus.');
    }

    public function reports(): View
    {
        return view('modules.management.reports');
    }

    private function authorize(string $resource): void
    {
        $role = auth()->user()->role;
        $adminResources = ['clients', 'users', 'jenis-ternak', 'jenis-produksi', 'tindakan', 'jabatan'];
        $ownerResources = ['ternak', 'kandang', 'health-records', 'production-records', 'petugas'];
        abort_unless(
            ($role === 'admin' && in_array($resource, $adminResources, true))
            || ($role === 'pemilik' && in_array($resource, $ownerResources, true))
            || ($role === 'petugas' && in_array($resource, ['ternak', 'health-records', 'production-records'], true)),
            403
        );
    }

    private function config(string $resource): array
    {
        abort_unless(isset(self::CONFIG[$resource]), 404);

        return self::CONFIG[$resource];
    }

    private function query(string $model): Builder
    {
        $query = $model::query();
        if (auth()->user()->role !== 'admin' && in_array('client_id', (new $model)->getFillable(), true)) {
            $query->where('client_id', auth()->user()->client_id);
        }

        return $query;
    }

    private function scopeData(array &$data): void
    {
        if (auth()->user()->role !== 'admin') {
            $data['client_id'] = auth()->user()->client_id;
        }
    }

    private function rules(string $resource, array $rules, bool $update = false): array
    {
        if ($resource === 'users') {
            $rules['username'] .= '|'.Rule::unique('users', 'username')->ignore(request()->route('id'));
            $rules['password'] = $update ? 'nullable|string|min:8' : 'required|string|min:8';
        }

        return $rules;
    }

    private function lookups(string $resource): array
    {
        $clientId = auth()->user()->client_id;

        return [
            'clients' => Client::query()->when($clientId, fn ($q) => $q->whereKey($clientId))->get(),
            'users' => User::query()->when($clientId, fn ($q) => $q->where('client_id', $clientId))->get(),
            'ternak' => Ternak::query()->when($clientId, fn ($q) => $q->where('client_id', $clientId))->get(),
            'kandang' => Kandang::query()->when($clientId, fn ($q) => $q->where('client_id', $clientId))->get(),
            'petugas' => Petugas::query()->when($clientId, fn ($q) => $q->where('client_id', $clientId))->get(),
            'jenisTernak' => JenisTernak::all(),
            'jenisProduksi' => JenisProduksi::all(),
            'tindakan' => Tindakan::all(),
            'jabatan' => Jabatan::all(),
        ];
    }

    private function routeName(string $resource, string $action): string
    {
        return 'management.'.$resource.'.'.$action;
    }
}
