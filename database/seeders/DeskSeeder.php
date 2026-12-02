<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ChildMidrash::query()->updateOrCreate(
            ['story_title' => 'Story 1'],
            [
                'story_title' => 'Story 1',
                'belongs_to' => 'Holiday or parasha 1',
                'age_band' => '4to6',
                'told_on' => '2026-12-02',
                'told' => true,
                'teller' => 'Teller 1',
                'script' => 'Notes for script on record 1.'
            ]
        );
        \App\Models\ChildMidrash::query()->updateOrCreate(
            ['story_title' => 'Story 2'],
            [
                'story_title' => 'Story 2',
                'belongs_to' => 'Holiday or parasha 2',
                'age_band' => '7to9',
                'told_on' => '2026-12-03',
                'told' => false,
                'teller' => 'Teller 2',
                'script' => 'Notes for script on record 2.'
            ]
        );
        \App\Models\ChildMidrash::query()->updateOrCreate(
            ['story_title' => 'Story 3'],
            [
                'story_title' => 'Story 3',
                'belongs_to' => 'Holiday or parasha 3',
                'age_band' => '10to12',
                'told_on' => '2026-12-04',
                'told' => true,
                'teller' => 'Teller 3',
                'script' => 'Notes for script on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Midrashkids Shul',
                'reach' => 'desk1@jewish-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'rabbi',
                'place_name' => 'Midrashkids Shul',
                'reach' => 'desk2@jewish-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'gabbai',
                'place_name' => 'Midrashkids Shul',
                'reach' => 'desk3@jewish-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Judaism desk.',
            ]
        );
    }
}
