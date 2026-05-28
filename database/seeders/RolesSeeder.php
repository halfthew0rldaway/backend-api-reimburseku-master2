<?php

namespace Database\Seeders;

use App\Models\Roles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = new Roles();
        $role->role_name = "Staff";
        $role->slug = Str::slug($role->role_name);
        $role->save();
        $role = new Roles();
        $role->role_name = "Finance Staff";
        $role->slug = Str::slug($role->role_name);
        $role->save();
        $role = new Roles();
        $role->role_name = "Admin";
        $role->slug = Str::slug($role->role_name);
        $role->save();
    }
}
