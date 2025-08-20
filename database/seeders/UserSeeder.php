<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdmin = Role::where('name', 'super_admin')->first();
        $lpsAdmin = Role::where('name', 'lps_admin')->first();
        $lpsCampo = Role::where('name', 'lps_campo')->first();

        User::firstOrCreate(
            ['email' => 'superadmin@rutometro.com'],
            [
                'name' => 'Super Administrador',
                'password' => Hash::make('admin123'),
                'role_id' => $superAdmin?->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'admin@lps.pe'],
            [
                'name' => 'LPS Admin',
                'password' => Hash::make('lps123'),
                'role_id' => $lpsAdmin?->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'juan@lps.pe'],
            [
                'name' => 'Juan Técnico',
                'password' => Hash::make('campo123'),
                'role_id' => $lpsCampo?->id,
            ]
        );

        User::firstOrCreate(
            ['email' => 'maria@lps.pe'],
            [
                'name' => 'María Campo',
                'password' => Hash::make('campo123'),
                'role_id' => $lpsCampo?->id,
            ]
        );

        User::factory(10)->create();
    }
}
