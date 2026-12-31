<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Backend\BackendController;
use App\Models\PenerimaBantuan;
//use App\Models\User;
use App\Repositories\Contracts\PenerimaBantuanRepository;
use App\Utils\RequestSearchQuery;
use App\Http\Resources\PenerimaBantuanResource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class PenerimaBantuanController extends BackendController
{
  protected $penerima_bantuan;

  public function __construct(PenerimaBantuanRepository $penerima_bantuan)
  {
    $this->penerima_bantuan = $penerima_bantuan;
  }

  public function index(Request $request)
  {
    $limit = $request->has('perPage') ? $request->perPage : 4;
    $query = $this->repos->select([
      'id',
      'nama',
      'keterangan',
      'penyelenggara',
      'tanggal_mulai',
      'tanggal_selesai',
      'lokasi',
      // 'active'
      ])->actives();

    return PenerimaBantuanResource::collection($query->paginate($limit));
  }

  public function search(Request $request)
  {
    // $limit = $request->has('limit') ? $request->limit : 12;
    if ($request->get('exportData')) {
      $query = $this->penerima_bantuan->query()
        ->select([
        'penerima_bantuan.id',
        'penerima_bantuan.nik',
        'penerima_bantuan.alamat',
        'penerima_bantuan.nama',
        'penerima_bantuan.kecamatan',
        'penerima_bantuan.ponsel',
        'penerima_bantuan.nama_pelatihan',
        'penerima_bantuan.tgl_pelatihan',
        'penerima_bantuan.tanggal_mulai',
        'penerima_bantuan.tanggal_selesai',
        'penerima_bantuan.alat_yang_diterima',
        // 'penerima_bantuan.tanggal_reaktivasi',
        'users_reaktivasi.created_at',
        'penerima_bantuan.no_bast',
        'penerima_bantuan.tgl_bast',
        'penerima_bantuan.kota_kabupaten_administrasi',
        'wuib_bantuan_usaha.nominal',
        
        ])
         ->leftJoin('users_reaktivasi', 'penerima_bantuan.nik', 'users_reaktivasi.nik')
         ->leftJoin('wuib_bantuan_usaha', 'penerima_bantuan.nik', 'wuib_bantuan_usaha.nik');
        //  return getQueries($query);
        //  die();
 
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'penerima_bantuan.id',
        'penerima_bantuan.nik',
        'penerima_bantuan.alamat',
        'penerima_bantuan.nama',
        'penerima_bantuan.kecamatan',
        'penerima_bantuan.ponsel',
        'penerima_bantuan.nama_pelatihan',
        'penerima_bantuan.tgl_pelatihan',
        'penerima_bantuan.tanggal_mulai',
        'penerima_bantuan.tanggal_selesai',
        'penerima_bantuan.alat_yang_diterima',
        // 'penerima_bantuan.tanggal_reaktivasi',
        'users_reaktivasi.created_at',
        'penerima_bantuan.no_bast',
        'penerima_bantuan.tgl_bast',
        'penerima_bantuan.kota_kabupaten_administrasi'
        
      ]);
      // ->leftJoin('users_reaktivasi', 'penerima_bantuan.nik', 'users_reaktivasi.nik')
      

      $mapping = function ($row) {
        return [
          'nik' => " " . $row->nik . " ",
          'nama' => "" . $row->nama . " ",  //add space to make it format as string so not rounded 15 digit limit on excel
          'alamat' => "" . $row->alamat . " ",
          'kecamatan' => $row->kecamatan,
          'ponsel' => $row->ponsel . " ",
          'nama_pelatihan' => $row->nama_pelatihan . " ",
          'tgl_pelatihan' => $row->tgl_pelatihan . " ",
          'tanggal_mulai' => $row->tanggal_mulai,
          'tanggal_selesai' => $row->tanggal_selesai,
          'alat_yang_diterima' => $row->alat_yang_diterima,
          'tanggal_reaktivasi' => $row->created_at,
          'no_bast' => $row->no_bast,
          'tgl_bast' => $row->tgl_bast,
          'kota_kabupaten_administrasi' => $row->kota_kabupaten_administrasi,
          'nominal' => $row->nominal,
          // 'profil_aktif' => $row->profil_aktif ? 'ya' : 'tidak',
        ];
      };
      $formats =         [
        'A' => NumberFormat::FORMAT_TEXT,
        'B' => NumberFormat::FORMAT_TEXT,
        'C' => NumberFormat::FORMAT_TEXT,
        'D' => NumberFormat::FORMAT_TEXT,
        'E' => NumberFormat::FORMAT_TEXT,
        'F' => NumberFormat::FORMAT_TEXT,
        'G' => NumberFormat::FORMAT_DATE_DATETIME,
        'H' => NumberFormat::FORMAT_DATE_DATETIME,
        'I' => NumberFormat::FORMAT_TEXT,
        'j' => NumberFormat::FORMAT_TEXT,
        'k' => NumberFormat::FORMAT_TEXT,
        'L' => NumberFormat::FORMAT_TEXT,
        'M' => NumberFormat::FORMAT_TEXT,
        'N' => NumberFormat::FORMAT_TEXT,
        'O' => NumberFormat::FORMAT_TEXT,
      ];

      // export($columns, $headings, $fileName, $formats=[],$mapping=false)
      return $requestSearchQuery->export(
        [
          // 'penerima_bantuan.id',
          'penerima_bantuan.nik',
          'penerima_bantuan.nama',
          'penerima_bantuan.alamat',
          'penerima_bantuan.kecamatan',
          'penerima_bantuan.ponsel',
          'penerima_bantuan.nama_pelatihan',
          'penerima_bantuan.tgl_pelatihan',
          'penerima_bantuan.tanggal_mulai',
          'penerima_bantuan.tanggal_selesai',
          'penerima_bantuan.alat_yang_diterima',
          // 'penerima_bantuan.tanggal_reaktivasi',
          'users_reaktivasi.created_at',
          'penerima_bantuan.no_bast',
          'penerima_bantuan.tgl_bast',
          'penerima_bantuan.kota_kabupaten_administrasi',
          'wuib_bantuan_usaha.nominal',
          
           
         ],
        [
          'NIK',
          'NAMA LENGKAP',
          'ALAMAT',
          'KECAMATAN',
          'PONSEL',
          'NAMA PELATIHAN',
          'TANGGAL PELATIHAN',
          'TANGGAL MULAI',
          'TANGGAL SELESAI',
          'ALAT YANG DITERIMA',
          'TANGGAL REAKTIVASI',
          'NO. BAST',
          'TANGGAL BAST',
          'KOTA KABUPATEN ADMINISTRASI',
          'NOMINAL',
          
          // 'Reaktivasi',
        ],
        
        'penerima_bantuan',
        $formats,
        $mapping
      );
      

    }

    $query = $this->penerima_bantuan->query()
      ->select([
        'penerima_bantuan.id',
        'penerima_bantuan.nik',
        'penerima_bantuan.alamat',
        'penerima_bantuan.nama',
        'penerima_bantuan.kecamatan',
        'penerima_bantuan.ponsel',
        'penerima_bantuan.nama_pelatihan',
        'penerima_bantuan.tgl_pelatihan',
        'penerima_bantuan.tanggal_mulai',
        'penerima_bantuan.tanggal_selesai',
        'penerima_bantuan.alat_yang_diterima',
        // 'penerima_bantuan.tanggal_reaktivasi',
        'users_reaktivasi.created_at',
        'penerima_bantuan.no_bast',
        'penerima_bantuan.tgl_bast',
        'penerima_bantuan.kota_kabupaten_administrasi',
        'wuib_bantuan_usaha.nominal',
       ])
      ->leftJoin('users_reaktivasi', 'penerima_bantuan.nik', 'users_reaktivasi.nik')
      ->leftJoin('wuib_bantuan_usaha', 'penerima_bantuan.nik', 'wuib_bantuan_usaha.nik');
     
      
      $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'penerima_bantuan.nik',
      'nama',
      'alamat',
      'kecamatan',
      'ponsel',
      'nama_pelatihan',
      'tgl_pelatihan',
      'tanggal_mulai',
      'tanggal_selesai',
      'tanggal_reaktivasi',
      'alat_yang_diterima',
      'no_bast',
      'tgl_bast',
      'kota_kabupaten_administrasi',
      'penerima_bantuan.created_at',
    ]);

    return $requestSearchQuery->result([
      'id',
      'penerima_bantuan.nik',
      'alamat',
      'nama',
      'kecamatan',
      'ponsel',
      'nama_pelatihan',
      'tgl_pelatihan',
      'tanggal_mulai',
      'tanggal_selesai',
      'alat_yang_diterima',
      'tanggal_reaktivasi',
      'no_bast',
      'tgl_bast',
      'kota_kabupaten_administrasi',
      'penerima_bantuan.created_at',
      // 'reaktivasi'
    ]);
  }

  public function exist(Request $request)
  {
    $ada = User::query()->where('username', $request->nrk)->first();
    return $ada ? ['status' => true] : ['status' => false];
  }

  public function store(Request $request)
  {
    $save = $this->penerima_bantuan->store($request->input());
    if ($save) {
      return $this->redirectResponse($request, 'baru berhasil ditambahkan!');
    }

    return $this->redirectResponse($request, 'baru TIDAK BISA ditambahkan!', 'error');
  }

  public function show(PenerimaBantuan $penerima_bantuan)
  {
    return $penerima_bantuan;
  }

  public function destroy(PenerimaBantuan $penerima_bantuan, Request $request)
  {
    $this->penerima_bantuan->destroy($penerima_bantuan);

    return $this->redirectResponse($request, 'DKI telah dihapus!');
  }

}
