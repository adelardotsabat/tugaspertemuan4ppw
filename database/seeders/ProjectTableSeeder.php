<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProjectTableSeeder extends Seeder
{
    public function run(): void
    {
        // kosongkan tabel supaya data tidak menumpuk (FK dimatikan sementara)
        Schema::disableForeignKeyConstraints();
        Project::truncate();
        Schema::enableForeignKeyConstraints();

        foreach (['Web', 'Mobile', 'Desktop', 'Data'] as $name) {
            Category::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        foreach (['Laravel', 'PHP', 'Kotlin', 'MySQL', 'Tailwind CSS', 'Figma'] as $name) {
            Technology::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name]);
        }

        $categoryIds   = Category::pluck('id')->all();
        $technologyIds = Technology::pluck('id')->all();

        for ($i = 1; $i <= 20; $i++) {
            $title = 'Project Judul Ke-' . $i;

            $project = Project::create([
                'title'             => $title,
                'slug'              => Str::slug($title),
                'short_description' => 'Ringkasan project judul ke-' . $i,
                'description'       => 'Deskripsi untuk project judul ke-' . $i,
                'status'            => 'published',
                'is_featured'       => $i <= 6,
                'category_id'       => $categoryIds[array_rand($categoryIds)],
            ]);

            $project->technologies()->attach(
                collect($technologyIds)->shuffle()->take(rand(1, 3))->all()
            );
        }
    }
}