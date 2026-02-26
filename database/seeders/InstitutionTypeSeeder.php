<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class InstitutionTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'name' => 'Nido / Inicial',
                'slug' => 'nido',
                'default_config' => json_encode(['allows_naps' => true, 'requires_diaper_log' => true]),
            ],
            [
                'name' => 'Colegio (Primaria/Secundaria)',
                'slug' => 'colegio',
                'default_config' => json_encode(['allows_grading' => true, 'requires_minedu_report' => true]),
            ],
            [
                'name' => 'Academia Pre-Universitaria',
                'slug' => 'academia',
                'default_config' => json_encode(['allows_simulacros' => true, 'ranking_system' => true]),
            ],
        ];

        DB::table('institution_types')->insert($types);
    }
}