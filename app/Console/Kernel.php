<?php

namespace App\Console;

use App\Console\Commands\AutoPerizinan;
use App\Console\Commands\RemovePeserta;
use Illuminate\Console\Scheduling\Schedule;
use App\Console\Commands\AutoPublishPostTrigger;
use App\Console\Commands\UpdateStatusPemodalanBankDki;
use App\Console\Commands\SyncQrisTransaction;
use App\Console\Commands\SyncQrisMerchant;
use App\Console\Commands\CekNibPeserta;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        // AutoPublishPostTrigger::class,
        AutoPerizinan::class,
        UpdateStatusPemodalanBankDki::class,
        RemovePeserta::class,
        SyncQrisTransaction::class,
        SyncQrisMerchant::class,
        CekNibPeserta::class,
    ];

    /**
     * Define the application's command schedule.
     *
     * @param \Illuminate\Console\Scheduling\Schedule $schedule
     */
    protected function schedule(Schedule $schedule)
    {

        $schedule->command('nibpeserta:run')->everyFifteenMinutes()->timezone('Asia/Jakarta')->withoutOverlapping(10)->runInBackground();
       
        $schedule->command('netzme:syncQrisMerchant')
          ->everyFifteenMinutes()
          ->timezone('Asia/Jakarta')
          ->between('20:00', '23:59')
          ->withoutOverlapping(10)
          ->runInBackground();

        // $schedule->command('posts:publish');
        // $schedule->command('perizinan:start')
        // ->cron('* * * * * *');

       

        $schedule->command('netzme:syncQrisTransaction')->dailyAt('23:59')->timezone('Asia/Jakarta')->withoutOverlapping(10)->runInBackground();
        $schedule->command('netzme:syncQrisTransaction')->dailyAt('11:59')->timezone('Asia/Jakarta')->withoutOverlapping(10)->runInBackground();
        $schedule->command('pemodalan:updatestatus')->dailyAt('02:00')->timezone('Asia/Jakarta')->withoutOverlapping(10)->runInBackground();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
