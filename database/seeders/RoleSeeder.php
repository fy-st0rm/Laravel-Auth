<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Role;


class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([Role::ADMIN, Role::MODERATOR, Role::USER] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }
    }
}
