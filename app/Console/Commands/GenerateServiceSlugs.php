<?php

namespace App\Console\Commands;

use App\Models\Service;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateServiceSlugs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'services:generate-slugs';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate slugs for existing services';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $services = Service::whereNull('slug')->orWhere('slug', '')->get();
        $count = 0;
        
        foreach ($services as $service) {
            $slug = Str::slug($service->name);
            $originalSlug = $slug;
            $counter = 1;
            
            // Check if slug already exists
            while (Service::where('slug', $slug)->where('id', '!=', $service->id)->exists()) {
                $slug = $originalSlug . '-' . $counter++;
            }
            
            $service->slug = $slug;
            $service->save();
            $count++;
        }
        
        $this->info("Generated slugs for {$count} services.");
        
        return 0;
    }
}