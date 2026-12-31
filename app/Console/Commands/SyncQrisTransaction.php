<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\QrisNetzme;
use App\Models\QrisTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SyncQrisTransaction extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'netzme:syncQrisTransaction';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Update Qris Transaction';

	/**
	 * Create a new command instance.
	 *
	 * @return void
	 */
	protected $qrisNetzmeService;

	public function __construct(QrisNetzme $qrisNetzmeService)
	{
		parent::__construct();
		$this->qrisNetzmeService = $qrisNetzmeService;
	}

	/**
	 * Execute the console command.
	 *
	 * @return mixed
	 */
	public function handle()
	{
	  	$this->info('=================TASK STARTED=================');
	  	
	  	if (env('TRX_JOB_SYNC', true) === false) {
	  		$this->info('Job sync Transaction currently disabled');
	  		return;
	  	}

	  	$this->info('Sync Transaction');  
        
	  	$dateSelected = \Carbon\Carbon::now()->format('Y-m-d');
        $response = $this->qrisNetzmeService->getQrisTransaction($dateSelected);
        Log::info('Job Sync Transaction Response date '.$dateSelected , [$response]);
        
        $this->info('=================TASK FINISHED=================');
	}
}
