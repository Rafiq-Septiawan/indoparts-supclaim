<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Placement;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DummyUserSeeder extends Seeder
{
    public function run(): void
    {
        $produksi1 = Division::where('name', 'PRODUKSI 1')->firstOrFail();
        $produksi2 = Division::where('name', 'PRODUKSI 2')->firstOrFail();
        $receiving = Division::where('name', 'RECEIVING')->firstOrFail();

        $dummyUsers = [
            ['employee_id' => 'DMY101', 'name' => 'Agus Santoso', 'division' => $produksi1],
            ['employee_id' => 'DMY102', 'name' => 'Bambang Wijaya', 'division' => $produksi1],
            ['employee_id' => 'DMY103', 'name' => 'Citra Lestari', 'division' => $produksi1],
            ['employee_id' => 'DMY104', 'name' => 'Dedi Kurniawan', 'division' => $produksi1],
            ['employee_id' => 'DMY201', 'name' => 'Eko Prasetyo', 'division' => $produksi2],
            ['employee_id' => 'DMY202', 'name' => 'Fitri Handayani', 'division' => $produksi2],
            ['employee_id' => 'DMY203', 'name' => 'Gilang Ramadhan', 'division' => $produksi2],
            ['employee_id' => 'DMY301', 'name' => 'Hendra Gunawan', 'division' => $receiving],
            ['employee_id' => 'DMY302', 'name' => 'Indah Permata', 'division' => $receiving],
            ['employee_id' => 'DMY303', 'name' => 'Joko Susilo', 'division' => $receiving],
        ];

        DB::transaction(function () use ($dummyUsers) {
            foreach ($dummyUsers as $item) {
                $user = User::firstOrCreate(
                    ['employee_id' => $item['employee_id']],
                    [
                        'name' => $item['name'],
                        'role' => 'user',
                        'password' => '123456',
                        'is_active' => true,
                        'must_change_password' => false,
                    ]
                );

                if (! $user->activePlacement()->exists()) {
                    Placement::create([
                        'user_id' => $user->id,
                        'division_id' => $item['division']->id,
                        'position' => 'user',
                        'start_date' => today(),
                    ]);
                }
            }

            User::firstOrCreate(
                ['employee_id' => 'PRODUKSI'],
                [
                    'name' => 'Akun Pusat Produksi',
                    'role' => 'produksi',
                    'password' => '123456',
                    'is_active' => true,
                    'must_change_password' => false,
                ]
            );

            User::firstOrCreate(
                ['employee_id' => 'RECEIVING'],
                [
                    'name' => 'Akun Pusat Receiving',
                    'role' => 'receiving',
                    'password' => '123456',
                    'is_active' => true,
                    'must_change_password' => false,
                ]
            );
        });
    }
}
