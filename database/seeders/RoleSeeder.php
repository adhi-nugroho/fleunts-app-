<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Student', 'slug' => 'student'],
            ['name' => 'Teacher', 'slug' => 'teacher'],
            ['name' => 'Admin', 'slug' => 'admin'],
            ['name' => 'Moderator', 'slug' => 'moderator'],
            ['name' => 'Kepala Akademik', 'slug' => 'head_of_academic'],
            ['name' => 'General Affair', 'slug' => 'ga'],
            ['name' => 'IT', 'slug' => 'it'],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(['slug' => $role['slug']], $role);
        }
    }
}
