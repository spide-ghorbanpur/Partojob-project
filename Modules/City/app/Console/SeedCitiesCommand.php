<?php

namespace Modules\City\Console;

use Illuminate\Console\Command;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;

class SeedCitiesCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'iran-cities:seed';

    /**
     * The console command description.
     */
    protected $description = 'Seed Iranian cities data.';

    /**
     * Create a new command instance.
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('module:seed', ['module' => 'City']);
        $this->info('Iranian cities seeded successfully!');
    }

    /**
     * Get the console command arguments.
     */
    protected function getArguments(): array
    {
        return [
            ['example', InputArgument::REQUIRED, 'An example argument.'],
        ];
    }

    /**
     * Get the console command options.
     */
    protected function getOptions(): array
    {
        return [
            ['example', null, InputOption::VALUE_OPTIONAL, 'An example option.', null],
        ];
    }
}
