<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()["cache"]->forget("spatie.permission.cache");
        // Role Default
        $admin = Role::where("name", "admin")
            ->where("guard_name", "web")
            ->first();

        if (!$admin) {
            Role::create([
                "name" => "admin",
                "guard_name" => "web",
            ]);
        }

        $user = User::updateOrCreate(
            [
                'email' =>  'admin@mail.com',
            ],
            [
                'name'  => 'Admin',
                'password'  => bcrypt('p@ssword')
            ]
        );
        $user->assignRole('admin');
    }
}
