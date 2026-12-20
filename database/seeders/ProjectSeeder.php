<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $file = fopen(database_path('./seeders/data/projects.csv'), 'r');
        $headers = fgetcsv($file);

        while (($row = fgetcsv($file)) !== false) {
            // If the project end date is empty, sets it to null
            $row[7] = $row[7] ? $row[7] : null;
            DB::table('projects')->insert(array_combine($headers, $row));
        }
    }
}
