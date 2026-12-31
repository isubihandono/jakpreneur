<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Resources\KsbbAggregateResource;

class KsbbController extends Controller
{
  public function byWilayah(Request $request)
  {
    $berizin = $this->perizinan();
    $jenisUsaha = $this->jenisUsaha();
    $bantuan = $this->bantuan();

    $mergeOne = custom_array_merge($berizin, $jenisUsaha);
    $mergeTwo = custom_array_merge($mergeOne, $bantuan);
    $merged = collect(json_decode(json_encode($mergeTwo)));
    return KsbbAggregateResource::collection($merged);
  }

  public function perizinan()
  {
    $query = config('rawquery.ksbb_aggregate.perizinan');
    $data = DB::select($query);

    return json_decode(json_encode($data), true);
  }

  public function jenisUsaha()
  {
    $sub = config('rawquery.ksbb_aggregate.jenis_usaha');
    $sub = clean_and_trim($sub);

    $jenis = \DB::table('ref_jenis_usaha')->select('id', 'nama')->where('active', 1)->get();
    $append = $jenis->map(function($jen){
      $nama = Str::snake(strtolower(get_strings($jen->nama)));
      return "count( case when rju_id = {$jen->id} then 1 end ) as {$nama}";
    });
    $append = implode(',',$append->toArray());

    $data = DB::query()
    ->select(
      'kelurahan',
      'kecamatan',
      'kabupaten as wilayah',
      DB::raw($append)
    )
    ->from(DB::raw("({$sub}) wilayah2"))
    ->groupBy(
      'kelurahan',
      'kecamatan',
      'kabupaten'
    )
    ->orderBy('kelurahan')
    ->get();

    return json_decode(json_encode($data), true);
  }

  public function bantuan()
  {
    $sub = config('rawquery.ksbb_aggregate.bantuan');
    $sub = clean_and_trim($sub);

    $refGen = \DB::table('ref_general')->select('id', 'nama')
    ->where('jenis_referensi', 2)
    ->where('active', 1)->get();

    $append = $refGen->map(function($jen){
      $nama = Str::snake(strtolower(get_strings($jen->nama)));
      return "count( case when bantuan = {$jen->id} then 1 end ) as {$nama}";
    });
    $append = implode(',',$append->toArray());

    $data = DB::query()
    ->select(
      'kelurahan',
      'kecamatan',
      'kabupaten as wilayah',
      DB::raw($append)
    )
    ->from(DB::raw("({$sub}) bantuans"))
    ->groupBy(
      'kelurahan',
      'kecamatan',
      'kabupaten'
    )
    ->orderBy('kelurahan')
    ->get();

    return json_decode(json_encode($data), true);
  }
}
