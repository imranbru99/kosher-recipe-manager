<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\KosherRecipe::query()->updateOrCreate(
            ['recipe_name' => 'Recipe 1'],
            [
                'recipe_name' => 'Recipe 1',
                'category' => 'meat',
                'serves' => 3,
                'passover' => true,
                'hechsher_note' => 'Hechsher note 1',
                'last_made' => '2026-12-02',
                'method' => 'Notes for method on record 1.'
            ]
        );
        \App\Models\KosherRecipe::query()->updateOrCreate(
            ['recipe_name' => 'Recipe 2'],
            [
                'recipe_name' => 'Recipe 2',
                'category' => 'dairy',
                'serves' => 7,
                'passover' => false,
                'hechsher_note' => 'Hechsher note 2',
                'last_made' => '2026-12-03',
                'method' => 'Notes for method on record 2.'
            ]
        );
        \App\Models\KosherRecipe::query()->updateOrCreate(
            ['recipe_name' => 'Recipe 3'],
            [
                'recipe_name' => 'Recipe 3',
                'category' => 'pareve',
                'serves' => 11,
                'passover' => true,
                'hechsher_note' => 'Hechsher note 3',
                'last_made' => '2026-12-04',
                'method' => 'Notes for method on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Kosherpot Shul',
                'reach' => 'desk1@kosher-recipe-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Kosherpot Shul',
                'reach' => 'desk2@kosher-recipe-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Kosherpot Shul',
                'reach' => 'desk3@kosher-recipe-manager.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
