<?php

namespace App\Http\Controllers\Backend;

use App\Repositories\Contracts\PelatihanDigitalRepository;
use App\Models\PelatihanDigital;
use App\Utils\RequestSearchQuery;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PelatihanDigitalController extends Controller
{

  /**
  * @var PelatihanDigitalRepository
  *
  */

  protected $digitalRepo;

  /**
  *
  * Create a new controller instance
  * @param PelatihanDigitalRepository $digitalRepo
  *
  */
  public function __construct(PelatihanDigitalRepository $digitalRepo)
  {
    $this->digitalRepo = $digitalRepo;
  }

  public function index(Request $request)
  {

    $bulan = $request->bulan;

    if ($request->get('exportData')) {

      $query = PelatihanDigital::query()
      ->select([
        'pelatihan_digital.id',
        'pelatihan_digital.nama_pelatihan',
        'pelatihan_digital.tanggal_mulai_pendaftaran',
        'pelatihan_digital.tanggal_selesai',
        'pelatihan_digital.penanggung_jawab',
        'pelatihan_digital.pelatihan_link',
      ]);

      $query = $query->groupBy([
        'pelatihan_digital.id',
        'pelatihan_digital.nama_pelatihan',
        'pelatihan_digital.tanggal_mulai_pendaftaran',
        'pelatihan_digital.tanggal_selesai',
        'pelatihan_digital.penanggung_jawab',
        'pelatihan_digital.pelatihan_link',
      ]);

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'pelatihan_digital.id',
        'pelatihan_digital.nama_pelatihan',
        'pelatihan_digital.tanggal_mulai_pendaftaran',
        'pelatihan_digital.tanggal_selesai',
        'pelatihan_digital.penanggung_jawab',
        'pelatihan_digital.pelatihan_link',
      ]);

      $map = $query->get()->map(function ($row, $no) {
        return [
          'no' => $no+1,
          'nama_pelatihan' => "" . $row->nik . " ",
          'tanggal_mulai' => $row->tanggal_mulai_pendaftaran . " ",
          'tanggal_selesai' => $row->tanggal_selesai_pendaftaran . " ",
          'penanggung_jawab' => $row->penanggung_jawab,
          'pelatihan_link' => $row->pelatihan_link,
        ];
      });

      return $requestSearchQuery->fastExport($map, 'pelatihan_digital');

    }

    $query = PelatihanDigital::query()
    ->select([
      'id',
      'nama_pelatihan',
      'tanggal_mulai_pendaftaran',
      'tanggal_selesai_pendaftaran',
      'penanggung_jawab',
      'pelatihan_link',
      'created_at'
    ]);

    // if ($bulan != 'all') {
    //   $query = $query->whereMonth('created_at', '=', $bulan);
    // }

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'nama_pelatihan',
      'tanggal_mulai_pendaftaran',
      'tanggal_selesai_pendaftaran',
      'created_at'
    ]);

    return $requestSearchQuery->result([
      'nama_pelatihan',
      'tanggal_mulai_pendaftaran',
      'tanggal_selesai_pendaftaran',
      'created_at'
    ]);
  }

  public function store(Request $request){

    $request->merge([
      'created_by' => 'admin',
      'active' => 1,
      'kecamatan' => !empty($request->kecamatan) ? collect($request->kecamatan)->pluck('id')->implode(', '): '',
    ]);

    $input = $this->digitalRepo->make(
      $request->only(
        'nama_pelatihan',
        'penanggung_jawab',
        'ponsel_penanggung_jawab',
        'tanggal_mulai_pendaftaran',
        'tanggal_selesai_pendaftaran',
        'kecamatan',
        'pelatihan_link',
        'created_by',
        )
      );

      $result = $this->digitalRepo->save($input, $request->input(), $request->file('file_upload'), $request->file('image_banner'));

      return response()->json([
        'message' => 'input pelatihan berhasil',
        'status' => 'success'
      ], 200);

    }

    public function show(){
      return 'sample';
    }


  }
