<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\AIPredictionService;
use Carbon\Carbon;

class UpdateAIPredictions extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'ai:update-predictions {--days=7 : Number of days to generate predictions for}';

    /**
     * The console command description.
     */
    protected $description = 'Update AI predictions for sales forecasting';

    protected $aiPredictionService;

    public function __construct(AIPredictionService $aiPredictionService)
    {
        parent::__construct();
        $this->aiPredictionService = $aiPredictionService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = $this->option('days');
        
        $this->info("Updating AI predictions for the next {$days} days...");
        
        $bar = $this->output->createProgressBar($days);
        $bar->start();
        
        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::today()->addDays($i);
            
            try {
                $predictions = $this->aiPredictionService->getTodaysPredictions();
                $bar->advance();
            } catch (\Exception $e) {
                $this->error("\nFailed to generate predictions for {$date->toDateString()}: " . $e->getMessage());
            }
        }
        
        $bar->finish();
        $this->newLine();
        $this->info('AI predictions updated successfully!');
        
        return Command::SUCCESS;
    }
}
