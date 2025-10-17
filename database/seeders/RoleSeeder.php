<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'name'       => 'Admin',
            'guard_name' => 'web',
        ]);

        Role::create([
            'name'       => 'Member',
            'guard_name' => 'web',
        ]);

        Role::create([
            'name'       => 'Billing',
            'guard_name' => 'web',
        ]);
    }
}
