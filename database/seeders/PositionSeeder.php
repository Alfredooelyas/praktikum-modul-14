<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('positions')->insert([
            [
                'code' => 'CEO',
                'name' => 'Chief Executive Officer',
                'description' => 'Pimpinan perusahaan',
            ],
            [
                'code' => 'MGR',
                'name' => 'Manager',
                'description' => 'Mengelola kegiatan perusahaan',
            ],
            [
                'code' => 'DEV',
                'name' => 'Developer',
                'description' => 'Mengembangkan aplikasi',
            ],
        ]);

        // FACTORY
        Position::factory()
            ->count(5)
            ->create();
    }
}
