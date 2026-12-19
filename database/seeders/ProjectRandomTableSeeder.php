<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectRandomTableSeeder extends Seeder
{
    public function run(): void
    {
        $nomor = range(1, 25);
        shuffle($nomor); // acak urutan angka

        $categoryIds   = Category::pluck('id')->all();
        $technologyIds = Technology::pluck('id')->all();

        foreach ($nomor as $i) {
            $title = 'Project Acak Ke-' . $i;

            $project = Project::create([
                'title'             => $title,
                'slug'              => Str::slug($title),
                'short_description' => 'Ringkasan project acak ke-' . $i,
                'description'       => 'Deskripsi untuk project acak ke-' . $i,
                'status'            => 'published',
                'category_id'       => $categoryIds[array_rand($categoryIds)],
            ]);

            $project->technologies()->attach(
                collect($technologyIds)->shuffle()->take(rand(1, 3))->all()
            );
        }
    }
}