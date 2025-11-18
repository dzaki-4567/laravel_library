<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles
        $adminRole = Role::create([
            "role_name" => "admin"
        ]);

        $userRole = Role::create([
            "role_name" => "member"
        ]);

        // Create admin user
        $admin = User::create([
            "name" => "Admin",
            "email" => "admin@gmail.com",
            "password" => bcrypt("admin1234")
        ]);

        // Create regular user
        $member = User::create([
            "name" => "User",
            "email" => "user@gmail.com",
            "password" => bcrypt("user1234")
        ]);

        // Attach roles to users
        $admin->role()->attach($adminRole->id);
        $member->role()->attach($userRole->id);

        echo "Users and roles created successfully!\n";
        echo "Admin - Email: admin@gmail.com, Password: admin1234\n";
        echo "User - Email: user@gmail.com, Password: user1234\n";
    }
}
