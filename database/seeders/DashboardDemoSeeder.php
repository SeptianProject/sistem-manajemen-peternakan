<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;

class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $client = Client::query()
            ->where('nama_peternakan', 'Peternakan Demo')
            ->firstOrFail();

        $speciesByName = [];
        foreach ([
            ['nama' => 'Sapi Perah', 'suhu_min' => 37.5, 'suhu_max' => 39.5],
            ['nama' => 'Sapi Potong', 'suhu_min' => 37.5, 'suhu_max' => 39.5],
            ['nama' => 'Ayam Petelur', 'suhu_min' => 40.0, 'suhu_max' => 42.0],
            ['nama' => 'Ayam Pedaging', 'suhu_min' => 40.0, 'suhu_max' => 42.0],
        ] as $speciesData) {
            $speciesByName[$speciesData['nama']] = JenisTernak::query()->updateOrCreate(
                ['nama' => $speciesData['nama']],
                [
                    'suhu_min' => $speciesData['suhu_min'],
                    'suhu_max' => $speciesData['suhu_max'],
                ],
            );
        }

        $productionTypesByName = [];
        foreach ([
            ['nama' => 'Susu', 'satuan' => 'Liter'],
            ['nama' => 'Telur', 'satuan' => 'Butir'],
            ['nama' => 'Daging', 'satuan' => 'Kg'],
        ] as $productionTypeData) {
            $productionTypesByName[$productionTypeData['nama']] = JenisProduksi::query()->updateOrCreate(
                ['nama' => $productionTypeData['nama']],
                ['satuan' => $productionTypeData['satuan']],
            );
        }

        $actionsByName = [];
        foreach (['Pemeriksaan Rutin', 'Vaksinasi', 'Pemberian Vitamin'] as $actionName) {
            $actionsByName[$actionName] = Tindakan::query()->firstOrCreate(['nama' => $actionName]);
        }

        $positionsByName = [];
        foreach (['Petugas Kandang', 'Petugas Kesehatan', 'Petugas Produksi'] as $positionName) {
            $positionsByName[$positionName] = Jabatan::query()->firstOrCreate(['nama' => $positionName]);
        }

        $barnsByName = [];
        foreach ([
            'Kandang Sapi Perah' => ['lokasi' => 'Blok A', 'kapasitas' => 20],
            'Kandang Sapi Potong' => ['lokasi' => 'Blok B', 'kapasitas' => 20],
            'Kandang Ayam Petelur' => ['lokasi' => 'Blok C', 'kapasitas' => 100],
            'Kandang Ayam Pedaging' => ['lokasi' => 'Blok D', 'kapasitas' => 100],
        ] as $barnName => $barnData) {
            $barnsByName[$barnName] = Kandang::query()->updateOrCreate(
                ['client_id' => $client->id, 'nama' => $barnName],
                [
                    'lokasi' => $barnData['lokasi'],
                    'kapasitas' => $barnData['kapasitas'],
                    'status' => 'aktif',
                ],
            );
        }

        $staffUser = User::query()->where('username', 'petugasdemo')->firstOrFail();
        $staff = Petugas::query()->updateOrCreate(
            ['user_id' => $staffUser->id],
            [
                'client_id' => $client->id,
                'jabatan_id' => $positionsByName['Petugas Kesehatan']->id,
            ],
        );

        $today = today()->toDateString();
        foreach ([
            [
                'kode' => 'DEMO-SP-001',
                'species' => 'Sapi Perah',
                'barn' => 'Kandang Sapi Perah',
                'sex' => 'betina',
                'age_years' => 3,
                'production' => 'Susu',
                'quantity' => 18.5,
                'weight' => 420,
                'temperature' => 38.2,
            ],
            [
                'kode' => 'DEMO-SO-001',
                'species' => 'Sapi Potong',
                'barn' => 'Kandang Sapi Potong',
                'sex' => 'jantan',
                'age_years' => 2,
                'production' => 'Daging',
                'quantity' => 25,
                'weight' => 510,
                'temperature' => 38.4,
            ],
            [
                'kode' => 'DEMO-AP-001',
                'species' => 'Ayam Petelur',
                'barn' => 'Kandang Ayam Petelur',
                'sex' => 'betina',
                'age_years' => 1,
                'production' => 'Telur',
                'quantity' => 24,
                'weight' => 2.1,
                'temperature' => 41.0,
            ],
            [
                'kode' => 'DEMO-AB-001',
                'species' => 'Ayam Pedaging',
                'barn' => 'Kandang Ayam Pedaging',
                'sex' => 'jantan',
                'age_years' => 1,
                'production' => 'Daging',
                'quantity' => 12,
                'weight' => 2.5,
                'temperature' => 41.2,
            ],
        ] as $animalData) {
            $animal = Ternak::query()->updateOrCreate(
                ['client_id' => $client->id, 'kode' => $animalData['kode']],
                [
                    'jenis_ternak_id' => $speciesByName[$animalData['species']]->id,
                    'kandang_id' => $barnsByName[$animalData['barn']]->id,
                    'jenis_kelamin' => $animalData['sex'],
                    'tgl_lahir' => today()->subYears($animalData['age_years'])->toDateString(),
                    'status' => 'aktif',
                ],
            );

            HealthRecord::query()->updateOrCreate(
                [
                    'client_id' => $client->id,
                    'ternak_id' => $animal->id,
                    'tgl_pemeriksaan' => $today,
                ],
                [
                    'petugas_id' => $staff->id,
                    'tindakan_id' => $actionsByName['Pemeriksaan Rutin']->id,
                    'berat_badan' => $animalData['weight'],
                    'suhu_badan' => $animalData['temperature'],
                    'diagnosa' => 'Kondisi sehat dan pemantauan rutin.',
                ],
            );

            ProductionRecord::query()->updateOrCreate(
                [
                    'client_id' => $client->id,
                    'ternak_id' => $animal->id,
                    'tgl_produksi' => $today,
                ],
                [
                    'jenis_produksi_id' => $productionTypesByName[$animalData['production']]->id,
                    'kandang_id' => $animal->kandang_id,
                    'jumlah' => $animalData['quantity'],
                ],
            );
        }
    }
}
