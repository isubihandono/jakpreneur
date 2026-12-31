<?php
namespace App\Console\Commands;

use DB;
use Image;
use Storage;
use Illuminate\Console\Command;
use App\Services\QrisNetzme;
use App\Models\UsersQris;
use Carbon\Carbon;
use App\Models\User;
use App\Models\V2\ProfilUsaha;
use App\Models\ProfilPeserta;

class SyncQrisMerchant extends Command
{
	/**
	 * The name and signature of the console command.
	 *
	 * @var string
	 */
	protected $signature = 'netzme:syncQrisMerchant';

	/**
	 * The console command description.
	 *
	 * @var string
	 */
	protected $description = 'Update Qris Merchant';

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
	  	$this->info('Sync Qris Merchant Begin');
        
        $yesterday = Carbon::yesterday()->format('Y-m-d');
        $userQrisList = UsersQris::where('verified', 0)
        					->whereNull('url_qris')
        					->where(function($query) use ($yesterday) {  
							    $query->whereDate('last_check_at','<=', $yesterday)
							    ->orWhereNull('last_check_at'); 
							})
        					->limit(env('QRIS_MAX_ROW', 100))
        					->get()->toArray();

        \Log::info('Result Get User Qris Sync', [count($userQrisList)]);
        $ids = [];

        if ($userQrisList) {
        	foreach ($userQrisList as $row) {
        		try {
        			$qrisData = $this->qrisNetzmeService->getMerchantByNik($row['identification_number'], $row['registration_source']);
        			if ($qrisData->status) {
				      	foreach ($qrisData->result as $rQris) {

				      		if (empty($rQris->qrStaticUrl)) {
				      			continue;
				      		}
				      		  $aContext = array(
						        'http' => array(
						          'proxy'           => 'tcp://'.env('HTTP_PROXY'),
						          'request_fulluri' => true,
						        ),
						      );
						      $cxContext = stream_context_create($aContext);
						      $content = file_get_contents($rQris->qrStaticUrl, false, $cxContext);
						      $fileName = 'qris-peserta-' . time() . '.jpg';
						      $pathDate = date('Y').'/'.date('m').'/'.date('d');
						      Storage::disk('public')->put("qris/{$pathDate}/{$fileName}", $content);
						      
						      $phoneNumberWithZero = substr_replace($rQris->phoneNumber,'0',0,3);

						      $userQris = UsersQris::where('identification_number', $row['identification_number'])
						      						->where('owner_phone_number', $rQris->phoneNumber)
						      						->orWhere('owner_phone_number', $phoneNumberWithZero)
						      						->first();
						       if ($userQris) {
						       		$upload = $userQris->addMedia(storage_path("app/public/qris/{$pathDate}/{$fileName}"))->toMediaCollection('qris peserta');
						       		$userQris->url_qris = $upload->file_name;
						       		$userQris->verified = 1;
						      		$userQris->save();

						       } else {
						       		$post = ['phone' => $rQris->phoneNumber];
							        $url = env('NETZME_API_URI', 'https://api-toko-netzme-stg.netzme.com/api/v1/') . 'register/data';
							        $send = $this->qrisNetzmeService->getDataRegistration($url, $post);
							        $status = $send->getOriginalContent()->status;
							        $responseData = $send->getOriginalContent()->result;
							        if ($status) {
							          	$userQris = UsersQris::where('identification_number', $row['identification_number'])
						      						->where('account_number', $responseData->account_number)
						      						->first();

						      			if ($userQris) {
						      				$upload = $userQris->addMedia(storage_path("app/public/qris/{$pathDate}/{$fileName}"))->toMediaCollection('qris peserta');
							      			$userQris->url_qris = $upload->file_name;
							      			$userQris->owner_phone_number = $responseData->owner_phone_number;
							      			$userQris->verified = 1;
							      			$userQris->save();
						      			} else {
						      				$this->createUserQris($responseData, $upload->file_name);
						      			}
						      			
							        }
						       }
						  	
				      	}
				    }

        		} catch (\Throwable $th) {
        			\Log::error($th);
        			//do nothing
        		}
        		array_push($ids, $row['id']);
        	}
        }

        if ($ids) {
        	$update = ['last_check_at' => Carbon::now()->format('Y-m-d H:i:s')];
        	UsersQris::whereIn('id', $ids)->update($update);
        }

	  	$this->info('=================TASK FINISHED=================');
	}

	private function createUserQris($data, $rQrisFile = null)
	{
		$profileId = ProfilPeserta::where('nik', $data->owner_idenfitication_number)
							->get()->first();

		if (!$profileId) {
			return;
		}

		$userId = null;
		if (isset($profileId->id)) {
			$userId = User::where('profil_id', $profileId->id)
							->get()->first();
		}

		if (!$userId) {
			return;
		}

		$profileUsahaId = null;
		if (isset($userId->id)) {
			$profileUsahaId = ProfilUsaha::where('user_id', $userId->id)
							->get()->first();
		}

		if (!$profileUsahaId) {
			return;
		}
		
		  //save to db
		$userQris = new UsersQris();
		$userQris->profil_usaha_id = (isset($profileUsahaId->id)) ? $profileUsahaId->id : null;
		$userQris->user_id = (isset($userId->id)) ? $userId->id : null;
		$userQris->path_photo_user = null;
		$userQris->path_photo_product= null;
		$userQris->ms_identification_number_type_id = $data->ms_identification_number_type_id;
		$userQris->identification_number = $data->owner_idenfitication_number;
		$userQris->ms_bank_id = $data->bank->id;
		$userQris->name_bank = $data->bank->bank_name;
		$userQris->account_holder_info = $data->account_holder_info;
		$userQris->account_holder_name = $data->account_holder_name;
		$userQris->ms_business_type_id = $data->ms_business_type_id;
		$userQris->name_business_type = null;
		$userQris->ms_business_criteria_id = $data->ms_business_criteria_id;
		$userQris->name_business_criteria = null;
		$userQris->account_number = $data->account_number;
		$userQris->ms_ownership_status_id = $data->ms_ownership_status_id;
		$userQris->name_ownership_status = null;
		$userQris->email_confirmation = 0;
		$userQris->created_at = date('Y-m-d H:i:s');
		$userQris->updated_at = date('Y-m-d H:i:s');
		$userQris->last_check_at = date('Y-m-d H:i:s');
		$userQris->verified = 1;
		$userQris->registration_source = 'jakpreneur';
		$userQris->registration_json = json_encode($data);
		$userQris->photo_selfie = null;
		$userQris->url_qris = $rQrisFile;
		$userQris->registration_jakpreneur = 1;
		$userQris->owner_phone_number = $data->owner_idenfitication_number;
		$userQris->save();
	}

	
}
