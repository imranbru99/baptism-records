<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\BaptismRow::query()->updateOrCreate(
            ['candidate' => 'Candidate 1'],
            [
                'candidate' => 'Candidate 1',
                'baptized_on' => '2026-12-02',
                'minister' => 'Minister 1',
                'godparents' => 'Godparents 1',
                'infant' => true,
                'register_no' => 'Register number 1',
                'margin' => 'Notes for register margin on record 1.'
            ]
        );
        \App\Models\BaptismRow::query()->updateOrCreate(
            ['candidate' => 'Candidate 2'],
            [
                'candidate' => 'Candidate 2',
                'baptized_on' => '2026-12-03',
                'minister' => 'Minister 2',
                'godparents' => 'Godparents 2',
                'infant' => false,
                'register_no' => 'Register number 2',
                'margin' => 'Notes for register margin on record 2.'
            ]
        );
        \App\Models\BaptismRow::query()->updateOrCreate(
            ['candidate' => 'Candidate 3'],
            [
                'candidate' => 'Candidate 3',
                'baptized_on' => '2026-12-04',
                'minister' => 'Minister 3',
                'godparents' => 'Godparents 3',
                'infant' => true,
                'register_no' => 'Register number 3',
                'margin' => 'Notes for register margin on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Fontbook Ministry',
                'reach' => 'desk1@baptism-records.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'deacon',
                'place_name' => 'Fontbook Ministry',
                'reach' => 'desk2@baptism-records.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'elder',
                'place_name' => 'Fontbook Ministry',
                'reach' => 'desk3@baptism-records.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Christianity desk.',
            ]
        );
    }
}
