<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('employees')->insert([
            [
                'firstname' => 'Purnama',
                'lastname' => 'Anaking',
                'email' => 'purnama@example.com',
                'age' => 30,
                'position_id' => 1,
            ],
            [
                'firstname' => 'Adzanil',
                'lastname' => 'Akbar',
                'email' => 'adzanil@example.com',
                'age' => 28,
                'position_id' => 2,
            ],
            [
                'firstname' => 'Berlian',
                'lastname' => 'Putri',
                'email' => 'berlian@example.com',
                'age' => 27,
                'position_id' => 3,
            ],
        ]);

        // FACTORY
        Employee::factory()
            ->count(10)
            ->recycle(Position::all())
            ->create();
    }
}
