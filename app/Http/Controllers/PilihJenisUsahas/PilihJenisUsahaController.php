<?php

namespace App\Http\Controllers\PilihJenisUsahas;

use Auth;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\V2\JenisUsahaKbli;
use App\Models\V2PilihJenisUsaha;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\V2\JenisUsahaSKPDPengampu;
use App\Http\Resources\JenisUsahaKbliResource;
use App\Http\Resources\PilihJenisUsahaResource;
use App\Utils\RequestSearchQueryOracle as RequestSearchQuery;

class PilihJenisUsahaController extends Controller
{

  public function index()
  {
    // $V2PilihJenisUsaha = V2PilihJenisUsaha::latest()->get();
    // return PilihJenisUsahaResource::collection($V2PilihJenisUsaha);
  }

  public function store(Request $request)
  {
    // sleep(1);
    // $this->validate($request, [
      //    'user_id'=>['required'],
      //    'pemberi_informasi'=>['required'],
      //    'active'=>['required'],
      // ]);

      $V2PilihJenisUsaha = V2PilihJenisUsaha::create([
        'id' => request('id'),
        'user_id' => request('user_id'),
        'kbli_jenis_usaha_id' => request('kbli_jenis_usaha_id'),
        'created_at' => request('published'),
        'updated_at' => request('update')
      ]);


      return response(['message' => 'Informasi Berhasil Dibuat', 'informasiweb' => $V2PilihJenisUsaha]);
    }

    public function getJenisUsaha(Request $request, $jenisUsahaOnly = null)
    {
      $rows = JenisUsahaSKPDPengampu::join('jenis_usaha_kbli', 'jenis_usaha_kbli.id', 'jenis_usaha_skpd_pengampu.jenis_usaha_kbli_id')
      ->join('ref_skpd', 'ref_skpd.id', 'jenis_usaha_skpd_pengampu.skpd_id')
      ->select('jenis_usaha_kbli.id', 'jenis_usaha_kbli.jenis_usaha', 'jenis_usaha_kbli.kategori', 'ref_skpd.nama', 'jenis_usaha_kbli.kode_kbli', 'jenis_usaha_kbli.keterangan', 'jenis_usaha_kbli.rincian')
      // ->orderBy('jenis_usaha_kbli.id', 'ASC')
      ->orderBy('jenis_usaha_skpd_pengampu.id', 'ASC')
      ->get();
      // dd($rows);
      $data = $rows->map(function ($row) {
        $skpdPengampu = JenisUsahaSKPDPengampu::where('jenis_usaha_kbli_id', $row->id)
        ->join('ref_skpd', 'ref_skpd.id', 'jenis_usaha_skpd_pengampu.skpd_id')
        ->select(\DB::raw('LOWER(ref_skpd.nama) as text'), 'ref_skpd.id as id')
        ->orderBy('jenis_usaha_skpd_pengampu.id', 'ASC')
        ->get()->toArray();

        $skpdPengampuString = collect(array_column($skpdPengampu, 'text'));
        $index = 1;
        $skpdPengampuString = $skpdPengampuString->map(function($skpd) use(&$index){
          return $index++ . ". " . Str::title($skpd ). "<br>";
        })->toArray();
        return [
          'id' => $row->id,
          'jenis_usaha' => $row->jenis_usaha,
          'kategori' => $row->kategori,
          'nama' => $row->nama,
          'kode_kbli' => $row->kode_kbli,
          'deskripsi' => $row->keterangan,
          'skpd' => implode(' ', $skpdPengampuString),
          'skpd_pengampu' => $skpdPengampu,
          'rincian' => $row->rincian
        ];
      });
      if (isset($jenisUsahaOnly)) {
        $skip = $request->skip;
        $take = $request->take;
        $data = $data->unique('id');
        return $data->values()->toArray();
      }
      return response()->json($data);
    }

    public function getJenisUsahaSkpd(Request $request, $jenisUsahaOnly = null)
    {
      $rows = JenisUsahaSKPDPengampu::join('jenis_usaha_kbli', 'jenis_usaha_kbli.id', 'jenis_usaha_skpd_pengampu.jenis_usaha_kbli_id')
      ->join('ref_skpd', 'ref_skpd.id', 'jenis_usaha_skpd_pengampu.skpd_id')
      ->select('jenis_usaha_kbli.id', 'jenis_usaha_kbli.jenis_usaha', 'jenis_usaha_kbli.kategori', 'ref_skpd.nama', 'jenis_usaha_kbli.kode_kbli', 'jenis_usaha_kbli.keterangan', 'jenis_usaha_kbli.rincian')
      // ->orderBy('jenis_usaha_kbli.id', 'ASC')
      ->orderBy('jenis_usaha_skpd_pengampu.id', 'ASC')
      ->get();
      // dd($rows);
      $data = $rows->map(function ($row) use ($request) {
        $skpdPengampu = JenisUsahaSKPDPengampu::where('jenis_usaha_kbli_id', $row->id)
        ->join('ref_skpd', 'ref_skpd.id', 'jenis_usaha_skpd_pengampu.skpd_id')
        ->where('ref_skpd.id', $request->skpd)
        ->select(\DB::raw('LOWER(ref_skpd.nama) as text'), 'ref_skpd.id as id')
        ->orderBy('jenis_usaha_skpd_pengampu.id', 'ASC')
        ->get()->toArray();

        $skpdPengampuString = collect(array_column($skpdPengampu, 'text'));
        $index = 1;
        $skpdPengampuString = $skpdPengampuString->map(function($skpd) use(&$index){
          return $index++ . ". " . Str::title($skpd ). "<br>";
        })->toArray();
        return [
          'id' => $row->id,
          'jenis_usaha' => $row->jenis_usaha,
          'kategori' => $row->kategori,
          'nama' => $row->nama,
          'kode_kbli' => $row->kode_kbli,
          'deskripsi' => $row->keterangan,
          'skpd' => implode(' ', $skpdPengampuString),
          // 'skpd_pengampu' => $skpdPengampu,
          // 'rincian' => $row->rincian
        ];
      });
      if (isset($jenisUsahaOnly)) {
        $skip = $request->skip;
        $take = $request->take;
        $data = $data->unique('id');
        return $data->values()->toArray();
      }
      return response()->json($data);
    }

    // public function getJenisUsahaSkpd(Request $request)
    // {
      //   $cekSkpd = DB::table('ref_skpd')->where('id', $request->skpd)->first();
      //   $namaSkpd = $cekSkpd->nama;

      //   $skpd = DB::table('ref_skpd')->where('nama', $namaSkpd)->where('active', 1)->get();

      //   $data = $skpd->map(function ($qSkpd) {
        //     $skpdPengampu = JenisUsahaSKPDPengampu::where('skpd_id', $qSkpd->id)
        //     ->join('ref_skpd', 'ref_skpd.id', '=', 'jenis_usaha_skpd_pengampu.skpd_id')
        //     ->join('jenis_usaha_kbli', 'jenis_usaha_kbli.id', '=', 'jenis_usaha_skpd_pengampu.jenis_usaha_kbli_id')
        //     ->get();
        //     return $skpdPengampu;
        //   })
        //   ->collapse()
        //   ->groupBy('jenis_usaha_kbli_id')->map(function ($querySkpd) {
      //     return [
        //       // 'all' => $querySkpd,
        //       'id' => $querySkpd->first()->id,
        //       'jenis_usaha_kbli_id' => $querySkpd->first()->jenis_usaha_kbli_id,
        //       'jenis_usaha' => $querySkpd->first()->jenis_usaha,
        //       'kategori' => $querySkpd->first()->kategori,
        //       'nama' => $querySkpd->first()->nama,
        //       'kode_kbli' => $querySkpd->first()->kode_kbli,
        //       'deskripsi' => $querySkpd->first()->keterangan,
        //       'rincian' => $querySkpd->first()->rincian,
        //       // 'skpd' => implode(' ', $skpdPengampuString),
        //       // 'skpd_pengampu' => $skpdPengampu,
        //     ];
        //   })
        //   ->values();

        //   return response()->json($data);
        // }


    public function getJenisUsahaV2(Request $request)
    {
      // 894 = DINAS PERINDUSTRIAN, PERDAGANGAN, KOPERASI, USAHA KECIL, DAN MENENGAH
      $query = JenisUsahaKbli::with('jenisUsahaSkpdPengampu.skpd')
      ->orderBy(DB::raw("(select count(1) from jenis_usaha_skpd_pengampu jusp where jusp.jenis_usaha_kbli_id = jenis_usaha_kbli.id and jusp.skpd_id = 894)"), 'desc');

      $requestSearchQuery = new RequestSearchQuery($request, $query, [
        'jenis_usaha',
        'kategori',
        'rincian'
      ]);

      $result = $requestSearchQuery->result([]);

      return JenisUsahaKbliResource::collection($result);
    }
  }

