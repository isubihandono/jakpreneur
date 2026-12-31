<?php

namespace App\Http\Controllers\KbliJenisUsahas;

use App\Models\V2KbliJenisUsaha;
use Illuminate\Http\Request;
use App\Http\Resources\JenisUsahaSKPDPengampuResource;
use App\Http\Controllers\Controller;
use App\Models\V2\JenisUsahaKbli;
use App\Models\V2\JenisUsahaSKPDPengampu;
use App\Repositories\Contracts\KbliJenisUsahaRepository;
use Auth;
use JenisUsahaSkpdPengampu as GlobalJenisUsahaSkpdPengampu;

class KbliJenisUsahaController extends Controller
{
  protected $kbliJenisUsaha;
  public function __construct(KbliJenisUsahaRepository $kbliJenisUsaha)
  {
    $this->kbliJenisUsaha = $kbliJenisUsaha;
  }

  public function searchAll(Request $request)
  {
    $query = $request->get('search');
    $cari = $this->kbliJenisUsaha
      ->select(['id', 'kode_kategori', 'kategori', 'jenis_usaha', 'rincian', 'kode_kbli', 'tingkat_resiko', 'perizinan_usaha', 'keterangan', 'persyaratan', 'masa_berlaku', 'kewenangan', 'kewajiban', 'order', 'created_at', 'updated_at'])
      ->with('hasSkpd')
      ->whereRaw("(LOWER(kode_kbli) LIKE '%" . strtolower($query) . "%' OR LOWER(keterangan) LIKE '%" . strtolower($query) . "%')");

    return response()->json($cari->paginate());
  }

  public function index(Request $request)
  {
    $cache_key = 'fp-jenus-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([JenisUsahaKbli::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      return $this->kbliJenisUsaha->select(['id', 'kode_kategori', 'kategori', 'jenis_usaha', 'rincian', 'kode_kbli', 'tingkat_resiko', 'perizinan_usaha', 'keterangan', 'persyaratan', 'masa_berlaku', 'kewenangan', 'kewajiban', 'order', 'created_at', 'updated_at'])
        ->orderBy('created_at')
        ->get();
    });

    return $data;
  }

  public function indexFrontend(Request $request) //frontend
  {
    try {
      $perPage = $request->perPage;
      $jenisUsaha = JenisUsahaSKPDPengampu::with('jenisUsaha', 'skpd')->latest()->paginate(5);
      return $jenisUsaha;
    } catch (\Throwable $th) {
      return response()->json([
        'status' => false,
        'message' => 'Data not Found. ' . $th,
        'data' => null
      ], 500);
    }
  }

  public function getJenisUsahaKbli(Request $request)
  {
    $data = JenisUsahaKbli::get();
    return response()->json([
      'status' => true,
      'data' => $data
    ]);
  }

  public function store(Request $request)
  {
    try {
      //validation
      $this->validate($request, [
        'kode_kbli' => 'required',
        'jenis_usaha' => 'required',
        'skpd' => 'required',
      ]);
      if (empty($request->skpd)) {
        return response()->json([
          'status' => 'error',
          'message' => 'Data SKPD tidak boleh kosong',
          'data' => null
        ], 500);
      }
      \DB::beginTransaction();
      //check update
      if(isset($request->kbli_jenis_usaha) && !empty($request->kbli_jenis_usaha)){

        $kbliJenisUsaha = JenisUsahaKbli::where('id',$request->kbli_jenis_usaha)->first();
        $kbliJenisUsaha->update([
          'kode_kategori' => $request->kode_kategori,
          'kategori' => $request->kategori,
          'kode_kbli' => $request->kode_kbli,
          'jenis_usaha' => $request->jenis_usaha,
          'rincian' => $request->rincian,
          'tingkat_resiko' => $request->tingkat_resiko,
          'perizinan_usaha' => $request->perizinan_usaha,
          'keterangan' => $request->keterangan,
          'persyaratan' => $request->persyaratan,
          'masa_berlaku' => $request->masa_berlaku,
          'kewenangan' => $request->kewenangan,
          'kewajiban' => $request->kewajiban,
          'order' => $request->order,
          'updated_by' => Auth::user()->id,
          'updated_at' => now()
        ]);
        //delete skpd
        JenisUsahaSKPDPengampu::where('jenis_usaha_kbli_id', $request->kbli_jenis_usaha)->delete();
        //insert skpd
        foreach ($request->skpd as $skpd) {
          $jenisUsahaSkpdPengampu = new JenisUsahaSKPDPengampu();
          $jenisUsahaSkpdPengampu->jenis_usaha_kbli_id = $request->kbli_jenis_usaha;
          $jenisUsahaSkpdPengampu->skpd_id = $skpd;
          $jenisUsahaSkpdPengampu->created_at = now('Asia/Jakarta');
          $jenisUsahaSkpdPengampu->updated_at = null;
          $jenisUsahaSkpdPengampu->save();
        }

      }else{

        $jenisUsahaSave = JenisUsahaKbli::create([
          'kode_kategori' => $request->kode_kategori,
          'kategori' => $request->kategori,
          'kode_kbli' => $request->kode_kbli,
          'jenis_usaha' => $request->jenis_usaha,
        'rincian' => $request->rincian,
        'tingkat_resiko' => $request->tingkat_resiko,
        'perizinan_usaha' => $request->perizinan_usaha,
        'keterangan' => $request->keterangan,
        'persyaratan' => $request->persyaratan,
        'masa_berlaku' => $request->masa_berlaku,
        'kewenangan' => $request->kewenangan,
        'kewajiban' => $request->kewajiban,
        'order' => $request->order
        ]);
        //id jenis usaha
        $jenisUsahaId = $jenisUsahaSave->id;
        //loop skpd
        foreach ($request->skpd as $skpd) {
          $jenisUsahaSkpdPengampu = new JenisUsahaSKPDPengampu();
          $jenisUsahaSkpdPengampu->jenis_usaha_kbli_id = $jenisUsahaId;
          $jenisUsahaSkpdPengampu->skpd_id = $skpd;
          $jenisUsahaSkpdPengampu->created_at = now('Asia/Jakarta');
          $jenisUsahaSkpdPengampu->updated_at = null;
          $jenisUsahaSkpdPengampu->save();
        }
    } //end condition

      \DB::commit();

      return response(['message' => 'Informasi Berhasil Diperbaharui', 'status' => 'success', 'data' => $request->all()], 200);
    } catch (\Exception $e) {
      \DB::rollback();
      return response()->json([
        'status' => 'error',
        'message' => 'Data not Found. ' . $e,
        'data' => null
      ], 500);
    }
  }

  public function edit(Request $request)
  {
    $row = $this->kbliJenisUsaha
    ->select(['id', 'kode_kategori', 'kategori', 'jenis_usaha', 'rincian', 'kode_kbli', 'tingkat_resiko', 'perizinan_usaha', 'keterangan', 'persyaratan', 'masa_berlaku', 'kewenangan', 'kewajiban', 'order'])
    ->with('hasSkpd')
    ->where('id', $request->id)->first();
    //mapping skpd
    $skpd = [];
    foreach ($row->hasSkpd as $key => $value) {
      $skpd[] = $value->skpd_id;
    }
    $row->skpd = $skpd;
    return response()->json($row);
  }

  public function destroy(Request $request)
  {
    $this->authorize('Manage Referensi');
    try {
      JenisUsahaSKPDPengampu::where('jenis_usaha_kbli_id', $request->jenis_usaha_kbli)->delete();
      JenisUsahaKbli::where('id',$request->jenis_usaha_kbli)->delete();

      return response()->json([
        'status' => 'success',
        'message' => 'Data berhasil dihapus',
        'data' => null
      ], 200);

    } catch (\Exception $e) {
      return response()->json([
        'status' => 'error',
        'message' => 'Data not Found. ' . $e,
        'data' => null
      ], 500);
    }
  }
}
