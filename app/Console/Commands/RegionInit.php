<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class RegionInit extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'region:init {region} {--module=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Keterangan tentang region init';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $moduleName = $this->option('module');
        $region = $this->argument('region');

        if( $moduleName != 'perencanaan-data' ){
            $this->newLine();
            $this->error("Module name is not registered {$moduleName}");
            $this->newLine();
            return Command::FAILURE;
        }

        if( $region != env('ORG_REGION_CODE','') ){
            $this->newLine();
            $this->error("Region selected is not match with the region in .env file {$region}");
            $this->newLine();
            return Command::FAILURE;
        }

        $exitCode = Artisan::call('db:seed --class=PerencanaanDataSeeder',[]);

        // $exitCode = Artisan::call('db:seed --class=PerencanaanDataSeeder', function () use($region){
        //     $this->info("Inserting Perencanaan Data Region ({$region}) into Database!");
        // });

        $this->newLine();
        $this->info("Perencanaan data untuk region {$region} dan module {$moduleName} berhasil di install");
        $this->info("Done!");
        $this->newLine();

        return Command::SUCCESS;
    }
}
