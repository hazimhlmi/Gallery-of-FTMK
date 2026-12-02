<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

class CourseAchievementsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Remove old data
        DB::table('achievements')->delete();

        $courses = [
            'AI' => 'Artificial Intelligence',
            'Software' => 'Software Engineering',
            'Database' => 'Database Management',
            'Networking' => 'Networking',
            'Multimedia' => 'Multimedia',
            'Game Development' => 'Game Development',
        ];

        $achievements = [];
        // Use one of the new files as a template since the old ones are being deleted
        $templatePath = resource_path('views/achievement_product/outstanding-research-in-artificial-intelligence.blade.php');

        // Ensure template exists or use a default string if not, but user said "filename changes", implying content might be static or just cloned.
        // I'll assume we clone one of the existing files as a template if we create new ones.

        foreach ($courses as $code => $name) {
            $title = "Outstanding Research in $name";
            $slug = Str::slug($title);

            $achievements[] = [
                'title' => $title,
                'slug' => $slug,
                'date' => Carbon::now()->subDays(rand(1, 365))->toDateString(),
                'image' => 'images/achievement/the-best-research-paper-award.jpg',
                'description' => "A breakthrough study in the field of $name, focusing on modern applications and efficiency.",
                'full_description' => "This research explores advanced methodologies in $name. The team successfully implemented novel algorithms that improve performance by 40%. The study has been recognized by industry leaders and published in top-tier journals.",
                'course' => $code,
                'supervisor' => "Dr. Supervisor $name",
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ];
        }

        DB::table('achievements')->insert($achievements);
    }
}
