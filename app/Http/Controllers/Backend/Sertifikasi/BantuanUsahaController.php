<?php
namespace App\Http\Controllers\Backend\Sertifikasi;

use App\Http\Resources\BantuanUsahaDetailResource;
use App\Http\Resources\BantuanUsahaInfoResource;
use App\Http\Resources\BarangBUInfoResource;
use App\Http\Resources\PesertaBantuanUsahaResource;
use App\Models\bantuanUsaha;
use App\Http\Controllers\Backend\BackendController;
use App\Models\barang;
use App\Models\Pelatihan;
use App\Models\PesertaBantuanUsaha;
use App\Models\PesertaPelatihan;
use App\Models\Skpd;
use App\Utils\RequestSearchQuery;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class BantuanUsahaController extends BackendController
{


    /**
     *
     * Display a listing of get jenis barang
     *
     * @param \Illuminate\Http\Request
     *
     */

     public function getJenisBarang(Request $request)
     {

       $search = $request->search;

       $table = \DB::table('ref_general');
        $query = $table->select([
          'ref_general.id'
          ,
          'ref_general.jenis_referensi'
          ,
          'ref_general.nama'
        ])->where('ref_general.jenis_referensi', 22)
          ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(ref_general.id) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(ref_general.nama) like '%" . strtoupper($search) . "%'");
        });
      })
      ->get();

    return response()->json($query);

     }

    /**
     * Display a listing of get nama penyelenggara
     *
     *  @param  \Illuminate\Http\Request  $request
     *
     */

     public function getNamaPenyelenggara(Request $request)
     {
       $skpd = auth()->user()->profil ? auth()->user()->profil->skpd : auth()->user()->isAdminSkpd();
       if ($skpd) {
         $kode_skpd = $skpd->kode;
       }
      if (auth()->user()->isAdminSkpd()) {
        $skpd = optional(auth()->user()->profil)->skpd;
      }


       $year = Carbon::now()->year;
       $search = $request->search;
       $cari = Skpd::where('tahun_aktif', $year)
       ->where('is_organizer', 1)
       ->where('ref_skpd.kode', $kode_skpd)
       ->when($search, function ($query, $search) {
         return $query->where(function ($q) use ($search) {
           $q->whereRaw("UPPER(ref_skpd.kode) like '%" . strtoupper($search) . "%'")
             ->orWhereRaw("UPPER(ref_skpd.nama) like '%" . strtoupper($search) . "%'");
         });
       });


       return [
         'items' => $cari->get(),
       ];
     }

     /**
      * Display a listing get curent year
      *
      * @param \Illuminate\Http\Request
      */

    public function getYear(Request $request)
    {
      $search = $request->search;

      $year = Carbon::now()->year;
      $year =[
        'id' => $year,
        'nama' => $year
      ];

      if ($search != null) {
        $year = [
          'id' => $search,
          'nama' => $search
        ];
      }

      return array($year);

    }


    /**
     * Display a listing of get nama penyelenggara
     *
     *  @param  \Illuminate\Http\Request  $request
     *
     */

     public function getNamaPelatihan(Request $request)
     {
       $skpd = optional(auth()->user()->profil)->skpd;
       if ($skpd) {
         $kode_skpd = $skpd->kode;
       }

       $year = Carbon::now()->year;
       $search = $request->search;
       $cari = Pelatihan::whereYear('created_at', $year)
       ->where('active', 1)
       ->when($search, function ($query, $search) {
         return $query->where(function ($q) use ($search) {
           $q->whereRaw("UPPER(ref_pelatihan.id) like '%" . strtoupper($search) . "%'")
             ->orWhereRaw("UPPER(ref_pelatihan.nama) like '%" . strtoupper($search) . "%'");
         });
       });


       return [
         'items' => $cari->get(),
       ];
     }

     /**
      * This for get peserta pelatiihan
      *
      * @param Request $request
      *
      */

      public function getPesertaPelatihan($slug_path, Request $request)
      {
        $bantuan = bantuanUsaha::findBySlug($slug_path);

        $peserta = PesertaPelatihan::where('pelatihan_id', $bantuan->nama_pelatihan)
        ->join('profil_peserta', 'peserta_pelatihan.peserta_id', '=', 'profil_peserta.id')
        ->join('users', 'profil_peserta.id', '=', 'users.profil_id')
        ->join('users_profil_usaha', 'users.id', '=', 'users_profil_usaha.user_id')

        ->get();

        $data = collect($peserta);

        return PesertaBantuanUsahaResource::collection($data);
        // dd($data);

      }

     /**
      *
      * Display for getting peserta bantuan usaha
      * @param \Illuminate\Http\Request $request
      *
      */

      public function search(Request $request)
      {
        if ($request->has('column')) {
          $colum = $request->get('column');
        }
        $date = Carbon::now();
        $dateOnly = $date->format('Y-m-d');
        $year = $date->format('Y');

        $skpd = optional(auth()->user()->profil)->skpd;
        if ($skpd) {
          $kode_skpd = $skpd->kode;
          $is_skpd = $skpd->is_skpd;
          $is_active = $skpd->active;
        }
        $kode_lama = array_map(function ($s) {
          return trim($s);
        }, explode(",", optional($skpd)->kode_lama));
        $query = bantuanUsaha::select([
          'ref_bantuan_usaha.id'
          ,
          'ref_bantuan_usaha.jenis_barang'
          ,
          'ref_bantuan_usaha.tahun'
          ,
          'ref_bantuan_usaha.kode_bantuan_usaha'
          ,
          'ref_bantuan_usaha.jumlah'
          ,
          'ref_bantuan_usaha.nama_penyelenggara'
          ,
          'ref_bantuan_usaha.created_by'
        ])
        ->join('ref_general', 'ref_bantuan_usaha.jenis_barang', '=', 'ref_general.id')
        ->join('ref_skpd', 'ref_bantuan_usaha.nama_penyelenggara', '=', 'ref_skpd.kode')
        // ->join('ref_barang', 'ref_barang.bantuan_usaha_id', '=', 'ref_bantuan_usaha.id')
        ->where('ref_skpd.tahun_aktif', $year);


      //$cache_key = bantuanUsaha::CACHE_TAG . '-search-' . md5(json_encode($request->all()));
      //$cache_time = config('cache.timeout', 60 * 24 * 7);
      //$data = cache()->tags([bantuanUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'ref_bantuan_usaha.nama_barang',
          'ref_general.nama',
          'skpd.nama',
          'skpd.kode',
          ]);
        $result = $requestSearchQuery->result([]);
        return BantuanUsahaInfoResource::collection($result);
      //});
      //return $data;

    }

    /**
     * Display a listing of the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function index(Request $request)
    {
      $nrk = auth()->user()->username;
      if ($request->has('column')) {
        $column = $request->get('column');
      }
      $date = Carbon::now();
      $dateOnly = $date->format('Y-m-d');
      $year = $date->format('Y');

      $skpd = optional(auth()->user()->profil)->skpd;
      if ($skpd) {
        $kode_skpd = $skpd->kode;
        $is_skpd = $skpd->is_skpd;
        $is_active = $skpd->active;
      }
      $kode_lama = array_map(function ($s) {
        return trim($s);
      }, explode(",", optional($skpd)->kode_lama));

      $year = Carbon::now()->year;
      $query = bantuanUsaha::select([
        'ref_bantuan_usaha.id'
        ,
        'ref_bantuan_usaha.jenis_barang'
        ,
        'ref_bantuan_usaha.tahun'
        ,
        'ref_bantuan_usaha.jumlah'
        ,
        'ref_bantuan_usaha.nama_barang'
        ,
        'ref_bantuan_usaha.type_barang'
        ,
        'ref_bantuan_usaha.kondisi_barang'
        ,
        'ref_bantuan_usaha.nama_paket'
        ,
        'ref_bantuan_usaha.kecamatan'
        ,
        'ref_bantuan_usaha.nama_penyelenggara'
        ,
        'ref_bantuan_usaha.created_by'
        ,
        'ref_bantuan_usaha.nominal'
      ])
        ->join('ref_general', 'ref_bantuan_usaha.jenis_barang', '=', 'ref_general.id')
        ->where('ref_bantuan_usaha.tahun', $year)
        ->where('ref_bantuan_usaha.created_by', $nrk);


      //$cache_key = bantuanUsaha::CACHE_TAG . '-index-' . md5(json_encode($request->all()));
      //$cache_time = config('cache.timeout', 60 * 24 * 7);
      //$data = cache()->tags([bantuanUsaha::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
        $requestSearchQuery = new RequestSearchQuery($request, $query, [
          'ref_bantuan_usaha.nama_barang',
          'ref_general.nama',
        ]);
        $result = $requestSearchQuery->result([]);
        return BarangBUInfoResource::collection($result);
      //});
      //return $data;
    }



    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     *
     */
    public function store(Request $request)
    {
    $user = optional(auth()->user()->profil);
    $nama_barang = substr($request->nama_barang, 0, 3);



    // foreach ($input as $key => $value) {
    //     $pilihan = !empty($value['pilihan']) ? collect($value['pilihan'])->pluck('nama_barang')->implode(',') : '';

    //   $request->merge([

    //   ]);
    // }


    $request->merge([
      // 'jenis_barang' => is_array($request->jenis_barang) ? $request->jenis_barang['id'] : $request->jenis_barang,
      'tahun' => is_array($request->tahun) ? $request->tahun['nama'] : $request->tahun,
      //'penyelenggara' => is_array($request->nama_penyelenggara) ? $request->nama_penyelenggara['kode'] : $request->nama_penyelenggara,
      'barang' => !empty($request->pilihan) ? collect($request->pilihan)->pluck('nama_barang')->implode(', '): '',
      'type' => !empty($request->pilihan) ? collect($request->pilihan)->pluck('type_barang')->implode(', '): '',
      //'kecamatans' => !empty($request->kecamatan) ? collect($request->kecamatan)->pluck('id')->implode(', '): ''

    ]);

      try {
        DB::beginTransaction();

        // foreach ($input as $key => $value) {
          # code...


        // dd($kode_bantuan);
      $data = [
        'jenis_barang' => $request->jenis_barang,
        'nama_paket' => $request->nama_paket,
        'tahun' => $request->tahun,
        //'nama_penyelenggara' => $request->penyelenggara,
        'nama_barang' => $request->barang,
        'type_barang' => $request->type,
        'kondisi_barang' => 'Baik',
        'jumlah' => $request->jumlah,
        //'kecamatan' => $request->kecamatans,
        'created_by' => $user->nrk,
        'nominal' => $request->nominal
      ];



        $store = bantuanUsaha::create($data);
        $kode_bantuan = '';
        if ($request->jenis_barang == 1) {

          $kode_bantuan = "BU-" . str_pad($store->id, 4, "0", STR_PAD_LEFT) . "-PKT";
        }

        if ($request->jenis_barang == 2) {

          $kode_bantuan = "BU-" . str_pad($store->id, 4, "0", STR_PAD_LEFT) . "-BRG";
        }

        $store->update(['kode_bantuan_usaha' => $kode_bantuan]);

        // }
        // $input = ([
        //   'jenis_barang' => $request->jenis_barang
        //   ,'tahun' => $request->tahun
        //   ,'jumlah' => $request->jumlah
        //   ,'nama_penyelenggara' => $request->nama_penyelenggara
        //   ,'nama_barang' => $barang,
        //   ,'nama_pelatihan' => $request->nama_pelatihan
        //   ,'created_by' => $user->nrk
        // ]);
      // dd($input);
        // $store = bantuanUsaha::create($input);
        // $kode_bantuan = "BAUS" . str_pad($store->id, 5, "0", STR_PAD_LEFT);
        // $store->update(['kode_bantuan_usaha' => $kode_bantuan]);

        // for ($i = 0; $i < $request->input('jumlah', 0); ++$i) {

        //     // $i = $i++;
        //     $barang = barang::create([
        //       'nama_barang' => $request->nama_barang,
        //       'bantuan_usaha_id' => $store->id,
        //     ]);
        //     $kode_barang = $nama_barang . $store->id . str_pad($barang->id, 6, "0", STR_PAD_LEFT);
        //     $barang->update(['kode_barang' => $kode_barang]);

        // }


        DB::commit();
        $hasil = [
            'status' => 'success',
            'message' => 'Berhasil simpan barang '
          ];
        } catch (\Throwable $th) {
          Log::error($th->getMessage());
          DB::rollBack();
          $hasil = [
            'status' => 'error',
            'message' => 'Error gagal simpan barang',
          ];
        }
        return json_encode($hasil);
    }

    /**
     * Display the specified resource.
     *
     * @param  string  $slug_path
     * @param  \Illuminate\Http\Request $request
     *
     */
    public function show($slug_path)
    {
    return bantuanUsaha::findBySlug($slug_path);

    }

    /**
     * Display for Bantuan Usaha Add Pesertas.
     *
     * @param  string  $slug_path
     * @param  \Illuminate\Http\Request $request
     *
     */
    public function showBantuanUsaha($slug_path, Request $request)
    {
      $year = Carbon::now()->year;
      $bantuan = bantuanUsaha::findBySlug($slug_path)->first();

      $table = \DB::table('ref_bantuan_usaha');
      $query = $table->select([
        'ref_bantuan_usaha.id'
          ,
          'ref_general.nama AS jenis_barang'
          ,
          'ref_bantuan_usaha.tahun'
          ,
          'ref_bantuan_usaha.jumlah'
          ,
          'ref_bantuan_usaha.nama_barang'
          ,
          'ref_bantuan_usaha.kode_bantuan_usaha AS kode_bantuan'
          ,
          'ref_bantuan_usaha.created_by'
          ,
          'ref_pelatihan.lokasi AS lokasi_pelatihan'
          ,
          'ref_pelatihan.berkas_mulai  AS mulai'
          ,
          'ref_pelatihan.berkas_selesai  AS selesai'
          ,
          'ref_pelatihan.nama AS nama_pelatihan'
          ,
          'ref_skpd.akronim AS penyelenggara'
      ])
      ->join('ref_general', 'ref_bantuan_usaha.jenis_barang', '=', 'ref_general.id')
      ->join('ref_skpd', 'ref_bantuan_usaha.nama_penyelenggara', '=', 'ref_skpd.kode')
      ->join('ref_pelatihan', 'ref_bantuan_usaha.nama_pelatihan', '=', 'ref_pelatihan.id')
      ->where('ref_skpd.tahun_aktif', $year)
      ->where('ref_bantuan_usaha.id', $bantuan->id);

    return collect($query->first());
    }

    /**
     * This for add pesertas bantuan usaha
     * @param Request $request
     *
     * @param string $slug_path
     */

     public function addPeserta($slug_path, Request $request)
     {
       $input = $request->all();
       $file = $request->file('image_dokumentasi_bantuan_usaha');
       $bantuan = bantuanUsaha::findBySlug($slug_path);
       $barang = barang::where('bantuan_usaha_id', $bantuan->id)->get();
       $pesertaBantuan = new PesertaBantuanUsaha;

       try {
        DB::beginTransaction();
        $bantuan->update(['tanggal_pemberian' =>$input['tanggal_pemberian'] ]);
        if ($file) {
          $bantuan->addMedia($file)
            ->toMediaCollection('foto dokumentasi');
        }

        $data = $input['peserta']['selected'];
        $peserta = count($data);
        if ($peserta > count($barang)) {
          return $this->redirectResponse($request, 'Error! Jumlah peserta melebihi barang yang tersedia!', 'error', 'quota');
        }
        $value = [];


      collect($data)->map(function($psrt) use ($bantuan, $pesertaBantuan){
        $cek = $pesertaBantuan->pluck('kode_barang'); // Ambil semua kode barang peserta bantuan
        $barang = barang::where('bantuan_usaha_id', $bantuan->id) // klo ada cek jdi nya where not in , klo ga ada jdinya where
        ->when($cek, function ($query) use ($cek) {
          return $query->whereNotIn('kode_barang', $cek);
        })->first();

        $peserta = [
          'id' => $psrt['id'],
          'bantuan_usaha_id' => $bantuan->id,
          'nama' => $psrt['nama'],
          'nik' => $psrt['nik'],
          'kk' => $psrt['kk'],
          'ponsel' => $psrt['ponsel'],
          'nama_usaha' => $psrt['nama_usaha'],
          'jenis_usaha' => $psrt['jenis_usaha'],
          'kode_barang' => $barang ? $barang->kode_barang : null,
        ];

        $pesertaBantuan->create($peserta);
      });

          DB::commit();
          $hasil = [
            'status' => 'success',
            'message' => 'Berhasil simpan peserta bantuan usaha '
          ];
        } catch (\Throwable $th) {
          Log::error($th->getMessage());
          DB::rollBack();
          $hasil = [
            'status' => 'error',
            'message' => 'Error gagal simpan peserta bantuan usaha',
          ];
        }
        return json_encode($hasil);

     }

     /**
      * Showing detail data pelatihan for peserta bantuan usaha
      *
      * @param Request $request
      * @param $slug_path
      *
      */

    public function detailPesertaBantuanUsaha(Request $request, $slug_path)
    {
      $bantuan = bantuanUsaha::findBySlug($slug_path);

  $query = PesertaBantuanUsaha::select([
       'peserta_bantuan_usahas.id',
       'peserta_bantuan_usahas.bantuan_usaha_id',
       'peserta_bantuan_usahas.nik',
       'peserta_bantuan_usahas.kk',
       'peserta_bantuan_usahas.nama',
       'peserta_bantuan_usahas.ponsel',
       'peserta_bantuan_usahas.nama_usaha',
       'peserta_bantuan_usahas.jenis_usaha',
       'peserta_bantuan_usahas.kode_barang',
       ])
      ->join('ref_bantuan_usaha', 'peserta_bantuan_usahas.bantuan_usaha_id', '=', 'ref_bantuan_usaha.id')
      ->join('ref_general', 'ref_bantuan_usaha.jenis_barang', '=', 'ref_general.id')
      ->join('ref_skpd', 'ref_bantuan_usaha.nama_penyelenggara', '=', 'ref_skpd.kode')
      ->join('ref_pelatihan', 'ref_bantuan_usaha.nama_pelatihan', '=', 'ref_pelatihan.id')
      ->join('users', 'users.username', '=', 'peserta_bantuan_usahas.nik')
      ->join('users_profil_usaha', 'users_profil_usaha.user_id', '=', 'users.id')
      ->where('ref_bantuan_usaha.id', $bantuan->id)
      ->groupBy(
        'peserta_bantuan_usahas.id',
       'peserta_bantuan_usahas.bantuan_usaha_id',
       'peserta_bantuan_usahas.nik',
       'peserta_bantuan_usahas.kk',
       'peserta_bantuan_usahas.nama',
       'peserta_bantuan_usahas.ponsel',
       'peserta_bantuan_usahas.nama_usaha',
       'peserta_bantuan_usahas.jenis_usaha',
       'peserta_bantuan_usahas.kode_barang'
      )
      ->get();

    $result = collect($query);

    return BantuanUsahaDetailResource::collection($result);

    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  string  $slug_path
     */
    public function update(Request $request, $slug_path)
    {
      $user = optional(auth()->user()->profil);
      $barang = bantuanUsaha::findBySlug($slug_path);
      // dd($request->all());

    $request->merge([
      // 'jenis_barang' => is_array($request->jenis_barang) ? $request->jenis_barang['id'] : $request->jenis_barang,
      'tahun' => is_array($request->tahun) ? $request->tahun['nama'] : $request->tahun,
      'penyelenggara' => is_array($request->nama_penyelenggara) ? $request->nama_penyelenggara['id'] : $request->nama_penyelenggara,
      'barang' => !empty($request->pilihan) ? collect($request->pilihan)->pluck('nama_barang')->implode(', '): '',
      'type' => !empty($request->pilihan) ? collect($request->pilihan)->pluck('type_barang')->implode(', '): '',
      'kecamatans' => !empty($request->kecamatan) ? collect($request->kecamatan)->pluck('id')->implode(', '): ''

    ]);





      try {
        DB::beginTransaction();
        $input = ([
          'jenis_barang' => $request->jenis_barang,
          'nama_paket' => $request->nama_paket,
          'tahun' => $request->tahun,
          'nama_penyelenggara' => $request->penyelenggara,
          'nama_barang' => $request->barang,
          'type_barang' => $request->type,
          'jumlah' => $request->jumlah,
          'kecamatan' => $request->kecamatans,
          'created_by' => $user->nrk,
          'nominal' => $request->nominal
        ]);
        $barang->update($input);
        DB::commit();
        $hasil = [
            'status' => 'success',
            'message' => 'Berhasil update barang '
          ];
        } catch (\Throwable $th) {
          Log::error($th->getMessage());
          DB::rollBack();
          $hasil = [
            'status' => 'error',
            'message' => 'Error gagal update barang',
          ];
        }
        return json_encode($hasil);

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  string  $slug_path
     * @param \Illuminate\Http\Request
     */
    public function destroy(Request $request)
    {
      $bantuan = bantuanUsaha::findBySlug($request->barang);
      $barang = barang::where('bantuan_usaha_id', $bantuan->id)->first();
      if($barang) return response()->json(['status' => false, 'message' => 'Barang Tidak dapat dihapus karena udah masuk pelatihan !!! .'], 504);

      try {
        DB::beginTransaction();
        $bantuan->delete();
        DB::commit();
        $hasil = [
            'status' => 'success',
            'message' => 'Berhasil hapus barang '
          ];
        } catch (\Throwable $th) {
          Log::error($th->getMessage());
          DB::rollBack();
          $hasil = [
            'status' => 'error',
            'message' => 'Error gagal hapus barang',
          ];
        }
        return json_encode($hasil);

    }
}
