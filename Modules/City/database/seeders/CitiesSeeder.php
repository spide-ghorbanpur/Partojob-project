<?php

namespace Modules\City\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\City\Models\City;

class CitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting cities seeder...');

        try {
            $path = module_path('City', 'resources/data/iran_cities.json');
            $this->command->info("JSON path: $path");

            if (!file_exists($path)) {
                $this->command->error('JSON file not found!');
                return;
            }

            $data = json_decode(file_get_contents($path), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $this->command->error('JSON Error: ' . json_last_error_msg());
                return;
            }

            $this->command->info('Found ' . count($data) . ' provinces');

            foreach ($data as $province) {
                $this->command->info("Processing province: " . $province['province']);

                foreach ($province['cities'] as $city) {
                    $this->command->line("Inserting city: $city");

                    $record = City::updateOrCreate(
                        ['name' => $city],
                        [
                            'province' => $province['province'],
                        ]
                    );

                    if ($record->wasRecentlyCreated) {
                        $this->command->info("Created: $city");
                    } else {
                        $this->command->comment("Skipped: $city");
                    }
                }
            }

            $this->command->info('Seeding completed!');

        } catch (\Exception $e) {
            $this->command->error('Error: ' . $e->getMessage());
        }
    }
}
