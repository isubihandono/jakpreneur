<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\EorderIntegrasiResource;
use App\Http\Resources\EorderPesertaResource;
use App\Models\pesertaEorderIntegrasi;
use App\Models\PesertaProdukEorderIntegrai;
use App\Models\ProfilPeserta;
use App\Services\DjpApi;
use App\Utils\RequestSearchQuery;


class EorderController extends Controller
{
    protected $djp;

    public function __construct(DjpApi $djp){
      $this->djp = $djp;
    }

    public function index(Request $request)
{
  $username = auth()->user()->username;
    $search = $request->get('search');
    $page = $request->get('page');
    $status = $request->get('status');
    $perpage = $request->get('perPage', 9);
    $idProfil = $request->get('id_profil');
    $column = [
      'created_at' => 'peserta_eorder_integrasi.created_at',
      'status' => 'peserta_eorder_integrasi.status_pemodalan',
    ];
    $orderColumn = empty($column[$request->get('column')]) ? 'peserta_eorder_integrasi.created_at' : $column[$request->get('column')];
    $orderDirection = $request->get('direction', 'ASC');
    $out = pesertaEorderIntegrasi::select([
      'peserta_eorder_integrasi.id',
      'peserta_eorder_integrasi.nik',
      'peserta_eorder_integrasi.nama_pemilik',
      'peserta_eorder_integrasi.ponsel',
      \DB::raw("TO_CHAR(peserta_eorder_integrasi.tanggal_daftar, 'yyyy-mm-dd') as tgl_daftar")
    ])->where('peserta_eorder_integrasi.nik', $username)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(peserta_eorder_integrasi.nik) like '%" . strtoupper($search) . "%'");
        });
      })
      ->orderBy($orderColumn, $orderDirection);

    $cache_key = pesertaEorderIntegrasi::CACHE_TAG . '-indexlist-' . md5(json_encode($request->all()));
    $cache_time = 1;
    $data = cache()->tags([pesertaEorderIntegrasi::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
      if (!$page) {
        return $out->get();
      }
      return $out->paginate($perpage);
    });

    return EorderIntegrasiResource::collection($data);
}

public function processEorder(Request $request){
  //directory upload
  $tujuan_upload = public_path('dokumen/eorder');

  // full directory
  $fullpath = 'dokumen/eorder/';
  
  $produks = $request->produks;
  foreach ($produks as $row) {
    if($row['min_pesan'] > $row['maks_pesan']){
      return response()->json([
        'success' => false,
        'message'    => 'Minimal pesan lebih besar dari maksimal pesan',
        'code'    => 501
      ]);
    }

    // KONDISI LOGO PRODUK KOSONG DAN EKSTENSI TIDAK SESUAI
    if(!empty($row['logo_produk'])){
      $logo_produk = $row['logo_produk'];
      $logo_produk_name = 'logo-'.$logo_produk->getClientOriginalName();
      $logo_produk_ext = $logo_produk->getClientOriginalExtension();
      $logo_produk->move($tujuan_upload,$logo_produk_name);
      if($logo_produk_ext != 'png' && $logo_produk_ext != 'jpeg' && $logo_produk_ext != 'jpg'){
        return response()->json([
          'success' => false,
          'message'    => 'Format image tidak sesuai',
          'code'    => 501
        ]);
      }
    }else{
      return response()->json([
        'success' => false,
        'message'    => 'silahkan upload logo produk anda',
        'code'    => 501
      ]);
    }

    // KONDISI FOTO PRODUK EKSTENSI TIDAK SESUAI
    if(!empty($row['foto_produk1'])){
      $foto_produk1 = $row['foto_produk1'];
      $foto_produk1_name = 'fotoProduk1-'.$foto_produk1->getClientOriginalName();
      $foto_produk1_ext = $foto_produk1->getClientOriginalExtension();
      $foto_produk1->move($tujuan_upload,$foto_produk1_name);
      if($foto_produk1_ext != 'png' && $foto_produk1_ext != 'jpeg' && $foto_produk1_ext != 'jpg'){
        return response()->json([
          'success' => false,
          'message'    => 'Format image tidak sesuai',
          'code'    => 501
        ]);
      }
    }else{
      $foto_produk1_name ='';
    }

    if(!empty($row['foto_produk2'])){
      $foto_produk2 = $row['foto_produk2'];
      $foto_produk2_name = 'fotoProduk2-'.$foto_produk2->getClientOriginalName();
      $foto_produk2_ext = $foto_produk2->getClientOriginalExtension();
      $foto_produk2->move($tujuan_upload,$foto_produk2_name);
      if($foto_produk2_ext != 'png' && $foto_produk2_ext != 'jpeg' && $foto_produk2_ext != 'jpg'){
        return response()->json([
          'success' => false,
          'message'    => 'Format image tidak sesuai',
          'code'    => 501
        ]);
      }
    }else{
      $foto_produk2_name ='';
    }

    if(!empty($row['foto_produk3'])){
      $foto_produk3 = $row['foto_produk3'];
      $foto_produk3_name = 'fotoProduk3-'.$foto_produk3->getClientOriginalName();
      $foto_produk3_ext = $foto_produk3->getClientOriginalExtension();
      $foto_produk3->move($tujuan_upload,$foto_produk3_name);
      if($foto_produk3_ext != 'png' && $foto_produk3_ext != 'jpeg' && $foto_produk3_ext != 'jpg'){
        return response()->json([
          'success' => false,
          'message'    => 'Format image tidak sesuai',
          'code'    => 501
        ]);
      }
    }else{
        $foto_produk3_name ='';
    }
  }

  if(!empty($request->file('fileLogoUsaha'))){
    $logo_usaha = $request->file('fileLogoUsaha');
    $logo_usaha_name = 'logoUsaha-'.$logo_usaha->getClientOriginalName();
    $logo_usaha_ext = $logo_usaha->getClientOriginalExtension();
    $logo_usaha->move($tujuan_upload,$logo_usaha_name);
    if($logo_usaha_ext != 'png' && $logo_usaha_ext != 'jpeg' && $logo_usaha_ext != 'jpg'){
      return response()->json([
        'success' => false,
        'message'    => 'Format image tidak sesuai',
        'code'    => 501
      ]);
    }
  }else{
    return response()->json([
      'success' => false,
      'message'    => 'silahkan upload logo Usaha anda',
      'code'    => 501
    ]);
  }
  if($request->punya_sk_umkm == 'YA'){
    if(empty($request->file('file'))){
      return response()->json([
        'success' => false,
        'message'    => 'silahkan Upload File SK UMKM anda',
        'code'    => 501
      ]);
    }else{
      $file_umkm = $request->file('file');
      $nama_file ='skumkm-'.$file_umkm->getClientOriginalName();
      $file_ext = $file_umkm->getClientOriginalExtension();
      $file_umkm->move($tujuan_upload,$nama_file);
      if($file_ext != 'pdf'){
        return response()->json([
          'success' => false,
          'message'    => 'Format Surat UMKM Harus PDF',
          'code'    => 501
        ]);
      }
    }
    
  }else{
    $nama_file ='TIDAK PUNYA SK UMKM';
  }
  
  $dataEorder = new pesertaEorderIntegrasi();
  $dataEorder->nama_usaha = $request->nama_usaha;
  $dataEorder->tanggal_daftar = now('Asia/jakarta');
  $dataEorder->jenis_binaan = 'PKT';
  $dataEorder->nama_pemilik = $request->nama;
  $dataEorder->nik = $request->nik;
  $dataEorder->ponsel = $request->no_hp;
  $dataEorder->email = $request->email;
  $dataEorder->logo_usaha = $logo_usaha_name;
  $dataEorder->kategori_usaha = $request->kategori_usaha;  
  $dataEorder->pkp_nonpkp = $request->pkp_nonpkp; 
  $dataEorder->jenis_perizinan_usaha = $request->jenis_perizinan_usaha; 
  $dataEorder->jenis_usaha = $request->jenis_usaha;   
  $dataEorder->npwp = $request->no_npwp;
  $dataEorder->izin_usaha = $request->nomor_perizinan;
  $dataEorder->bank = 'BANK DKI';
  $dataEorder->nomor_rekening = $request->account_number;
  $dataEorder->spt_tahunan = $request->spt_tahunan;
  $dataEorder->alamat = $request->alamat_usaha;
  $dataEorder->negara = 'Indonesia';
  $dataEorder->provinsi = $request->provinsi;
  $dataEorder->kotamadya = $request->kabupaten;
  $dataEorder->kecamatan = $request->kecamatan;
  $dataEorder->kelurahan = $request->kelurahan;
  $dataEorder->kode_pos = $request->kode_pos;
  $dataEorder->longtitude = $request->lat;
  $dataEorder->langtitude = $request->long;
  $dataEorder->kategori_pajak = 'NPWP';
  $dataEorder->skpd_id = $request->skpd;
  $dataEorder->kasatpel_id = $request->kasatpel_id;
  $dataEorder->pendamping_id = $request->pendamping_id;
  $dataEorder->path =$fullpath;
  $dataEorder->sk_umkm =$nama_file;
  $dataEorder->tanggal_terbit_sk_umkm =$request->tgl_terbit_sk_umkm;
  $dataEorder->punya_sk_umkm =$request->punya_sk_umkm;
    
  $dataEorder->save();    
  $iddataEorder = $dataEorder->id;
  

    // CREATE PRODUK    
    foreach ($request->produks as $result) {
      $tujuan_upload = public_path('dokumen/eorder');
      if($result['bahan'] == 'Bahan Lainnya'){
        $bahan = $result['bahan_lainnya'];
      }else{
        $bahan = $result['bahan'];
      }
      // LOGO PRODUK

      $foto_produk = $result['logo_produk'];
      $foto_produk_name = 'logo-'.$foto_produk->getClientOriginalName();    

      // KONDISI FOTO PRODUK EKSTENSI TIDAK SESUAI
      if(!empty($result['foto_produk1'])){
        $foto_produk1 = $result['foto_produk1'];
        $foto_produk1_name = 'fotoProduk1-'.$foto_produk1->getClientOriginalName();
        
      }else{
        $foto_produk1_name ='';
      }

      if(!empty($result['foto_produk2'])){
        $foto_produk2 = $result['foto_produk2'];
        $foto_produk2_name = 'fotoProduk2-'.$foto_produk2->getClientOriginalName();
        
      }else{
        $foto_produk2_name ='';
      }

      if(!empty($result['foto_produk3'])){
        $foto_produk3 = $result['foto_produk3'];
        $foto_produk3_name = 'fotoProduk3-'.$foto_produk3->getClientOriginalName();
        
      }else{
          $foto_produk3_name ='';
      }
      $getProduk = PesertaProdukEorderIntegrai::where('peserta_eorder_id', $iddataEorder)->where('nama_produk', $result['nama_produk'])->count();

      if($getProduk >= 1){
        // delete ketika ada produk sama
        $deleteProfil = pesertaEorderIntegrasi::where('id', $iddataEorder)->first();
        $deleteProduk = PesertaProdukEorderIntegrai::where('peserta_eorder_id', $iddataEorder)->first();
        $deleteProfil->delete();
        $deleteProduk->delete();
        return response()->json([
          'success' => false,
          'message'    => 'Produk tidak boleh sama',
          'code'    => 501
        ]);
      }
      $dataProduk = new PesertaProdukEorderIntegrai();
      $dataProduk->logo_produk = $foto_produk_name;
      
      $dataProduk->foto_produk1 = $foto_produk1_name;
      $dataProduk->foto_produk2 = $foto_produk2_name;
      
      $dataProduk->foto_produk3 = $foto_produk3_name;
      $dataProduk->peserta_eorder_id = $iddataEorder;
      $dataProduk->kategori_usaha = $request->kategori_usaha;
      $dataProduk->nama_produk = $result['nama_produk'];
      $dataProduk->ketersediaan = $result['ketersediaan'];
      $dataProduk->asal_produk = $result['asal_produk'];
      $dataProduk->sku_produk = $result['sku_produk'];
      $dataProduk->bahan = $bahan;
      
      $dataProduk->satuan = $result['satuan'];
      $dataProduk->minimal_pesan = $result['min_pesan'];
      $dataProduk->maksimal_pesan = $result['maks_pesan'];
      $dataProduk->ramah_lingkungan = $result['ramah_lingkungan'];
      $dataProduk->jamuan_pimpinan = $result['jamuan_pimpinan'];
      $dataProduk->pesanan_dadakan = $result['pesanan_dadakan'];
      $dataProduk->produk_halal = $result['halal'];
      
      $dataProduk->deskripsi_produk = $result['deskripsi_produk'];
      $dataProduk->dimensi_panjang = $result['panjang_dimensi'];
      $dataProduk->dimensi_lebar = $result['lebar_dimensi'];
      $dataProduk->dimensi_tinggi = $result['tinggi_dimensi'];
      $dataProduk->harga_jual = $result['harga_jual'];
      $dataProduk->path = $fullpath;
      
      $dataProduk->judul_buku = $result['judul_buku'];
      $dataProduk->pencipta_buku = $result['pencipta_buku'];
      $dataProduk->asal_daerah = $result['asal_daerah'];
      $dataProduk->jenis_produk = $request->jenis_produk;
      $dataProduk->save();  


    }
    
    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil mengajukan Eorder'
    ];
    return $hasil;
 
}

public function showEorder(Request $request){
  $pendampingId = auth()->user()->profil->id; 
  $query = pesertaEorderIntegrasi::select([
    'peserta_eorder_integrasi.id',
    'peserta_eorder_integrasi.nama_pemilik',
    'peserta_eorder_integrasi.nik',
    'peserta_eorder_integrasi.ponsel',
    'peserta_eorder_integrasi.email',
    'peserta_eorder_integrasi.jenis_usaha',
    \DB::raw("TO_CHAR(peserta_eorder_integrasi.tanggal_daftar, 'yyyy-mm-dd' ) as tgl_daftar"),
    'peserta_eorder_integrasi.status',
  ])->where('peserta_eorder_integrasi.pendamping_id', $pendampingId);

  
  $requestSearchQuery = new RequestSearchQuery($request, $query, [
    'nama_pemilik',
    'nik'
  ]);
  $data = $requestSearchQuery->result([
    'nama_pemilik.nama_pemilik',
    'nama_pemilik.nik',
  ]);

  return EorderPesertaResource::collection($data);
  
}

public function verifyEorder($eorder, Request $request){
  $eorder = pesertaEorderIntegrasi::where('id', $eorder)->first();
  $eorder->status = $request->status;
  $eorder->catatan = $request->catatan;
  $eorder->update();

  $hasil = [
    'status' => 'success',
    'message' => 'Status berhasil terupdate.'
  ];
  return $hasil;
}

public function cekNpwp($npwp)
{
  return response()->json($this->djp->getPeserta($npwp));
}

public function cekPengajuan($peserta_id){
  $peserta = ProfilPeserta::where('id', $peserta_id)->first();

  $pengajuan = pesertaEorderIntegrasi::where('nik', $peserta->nik)->first();
  if($pengajuan){
    return response()->json([
      "pengajuan" => false
    ]);
  }else{
    return response()->json([
      "pengajuan" => true
    ]);
  }
}


}
