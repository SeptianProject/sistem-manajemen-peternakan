<?php

namespace Database\Seeders;

use App\Modules\Identity\Models\Client;
use App\Modules\Identity\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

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

        $isProduction = app()->isProduction();

        $accounts = [
            ['username' => 'superadmin', 'client_id' => null, 'nama' => 'Superadmin', 'no_telp' => null, 'role' => 'admin', 'status' => 'aktif'],
            ['username' => 'pemilikdemo', 'client_id' => $client->id, 'nama' => 'Pemilik Demo', 'no_telp' => '081234567890', 'role' => 'pemilik', 'status' => 'aktif'],
            ['username' => 'petugasdemo', 'client_id' => $client->id, 'nama' => 'Petugas Demo', 'no_telp' => '081234567892', 'role' => 'petugas', 'status' => 'aktif'],
            ['username' => 'pengepuldemo', 'client_id' => null, 'nama' => 'Pengepul Demo', 'no_telp' => '081234567893', 'role' => 'pengepul', 'status' => 'aktif'],
        ];

        foreach ($accounts as $account) {
            $configuredPassword = config('app.demo_password');
            $hasCustomPassword = is_string($configuredPassword) && $configuredPassword !== '';
            $password = $isProduction
                ? ($hasCustomPassword ? $configuredPassword : bin2hex(random_bytes(24)))
                : 'password';

            $user = User::query()->firstOrNew(['username' => $account['username']]);
            $user->forceFill(Arr::except($account, 'username'));

            // Password hanya di-set saat user baru dibuat,
            // supaya akun yang sudah ada tidak berubah diam-diam.
            if (! $user->exists) {
                $user->forceFill(['password' => Hash::make($password)]);
            }

            $user->save();

            if ($user->wasRecentlyCreated && $this->command !== null && ! app()->environment('testing')) {
                $label = ($isProduction && $hasCustomPassword) ? '(dari DEMO_USER_PASSWORD)' : $password;
                $this->command->info("Demo account: {$account['username']} / {$label}");
            }
        }

        $this->call([
            DashboardDemoSeeder::class,
            CommerceDemoSeeder::class,
        ]);
    }
}
