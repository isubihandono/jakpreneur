<?php
namespace App\Http\Controllers\Backend\Peserta;

use DB;
use Image;
use Storage;
use CURLFile;
use GuzzleHttp\Psr7;
use App\Models\Kabupaten;
use App\Models\Kecamatan;
use App\Models\Kelurahan;
use App\Models\UsersQris;
use App\Models\V2\ProfilUsaha;
use App\Models\V2\JenisUsahaKbli;
use App\Services\QrisNetzme;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\UserQrisResource;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\UsersQrisRepository;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;
use App\Repositories\Contracts\QrisTransactionRepository;

class UsersQrisController extends BackendController
{
  /**
   * @var UsersQrisRepository
   */
  protected $repos;
  protected $url_create_merchant;
  protected $qris;

  /**
   * Create a new controller instance.
   *
   * @param UsersQris $repos
   */
  public function __construct(UsersQrisRepository $repos, QrisNetzme $services, QrisTransactionRepository $qris)
  {
    $this->qris = $qris;
    $this->repos = $repos;
    $this->services = $services;
    $this->url_create_merchant = env('NETZME_API_URI', 'https://api-toko-netzme.com/api/v1/') . "register/create/merchant";
  }

  public function getReference(Request $request)
  {
    $path = 'register/data/' . $request->action;

    $data = $this->services->post($path);
    if ($request->action === 'Bank') {
      return bank_dki_only($data);
    }

    return $data;
  }

  public function getBussinesTypeStatusMapping()
  {
      return (env('SHOW_JENIS_USAHA', true) == false) ? '0' : '1';
  }

  public function index(Request $request)
  {

    // $cache_key = 'fp-slide-kolab-' . md5(json_encode($request->all()));
    // $cache_time = config('cache.timeout', 60 * 24 * 7);
    // $data = cache()->tags([UsersQris::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
    //   $limit = $request->has('limit') ? $request->limit : null;
    //   $query = $this->repos->select(['id', 'ms_identification_number_type_id',
    //   'identification_number',
    //   'ms_bank_id',
    //   'name_bank',
    //   'account_holder_info',
    //   'account_holder_name',
    //   'ms_business_type_id',
    //   'name_business_type',
    //   'ms_business_criteria_id',
    //   'name_business_criteria',
    //   'account_number',
    //   'ms_ownership_status_id',
    //   'name_ownership_status',
    //   'email_confirmation']);
    //   // return $query->orderBy('created_at', 'asc')->get();
    //   return $query->orderBy('created_at', 'asc')->limit($limit)->get();
    // });

    // return $data;

    $search = $request->get('search');
    $page = $request->get('page');
    $status = $request->get('status');
    $perpage = $request->get('perPage', 9);
    $idProfil = $request->get('id_profil');
    $column = [
      'created_at' => 'users_qris.created_at',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'users_qris.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'DESC');
    $out = UsersQris::with('user', 'usaha')->select([
      'users_qris.id',
      'users_qris.profil_usaha_id',
      'users_qris.user_id',
      'users_qris.name_bank',
      'users_qris.account_holder_info',
      'users_qris.account_holder_name',
      'users_qris.name_business_criteria',
      'users_qris.account_number',
      'users_qris.verified',
      'users_qris.rejected',
      'users_qris.url_qris',
      'users_qris.owner_phone_number',
      'users_qris.last_check_at',
      'users_qris.created_at',
      'users_qris.updated_at'
    ])
    ->where('user_id', auth()->user()->id)
      // ->when($search, function ($query, $search) {
      //   return $query->where(function ($q) use ($search) {
      //     $q->whereRaw("UPPER(profil_peserta.nama) like '%" . strtoupper($search) . "%'")
      //       ->orWhereRaw("UPPER(profil_peserta.nik) like '%" . strtoupper($search) . "%'")
      //       ->orWhereRaw("UPPER(remarks) like '%" . strtoupper($search) . "%'");
      //   });
      // })
      // ->when($idProfil, function($query, $search){
      //   return $query->where('peserta_id', $search);
      // })
      ->orderBy($orderColumn, $orderDirection);
   
    $cache_key = UsersQris::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
    $cache_time = 1;
    $data = cache()->tags([UsersQris::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return UserQrisResource::collection($data);
  }

  public function search(Request $request)
  {
    $query = $this->repos->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'bank_name',
      'name_business_type',
    ]);

    if ($request->get('exportData')) {
      return $requestSearchQuery->export(
        [
          'bank_name',
          'name_business_type',
        ],
        [
          'Nama Bank',
          'Bisnis tipe',
        ],
        'repos'
      );
    }

    return $requestSearchQuery->result([
      'id',
      'profil_usaha_id',
      'user_id',
      'path_photo_ktp',
      'path_photo_user',
      'path_photo_product',
      'ms_identification_number_type_id',
      'name_identification_number_type',
      'ms_bank_id',
      'name_bank',
      'account_holder_info',
      'account_holder_name',
      'ms_business_type_id',
      'name_business_type',
      'ms_business_criteria_id',
      'name_business_criteria',
      'account_number',
      'ms_ownership_status_id',
      'name_ownership_status',
      'email_confirmation',
      'owner_phone_number',
      'last_check_at',
      'created_at',
      'updated_at',
    ]);
  }

  public function show($id)
  {
    $id = UsersQris::findBySlugOrFail($id);
    return $id;
  }
 
  private function getJenisUsahaId($profileUsahaId) 
  {
    $profileUsaha = ProfilUsaha::where('users_profil_usaha.id', $profileUsahaId)->first();
    $jenisUsaha = JenisUsahaKbli::where('id', $profileUsaha->id_kbli)->first();
    return $jenisUsaha;
  }

  public function store(Request $request)
  {
    // $this->authorize('Manage Content');
    $data = $request->all();

    //save base64 image to server
    //make a directory if not exist
    $pathDate = date('Y').'/'.date('m').'/'.date('d');
    if (!file_exists(public_path('images/qris/'.$pathDate))) {
      mkdir(public_path('images/qris/'.$pathDate), 0777, true);
    }

    if ($data['photo'] == null || empty($data['photo'])) {
        return response()->json([
        'status' => false,
        'message' => 'Foto Selfie + KTP tidak boleh kosong'
        ], 500);
    }

    if ($data['selectFotoProduk']['id'] == null || empty($data['selectFotoProduk']['id'])) {
        return response()->json([
        'status' => false,
        'message' => 'Foto product belum dipilih'
        ], 500);
    }

    if($data['photo'] != null) {
      $png_url = "qris-" . $data['owner_identification_number'] . ".png";
      $path = public_path() . '/images/qris/'.$pathDate.'/' . $png_url;
      Image::make(file_get_contents($data['photo']))->save($path);
      //exclude field photo
      unset($data['photo']);
      //send to qris netzme
      $data['selfie'] = $path;
    } else {
      $path = null;
      $data['selfie'] = null;
    }

    $dataPost = $data;
    //set owner alamat kabupaten
    $ownerKabupaten = Kabupaten::where('nama', $dataPost['owner_kabupaten_id'])->first();
    
    $ownerKecamatan = Kecamatan::where('kabupaten_id', $ownerKabupaten->id)->where('nama', $dataPost['owner_kecamatan_id'])->first();
    // return $ownerKecamatan;
    // die();
    $pathApiNetzme = 'register/data/Desa';
    $query = [
      'ms_kecamatan_id' => (string) $ownerKecamatan->id,
      'nama_desa' => ucwords(strtolower($dataPost['owner_desa_id']))
    ];
    $dataDesaNetzme = $this->services->getDesa($pathApiNetzme, $query);
    $dataDesaNetzme = collect($dataDesaNetzme);
    $idDataDesaNetzme = $dataDesaNetzme->first();
    // NAMA KECAMATAN ATAU KELURAHAN PESERTA TIDAK VALID
    if (empty($idDataDesaNetzme)) {
      return response()->json([
        'status' => false,
        'message' => 'Kecamatan atau Kelurahan peserta tidak sesuai'
      ], 500);
    }
    
    $ownerKelurahan = Kelurahan::where('kecamatan_id', $ownerKecamatan->id)->where('nama', $dataPost['owner_desa_id'])->first();

    //set merchan alamat kabupaten
    $merchantKabupaten = Kabupaten::where('nama', $dataPost['merchant_kabupaten_id'])->first();
    $merchantKecamatan = Kecamatan::where('kabupaten_id', $merchantKabupaten->id)->where('nama', $dataPost['merchant_kecamatan_id'])->first();
    $merchantKelurahan = Kelurahan::where('kecamatan_id', $merchantKecamatan->id)->where('nama', $dataPost['merchant_desa_id'])->first();

    $query = [
      'ms_kecamatan_id' => (string) $merchantKecamatan->id,
      'nama_desa' => ucwords(strtolower($dataPost['merchant_desa_id']))
    ];
    $merchantDesaNetzme = $this->services->getDesa($pathApiNetzme, $query);
    $merchantDesaNetzme = collect($merchantDesaNetzme);
    $idMerchantDesaNetzme = $merchantDesaNetzme->first();

    // NAMA KECAMATAN ATAU KELURAHAN USAHA TIDAK VALID
    if (empty($idMerchantDesaNetzme)) {
      return response()->json([
        'status' => false,
        'message' => 'Kecamatan atau Kelurahan usaha peserta tidak sesuai'
      ], 500);
    }
    
    if (env('SHOW_JENIS_USAHA', true) == true) {
      $dataPost['ms_business_type_id'] = $dataPost['ms_business_criteria_id']['id'];
      $dataPost['ms_business_type_name'] = $dataPost['ms_business_criteria_id']['name'];
      $dataPost['is_mapping'] = false;
    } else {
      $profileJenisUsaha = $this->getJenisUsahaId($data['profil_usaha_id']['id']);
      $dataPost['ms_business_type_id'] = $profileJenisUsaha->id;
      $dataPost['ms_business_type_name'] = $profileJenisUsaha->jenis_usaha;
      $dataPost['is_mapping'] = true;
    }

    Log::info('SHOW_JENIS_USAHA STATUS', [env('SHOW_JENIS_USAHA', true)]);

    $post = array(
      // 'ktp' => new CURLFile($dataPost['ktp']),
      'owner_provinsi_id' => $dataPost['owner_provinsi_id']['id'],
      'owner_kabupaten_id' => (string) $ownerKabupaten->id,
      'owner_kecamatan_id' => (string) $ownerKecamatan->id,
      'owner_desa_id' => (string) $idDataDesaNetzme[0]->id,
      'owner_phone_number' => $dataPost['owner_phone_number'],
      'owner_full_name' => $dataPost['owner_full_name'],
      'owner_email' => $dataPost['owner_email'],
      'owner_address' => $dataPost['owner_address'],
      'owner_idenfitication_number' => $dataPost['owner_identification_number'],
      'owner_npwp' => $dataPost['owner_npwp'],

      'merchant_provinsi_id' => $dataPost['merchant_provinsi_id']['id'],
      'merchant_kabupaten_id' => (string) $merchantKabupaten->id,
      'merchant_kecamatan_id' => (string) $merchantKecamatan->id,
      'merchant_desa_id' => (string) $idMerchantDesaNetzme[0]->id,
      'merchant_name' => $dataPost['merchant_name'] . ' JP',
      'merchant_address' => $dataPost['merchant_address'],
      'merchant_phone_number' => $dataPost['merchant_phone_number'],
      'merchant_email' => $dataPost['merchant_email'],
      'ms_identification_number_type_id' => '1',
      'ms_bank_id' => $dataPost['ms_bank_id']['id'],
      'ms_business_type_id' => $dataPost['ms_business_type_id'],
      'ms_business_criteria_id' => 2,
      'business_description' => $dataPost['business_description'],
      'ms_ownership_status_id' => '1',
      'account_holder_info' => $dataPost['account_holder_info'],
      'account_holder_name' => $dataPost['account_holder_name'],
      'account_number' => $dataPost['account_number'],
      // 'photo' => $dataPost['selfie'] ? new CURLFILE($dataPost['selfie']) : null,
      'photo' => $dataPost['selfie'] ? Psr7\Utils::tryFopen($dataPost['selfie'], 'r') : null,
      // 'product' => new CURLFILE($pathProduk),
      'email_confirmation' => '0',
      'registration_source' => "Jakpreneur",
      'approved_by_name' => 'jakpreneur.go.id',
      'is_mapping' => $dataPost['is_mapping']
    );

    Log::info('UsersQrisController->store:$post', [$post]);

    $send = $this->services->createMerchant($this->url_create_merchant, $post);
    $status = $send->getOriginalContent()->status;
    Log::info('UsersQrisController->store:$send', [$send]);

    if (!$status) {
      return response()->json([
        'status' => false,
        'message' => $send->getOriginalContent()->message
      ], 500);
    }
    try {
      DB::beginTransaction();
      //save to db
      $userQris = new UsersQris();
      $userQris->profil_usaha_id = $data['profil_usaha_id']['id'];
      $userQris->user_id = $data['user_id'];
      $userQris->path_photo_user = $path;
      $userQris->path_photo_product = $data['selectFotoProduk']['id'];
      $userQris->ms_identification_number_type_id = $data['ms_identification_number_type_id'];
      $userQris->identification_number = $data['owner_identification_number'];
      $userQris->ms_bank_id = $data['ms_bank_id']['id'];
      $userQris->name_bank = $data['ms_bank_id']['name'];
      $userQris->account_holder_info = $data['account_holder_info'];
      $userQris->account_holder_name = $data['account_holder_name'];
      $userQris->ms_business_type_id = $dataPost['ms_business_type_id'];
      $userQris->name_business_type = $dataPost['ms_business_type_name'];
      $userQris->ms_business_criteria_id = $dataPost['ms_business_type_id'];
      $userQris->name_business_criteria = $dataPost['ms_business_type_name'];
      $userQris->account_number = $data['account_number'];
      $userQris->ms_ownership_status_id = $data['ms_ownership_status_id'];
      $userQris->name_ownership_status = null;
      $userQris->email_confirmation = 0;
      $userQris->created_at = date('Y-m-d H:i:s');
      $userQris->updated_at = date('Y-m-d H:i:s');
      $userQris->verified = 0;
      $userQris->registration_source = 'Jakpreneur';
      $userQris->registration_json = json_encode($data);
      $userQris->photo_selfie = null;
      $userQris->registration_jakpreneur = 1;
      $userQris->owner_phone_number = phone_format($dataPost['owner_phone_number']);
      $userQris->save();

      DB::commit();
      return $this->redirectResponse($request, 'Pengajuan QRIS berhasil terkirim. Mohon menunggu proses verifikasi.');
    } catch (\Exception $e) {
      DB::rollback();
      Log::error($e->getMessage());
      return $this->redirectResponse($request, 'Pengajuan QRIS gagal terkirim. Mohon coba lagi.', 'error');
    }
  }

  public function update($qris, Request $request)
  {
    // $this->authorize('Manage Content');
    $qris = UsersQris::findBySlugOrFail($qris);

    $qris->fill(
      $request->only(
        'profil_usaha_id',
        'user_id',
        'path_photo_ktp',
        'path_photo_user',
        'path_photo_product',
        'ms_identification_number_type_id',
        'name_identification_number_type',
        'ms_bank_id',
        'name_bank',
        'account_holder_info',
        'account_holder_name',
        'ms_business_type_id',
        'name_business_type',
        'ms_business_criteria_id',
        'name_business_criteria',
        'account_number',
        'ms_ownership_status_id',
        'name_ownership_status',
        'email_confirmation'
      )
    );

    $this->repos->save($qris, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'QRIS berhasil diupdate.');
  }

  /**
   * @param Kolaborator    $kolaborator
   * @param Request $request
   *
   * @return mixed
   */
  public function destroy($kolaborator, Request $request)
  {
    // $this->authorize('Manage Content');
    $kolaborator = UsersQris::findBySlugOrFail($kolaborator);

    $this->repos->destroy($kolaborator);

    return $this->redirectResponse($request, 'QRIS telah dihapus!');
  }

  public function activeToggle($qris)
  {
    // $this->authorize('Manage Content');
    $qris = UsersQris::findBySlugOrFail($qris);

    $qris->update(['active' => !$qris->active]);
  }

  public function batchAction(Request $request)
  {
    $action = $request->get('action');
    $ids = $request->get('ids');

    switch ($action) {
      case 'destroy':
        // $this->authorize('Manage Content');

        $this->repos->batchDestroy($ids);

        return $this->redirectResponse($request, 'QRIS terpilih telah dihapus!');
        break;
      case 'activate':
        // $this->authorize('Manage Content');

        $this->repos->batchActivate($ids);

        return $this->redirectResponse($request, 'QRIS terpilih telah diaktifkan.');
        break;
      case 'deactivate':
        // $this->authorize('Manage Content');

        $this->repos->batchDeactivate($ids);

        return $this->redirectResponse($request, 'QRIS terpilih telah dinonaktifkan.');
        break;
    }

    return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
  }

  public function checkStatus(Request $request)
  {
    $nik = $request->nik;
    // $nik = "286434946455964";
    $pathUrl = env('NETZME_API_ENV', 'staging') == 'staging' ? "merchant/nik/jakpreneur/{$nik}" : "merchant/nik/Jakpreneur/{$nik}";
    $check = $this->services->checkStatus($pathUrl);
    if(!$check->status) {
      return response()->json([
        'status' => false,
        'message' => "Data tidak ditemukan",
        'error' => $check->status
      ]);
    }
    $dataApi = collect($check->result);
 
    //$result = $dataApi->first();
    if ($dataApi) {
      foreach ($dataApi->all() as $result) {
        if ($result->phoneNumber === phone_format($request->phone)) {
            if(isset($result->qrStaticUrl)){
              $aContext = array(
                'http' => array(
                  'proxy'           => 'tcp://'.env('HTTP_PROXY'),
                  'request_fulluri' => true,
                ),
              );
              $cxContext = stream_context_create($aContext);
              $content = file_get_contents($result->qrStaticUrl, false, $cxContext);

              $fileName = "qris-peserta-" . time() . '.jpg';
              $userQris = UsersQris::where('id', $request->id)->first();

              $currentQris = $userQris->getMedia('qris peserta')->first();
              // Delete current Qris
              if ($currentQris) {
                  $currentQris->delete();
              }

              $pathDate = date('Y').'/'.date('m').'/'.date('d');
              Storage::disk('public')->put("qris/{$pathDate}/{$fileName}", $content);
              $upload = $userQris->addMedia(storage_path("app/public/qris/{$pathDate}/{$fileName}"))->toMediaCollection('qris peserta');
              $userQris->url_qris = $upload->file_name;
              $userQris->verified = 1;
              $userQris->save();

              return response()->json([
                'status' => true,
                'message' => "Data Berhasil disinkronisasi. QRIS berhasil ditambahkan",
                'data' => $result
              ]);
            }
            return response()->json([
              'status' => true,
              'message' => "Data Berhasil disinkronisasi. QRIS belum ditambahkan",
              'data' => $result
            ]);
        }
      }

      return response()->json([
              'status' => true,
              'message' => "Data Berhasil disinkronisasi. QRIS belum ditambahkan",
              'data' => []
            ]);

    }
  }

  public function getExisting(Request $request) {
    $nik = $request->get('nik');
    if(!$nik) {
      return response()->json([
        'status' => false,
        'message' => "NIK tidak boleh kosong",
      ], 500);
    }
    try {
      $pathUrl = env('NETZME_API_ENV', 'staging') == 'staging' ? "merchant/nik/Jakpreneur/{$nik}" : "merchant/nik/Jakpreneur/{$nik}";
      $check = $this->services->checkStatus($pathUrl);
      if(!$check->status) {
        return response()->json([
          'status' => false,
          'message' => "Data tidak ditemukan",
          'error' => $check->status
        ]);
      }
      $dataApi = collect($check->result);
      return response()->json([
        'status' => true,
        'message' => "Data Berhasil ditemukan.",
        'data' => $dataApi
      ]);
    } catch (\Throwable $th) {
      return response()->json([
        'status' => false,
        'message' => $th->getMessage(),
      ], 500);
    }
  }

  public function sinkronisasiExisting(Request $request) {
    $splitSelectedQris = explode('|', $request->selectedQris);
    $phoneNumber = @$splitSelectedQris[0];
    $profilUsaha = $request->profil_usaha_id['id'];
    $userId = $request->user_id;
    $urlQris = @$splitSelectedQris[1];

    if ($urlQris === 'null' || empty($urlQris)) {
      return $this->redirectResponse($request, 'Sinkronisasi QRIS dapat dilakukan ketika QRIS sudah tersedia', 'error', 'QRIS belum tersedia');
    }

    try {

        $currentQris = UsersQris::where('profil_usaha_id', $profilUsaha)
                                ->where('user_id', $userId)
                                ->where('owner_phone_number', $phoneNumber)
                                ->count();
        if ($currentQris > 0) {
            return $this->redirectResponse($request, 'Sinkronisasi QRIS sudah dilakukan sebelumnya', 'error', 'QRIS sudah dilakukan');
        }

        DB::beginTransaction();
        $post = [
          'phone' => $phoneNumber
        ];
        $url = env('NETZME_API_URI', 'https://api-toko-netzme-stg.netzme.com/api/v1/') . "register/data";
        $send = $this->services->getDataRegistration($url, $post);
        $status = $send->getOriginalContent()->status;
        $responseData = $send->getOriginalContent()->result;
        if (!$status) {
          return response()->json([
            'status' => false,
            'message' => $send->getOriginalContent()->message
          ], 500);
        }
        $aContext = array(
          'http' => array(
            'proxy'           => 'tcp://'.env('HTTP_PROXY'),
            'request_fulluri' => true,
          ),
        );
        $cxContext = stream_context_create($aContext);
        if(env('HTTP_PROXY') == '') {
          $content = file_get_contents($urlQris);
        } else {
          $content = file_get_contents($urlQris, false, $cxContext);
        }

        $fileName = "qris-peserta-" . time() . '.jpg';
        $pathDate = date('Y').'/'.date('m').'/'.date('d');
        Storage::disk('public')->put("qris/{$pathDate}/{$fileName}", $content);
        $nomor_rekening = preg_replace('/[^0-9\-]/', '', $responseData->account_number);
        //save to db
        $userQris = new UsersQris();
        $userQris->profil_usaha_id = $profilUsaha;
        $userQris->user_id = $userId;
        $userQris->path_photo_user = null;
        $userQris->path_photo_product = null;
        $userQris->ms_identification_number_type_id = $responseData->ms_identification_number_type_id;
        $userQris->identification_number = $responseData->owner_idenfitication_number;
        $userQris->ms_bank_id = $responseData->ms_bank_id;
        $userQris->name_bank = $responseData->bank->bank_name;
        $userQris->account_holder_info = $responseData->account_holder_info;
        $userQris->account_holder_name = $responseData->account_holder_name;
        $userQris->ms_business_type_id = $responseData->ms_business_type_id;
        $userQris->name_business_type = $responseData->business_type->name;
        $userQris->ms_business_criteria_id = $responseData->ms_business_criteria_id;
        $userQris->name_business_criteria = $responseData->business_criteria->name;
        $userQris->account_number = $nomor_rekening;
        $userQris->ms_ownership_status_id = $responseData->ms_ownership_status_id;
        $userQris->name_ownership_status = null;
        $userQris->email_confirmation = 0;
        $userQris->created_at = $responseData->created_at;
        $userQris->updated_at = null;
        $userQris->verified = 1;
        $userQris->registration_source = 'jakpreneur';
        $userQris->registration_json = json_encode($responseData);
        $userQris->photo_selfie = null;
        $userQris->verified_at = $responseData->approved_date;
        $userQris->owner_phone_number = $responseData->owner_phone_number;
        $upload = $userQris->addMedia(storage_path("app/public/qris/{$pathDate}/{$fileName}"))->toMediaCollection('qris peserta');
        $userQris->url_qris = $upload->file_name;
        $userQris->save();
        DB::commit();
        return $this->redirectResponse($request, 'Sinkronisasi QRIS berhasil dilakukan.');
    } catch (\Throwable $th) {
        DB::rollBack();
        return $this->redirectResponse($request, 'Sinkronisasi QRIS gagal terkirim. Mohon coba lagi.', 'error', $th->getMessage());
    }
  }

  public function cekPonselQris(Request $request){
    $ponsel = phone_format($request->ponsel);
    $cek = UsersQris::where('owner_phone_number', $ponsel)->where('identification_number',$request->nik)->first();
    if($cek){
      return response()->json([
        "pendaftaran" => false
      ]);
    }else{
      return response()->json([
        "pendaftaran" => true
      ]);
    }
  }


  public function storeqris(Request $request)
  {
    //$dataPost = $request;
    // $table = new Userqris
    //return $request;
    // $pathDate = date('Y').'/'.date('m').'/'.date('d');
    // if($request['photo'] != null) {
    //   $png_url = "qris-" . $request['owner_identification_number'] . ".png";
    //   $path = public_path() . '/images/qris/'.$pathDate.'/' . $png_url;
    //   //Image::make(file_get_contents($request['photo']))->save($path);
    //   //exclude field photo
    //   unset($request['photo']);
    //   //send to qris netzme
    //   $request['selfie'] = $path;
    // } else {
    //   $path = null;
    //   $request['selfie'] = null;
    // }

    // $dataPost = $request;
    // //return $dataPost;
    //$post = new UsersQris();
    // $post = array(
    //   'id' => $dataPost[''],
    //   'user_id' => $dataPost[''],
    //   'MS_IDENTIFICATION_NUMBER_TYPE_ID' => $dataPost['MS_IDENTIFICATION_NUMBER_TYPE_ID'],
    //   'MS_BANK_ID' => $dataPost['MS_BANK_ID'],
    //   'MS_BUSINESS_TYPE_ID' => $dataPost['MS_BUSINESS_TYPE_ID'],
    //   'MS_BUSINESS_CRITERIA_ID' => $dataPost['MS_BUSINESS_CRITERIA_ID'],
    //   'MS_OWNERSHIP_STATUS_ID' => $dataPost['MS_OWNERSHIP_STATUS_ID'],
    //   'EMAIL_CONFIRMATION' => $dataPost['EMAIL_CONFIRMATION'],
    //   'VERIFIED' => $dataPost['VERIFIED'],
    //   'REJECTED' => $dataPost['REJECTED'],
    //   'nama_bank' => $dataPost['name_bank'],
    //   'nomor_rekening' => $dataPost['identification_number'],
    //   'nama_pemilik' => $dataPost['account_holder_name'],
    //   'cabang_rek' => $dataPost['account_holder_info'],
    //   'photo' => $dataPost['selfie'] ? Psr7\Utils::tryFopen($dataPost['selfie'], 'r') : null
    // );
    //
    //  $post->save();


  }

  
}
