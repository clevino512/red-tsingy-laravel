<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use Spatie\Permission\Models\Role;

class UsersAndRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // --- Créer les rôles ---
        $adminRole   = Role::firstOrCreate(['name' => 'admin',         'guard_name' => 'web']);
        $clientRole  = Role::firstOrCreate(['name' => 'client',        'guard_name' => 'web']);
        $receptRole  = Role::firstOrCreate(['name' => 'receptioniste', 'guard_name' => 'web']);

        // --- Créer un utilisateur pour chaque rôle ---
        $usersByRole = [
            'admin' => [
                'name'        => 'Super Admin',
                'email'       => 'admin@example.com',
                'phone'       => '+261320000000',
                'nationality' => 'resident',
                'password'    => Hash::make('Admin@1234'),
            ],
            'client' => [
                'name'        => 'Client Test',
                'email'       => 'client@example.com',
                'phone'       => '+261340000001',
                'nationality' => 'resident',
                'password'    => Hash::make('Client@1234'),
            ],
            'receptioniste' => [
                'name'        => 'Reception Test',
                'email'       => 'reception@example.com',
                'phone'       => '+261340000002',
                'nationality' => 'non_resident',
                'password'    => Hash::make('Reception@1234'),
            ],
        ];

        foreach ($usersByRole as $roleName => $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                array_merge($data, ['remember_token' => Str::random(10)])
            );

            // Assigner le rôle correspondant
            $user->assignRole($roleName);
        }
    }
}
