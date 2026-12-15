<?php

namespace Database\Seeders;

use App\Modules\Identity\Models\Client;
use App\Modules\Identity\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $client = Client::query()->updateOrCreate(
            ['nama_peternakan' => 'Peternakan Demo'],
            [
                'alamat' => 'Jl. Peternakan No. 1',
                'no_telp' => '081234567890',
                'status' => 'aktif',
            ],
        );

        foreach ([
            [
                'username' => 'superadmin',
                'client_id' => null,
                'nama' => 'Superadmin',
                'no_telp' => null,
                'role' => 'admin',
                'status' => 'aktif',
            ],
            [
                'username' => 'pemilikdemo',
                'client_id' => $client->id,
                'nama' => 'Pemilik Demo',
                'no_telp' => '081234567890',
                'role' => 'pemilik',
                'status' => 'aktif',
            ],
            [
                'username' => 'petugasdemo',
                'client_id' => $client->id,
                'nama' => 'Petugas Demo',
                'no_telp' => '081234567892',
                'role' => 'petugas',
                'status' => 'aktif',
            ],
            [
                'username' => 'pengepuldemo',
                'client_id' => null,
                'nama' => 'Pengepul Demo',
                'no_telp' => '081234567893',
                'role' => 'pengepul',
                'status' => 'aktif',
            ],
        ] as $account) {
            $username = $account['username'];
            $generatedPassword = bin2hex(random_bytes(24));
            $user = User::query()->firstOrCreate(
                ['username' => $username],
                Arr::except($account, 'username') + ['password' => $generatedPassword],
            );
            $wasCreated = $user->wasRecentlyCreated;
            $user->forceFill($account)->save();

            if ($wasCreated && $this->command !== null && ! app()->environment('testing')) {
                $this->command->info("Demo account created: {$username} / {$generatedPassword}");
            }
        }

        $this->call([
            DashboardDemoSeeder::class,
            CommerceDemoSeeder::class,
        ]);
    }
}
