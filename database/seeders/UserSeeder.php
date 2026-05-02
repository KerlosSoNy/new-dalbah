<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@app.com',
            'email_verified_at' => now(),
            'password' => Hash::make('123123'),
        ]);

        $role = Role::findByName('SuperAdmin', 'web')->first();
        $role->syncPermissions(Permission::where('guard_name', 'web')->get());
        $user->assignRole($role);
    }
}
