<?php

namespace App\Http\Controllers\Backend\Peserta\V2;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\ProfilPesertaResource;
use App\Models\AlamatUsahaOnline;
use App\Models\FotoProdukUsaha;
use App\Models\PenghargaanUsaha;
use App\Models\ProdukUsaha;
use App\Models\V2\ProfilUsaha;
use App\Models\ProfilPeserta;
use App\Models\V2\JenisUsahaKbli;
use DB;

class ProfilPesertaController extends Controller
{
  public function getProfilUsaha($user_id)
  {
    $usaha = Profilusaha::with('produk')->whereUserId($user_id)->first();
    if ($usaha) {
      return response()->json([
        'success' => true,
        'data'    => $usaha
      ]);
    } else {
      return response()->json([
        'success' => false,
        'data'    => null
      ]);
    }
  }

  public function getAllProfilUsaha(Request $request, $user_id)
  {
    $verifikasi = $request->verifikasi ?? null;
    $usaha = Profilusaha::whereUserId($user_id)->select('id', 'nama_lengkap_perusahaan')
    ->when($request->has('verifikasi'), function($query) use($verifikasi) {
      return $query->where('verifikasi', $verifikasi);
    })
   ->get();
    if ($usaha) {
      return response()->json([
        'success' => true,
        'data'    => $usaha
      ]);
    } else {
      return response()->json([
        'success' => false,
        'data'    => null
      ]);
    }
  }

  public function getDetailProfilUsaha($user_id, $profilUsaha)
  {
    $usaha = Profilusaha::with('produk', 'produk.foto', 'user', 'alamatUsahaOnline')->where('id', $profilUsaha)->whereUserId($user_id)->first();
    $lowerJenisUsaha = strtolower($usaha->jenis_usaha);
    $jenisUsahaKbli = JenisUsahaKbli::select('rincian')->whereRaw("LOWER(jenis_usaha) LIKE '%{$lowerJenisUsaha}%'")->first();
    if ($usaha) {
      return response()->json([
        'success' => true,
        'data'    => $usaha,
        'jenis_usaha' => $jenisUsahaKbli
      ]);
    } else {
      return response()->json([
        'success' => false,
        'data'    => null
      ]);
    }
  }

  public function updateProfilUsaha(Request $request, $user_id)
  {
    if ($request->katalog_produks[0]['foto_produk'][0]['file'] == null && 
    $request->katalog_produks[0]['foto_produk'][1]['file'] == null && 
    $request->katalog_produks[0]['foto_produk'][2]['file'] == null && 
    $request->katalog_produks[0]['foto_produk'][3]['file'] == null &&
    $request->katalog_produks[0]['foto_produk'][4]['file'] == null){
      return response()->json([
        'success' => false,
        'message'    => 'Wajib upload foto produk',
        'code'    => 501
      ]);
    }
    $usaha = ProfilUsaha::whereUserId($user_id)->first();

    $request->merge([
      'user_id'                 => $user_id,
      'jenis_usaha'             => $request->jenis_usaha['jenis_usaha'],
      'status_badan_usaha'      => $request->status_badan_usaha,
      'nama_lengkap_perusahaan' => $request->nama_lengkap_perusahaan,
      'nama_komersil'           => $request->nama_komersil,
      'tempat_usaha'            => $request->tempat_usaha['nama'],
      'provinsi'                => isset($request->alamat_usaha['provinsi']['nama']) ? $request->alamat_usaha['provinsi']['nama'] : $request->provinsi,
      'kabupaten'               => isset($request->alamat_usaha['kabupaten']['nama']) ? $request->alamat_usaha['kabupaten']['nama'] : $request->kabupaten,
      'kecamatan'               => isset($request->alamat_usaha['kecamatan']['nama']) ? $request->alamat_usaha['kecamatan']['nama'] : $request->kecamatan,
      'kelurahan'               => isset($request->alamat_usaha['kelurahan']['nama']) ? $request->alamat_usaha['kelurahan']['nama'] : $request->kelurahan,
      'no_rt'                   => isset($request->alamat_usaha['no_rt']) ? $request->alamat_usaha['no_rt'] : $request->no_rt,
      'no_rw'                   => isset($request->alamat_usaha['no_rw']) ? $request->alamat_usaha['no_rw'] : $request->no_rw,
      'geotagging'               => isset($request->alamat_usaha['geotagging']) ? $request->alamat_usaha['geotagging'] : $request->geotagging,
      'alamat_usaha'            => $request->alamat_usaha,
      'id_jenis_usaha'          => $request->jenis_usaha['id'],
      'kode_kbli'               => $request->jenis_usaha['kode_kbli'],
      // 'websites'                => json_encode($request->websites),
      // 'katalog_produks'         => json_encode($request->katalog_produks),
    ]);

    // dd($request->all());
    try {
      DB::beginTransaction();
      if ($request->isNew) {
        $dataUsaha = new ProfilUsaha;
        $dataUsaha->user_id = $user_id;
      } else {
        if ($usaha) {
          $dataUsaha = $usaha;
        } else {
          $dataUsaha = new ProfilUsaha;
          $dataUsaha->user_id = $user_id;
        }
      }
    
      $dataUsaha->jenis_usaha             = $request->jenis_usaha;
      $dataUsaha->status_badan_usaha      = $request->status_badan_usaha;
      $dataUsaha->nama_lengkap_perusahaan = $request->nama_lengkap_perusahaan;
      $dataUsaha->nama_komersil           = $request->nama_komersil;
      $dataUsaha->nib                     = $request->nib;
      $dataUsaha->modal_usaha             = $request->modal_usaha;
      $dataUsaha->npwp                    = $request->npwp;
      $dataUsaha->mulai_beroperasi        = $request->mulai_beroperasi;
      $dataUsaha->tempat_usaha            = $request->tempat_usaha;
      $dataUsaha->alamat_usaha            = is_array($request->alamat_usaha) ? $request->alamat_usaha['alamat_usaha'] : $request->alamat_usaha;
      $dataUsaha->provinsi                = $request->provinsi;
      $dataUsaha->kabupaten               = $request->kabupaten;
      $dataUsaha->kecamatan               = $request->kecamatan;
      $dataUsaha->kelurahan               = $request->kelurahan;
      $dataUsaha->no_rt                   = $request->no_rt;
      $dataUsaha->no_rw                   = $request->no_rw;
      $dataUsaha->geotagging              = $request->geotagging;
      $dataUsaha->email                   = $request->email;
      $dataUsaha->ponsel                  = $request->ponsel;
      $dataUsaha->website_utama           = $request->website_utama;
      $dataUsaha->alamat_rumah            = $request->alamat_rumah;
      // $dataUsaha->websites                = $request->websites;
      $dataUsaha->omset                   = $request->total_omset;
      $dataUsaha->tenaga_kerja            = $request->tenaga_kerja;
      $dataUsaha->operasional_usaha       = $request->operasional_usaha ?? '1';
      $dataUsaha->id_kbli                 = $request->id_jenis_usaha;
      $dataUsaha->kode_kbli               = $request->kode_kbli;
      
      $dataUsaha->save();
      $idDataUsaha = $dataUsaha->id;
      // simpan alamat usaha online
      foreach ($request->websites as $website) {
        if ($website['jenis'] != null) {
          $alamatUsahaOnline = new AlamatUsahaOnline();
          $alamatUsahaOnline->profil_usaha_id = $idDataUsaha;
          $alamatUsahaOnline->media_pemasaran = $website['jenis']['nama'];
          $alamatUsahaOnline->nama_usaha = $website['nama'];
          $alamatUsahaOnline->url = $website['url'];
          $alamatUsahaOnline->verifikasi = 0;
          $alamatUsahaOnline->verif_by = null;
          $alamatUsahaOnline->created_at = now();
          $alamatUsahaOnline->updated_at = null;
          $alamatUsahaOnline->save();
        }
      }

      // simpan katalog usaha
      $katalogProduk = $request->katalog_produks;
      foreach ($katalogProduk as $row) {
        if ($row['nama_produk']) {
          // check exist produk usaha
          $produkUsaha = ProdukUsaha::where(['profil_usaha_id' => $idDataUsaha, 'nama_produk' => $row['nama_produk']])->first();
          if ($produkUsaha) {
            $modelProdukUsaha = $produkUsaha;
            $modelProdukUsaha->profil_usaha_id = $idDataUsaha;
            $modelProdukUsaha->nama_produk = $row['nama_produk'];
            $modelProdukUsaha->updated_at = now();
          } else {
            $modelProdukUsaha = new ProdukUsaha();
            $modelProdukUsaha->profil_usaha_id = $idDataUsaha;
            $modelProdukUsaha->nama_produk = $row['nama_produk'];
            $modelProdukUsaha->created_at = now();
          }

          $modelProdukUsaha->deskripsi = $row['deskripsi'];
          $modelProdukUsaha->harga_asli = $row['hargaAsli'];
          $modelProdukUsaha->harga_diskon = $row['diskon'];
          $modelProdukUsaha->diskon_persen = $row['diskonPersen'];
          $modelProdukUsaha->diskon_is_manual = $row['diskonIsManual'];
          $modelProdukUsaha->status = 0;
          $modelProdukUsaha->save();

          $idProdukUsaha = $modelProdukUsaha->id;
          // $produkUsahaSave = ProdukUsaha::insert($produkUsaha);
          if ($row['foto_produk'] && count($row['foto_produk']) > 0) {  //simpan gambar baru
            //clear /duplikat data foto produk
            $checkFoto = FotoProdukUsaha::where('produk_usaha_id', $idProdukUsaha)->first();
            if (!empty($checkFoto)) {
              //delete
              FotoProdukUsaha::where('produk_usaha_id', $idProdukUsaha)->delete();
            }
            foreach ($row['foto_produk'] as $file) {
              $fotoProdukUsaha = new FotoProdukUsaha();
              $fotoProdukUsaha->produk_usaha_id = $idProdukUsaha;
              $fotoProdukUsaha->verifikasi = 0;
              $fotoProdukUsaha->verif_by = null;
              if ($file['file'] != null) {
                $upload = $fotoProdukUsaha->addMedia($file['file'])
                  ->toMediaCollection('foto produk usaha katalog');
                $fotoProdukUsaha->filename = $upload->file_name;
              }else{
                $fotoProdukUsaha->filename = null;
              }
              $fotoProdukUsaha->save();
            }
          }
        }
      } //end foreach

      DB::commit();
      return response()->json([
        'status'     => true,
        'message'     => 'data berhasil disimpan'
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'status'     => false,
        'message'     => $th->getMessage()
      ], 500);
    }
    
  } //end function


  public function getProfilPeserta($user_id)
  {
    $profil = ProfilPeserta::whereId($user_id)->first();
    if ($profil) {
      return response()->json([
        'success' => true,
        'data'    => new ProfilPesertaResource($profil)
      ]);
    } else {
      return response()->json([
        'success' => false,
        'data'    => null
      ]);
    }
  }


  public function updateProfilPeserta(Request $request, $user_id)
  {
    $Usaha = ProfilPeserta::whereId($user_id)->first();

    $Usaha->kewarganegaraan = 'wni';
    $Usaha->email = $request->email;
    $Usaha->ponsel = $request->whatsapp;
    $Usaha->npwp = $request->npwp;
    $Usaha->disabilitas = $request->disabilitas;
    $Usaha->status_pengusaha = $request->status_pengusaha;
    $Usaha->pendidikan = $request->pendidikan;
    $Usaha->is_verified = 1;
    $Usaha->ktp_jakarta = 1;
    $Usaha->active = 1;
    $Usaha->registered_by = 'SYSTEM';
    $Usaha->save();

    return response()->json([
      'success'     => true,
      'message'     => 'data berhasil disimpan'
    ]);
  }

  public function getPenghargaanUsaha(Request $request, $user_id)
  {
    $penghargaan = PenghargaanUsaha::whereUserId($user_id)->get();
   
    if ($penghargaan) {
      return response()->json([
        'success' => true,
        'data'    => $penghargaan
      ]);
    } else {
      return response()->json([
        'success' => false,
        'data'    => null
      ]);
    }
  }

  public function storePenghargaanUsaha(Request $request, $user_id)
  {
    $requestPenghargaan = $request->all();
    try {
      DB::beginTransaction();
      foreach ($requestPenghargaan as $req) {
        if ($req['nama'] != null) {
          $penghargaan = new PenghargaanUsaha();
          $penghargaan->user_id = $user_id;
          $penghargaan->jenis_penghargaan = $req['jenis'];
          $penghargaan->nama_penghargaan = $req['nama'];
          $penghargaan->pemberi_penghargaan = $req['pemberi'];
          $penghargaan->tanggal_penghargaan = $req['tanggal'];
          $penghargaan->status = 1;
          $penghargaan->created_at = now('Asia/Jakarta');
          $penghargaan->updated_at = null;

          if ($req['dokumen']) {  //simpan gambar baru
            $upload = $penghargaan->addMedia($req['dokumen'])
              ->toMediaCollection('dokumen penghargaan usaha');
          }
          $penghargaan->save();
        }
      }
      DB::commit();
      return response()->json([
        'success'     => true,
        'message'     => 'data penghargaan berhasil disimpan'
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'success'     => false,
        'message'     => 'data penghargaan gagal disimpan',
        'th' => $th
      ], 500);
    }
  }
  public function updateProfilUsahaById(Request $request, $id)
  {
    $usaha = ProfilUsaha::where('id', $id)->first();
    if(!empty($request->alamat_usaha['kabupaten']['nama'])){
      
      if($request->alamat_usaha['kabupaten']['nama'] == 'undefined'){
        return response()->json([
          'success' => false,
          'message'    => 'Alamat masih kosong',
          'code'    => 501
        ]);
        $kabupaten = $request->kabupaten;
      }else{
        $kabupaten = $request->alamat_usaha['kabupaten']['nama'];
      }      
    }else if($request->alamat_usaha['kabupaten'] ){
      $kabupaten = $request->alamat_usaha['kabupaten'];
    }else{
      $kabupaten = $request->kabupaten;
    }
    if(!empty($request->alamat_usaha['kecamatan']['nama'])){
      if($request->alamat_usaha['kecamatan']['nama'] == 'undefined'){
        $kecamatan = $request->kecamatan;
      }else{
        $kecamatan = $request->alamat_usaha['kecamatan']['nama'];
      }   
    }else if($request->alamat_usaha['kecamatan']){
      $kecamatan = $request->alamat_usaha['kecamatan'];
    }else{  
      $kecamatan = $request->kecamatan;    
    }

    if(!empty($request->alamat_usaha['kelurahan']['nama'])){
      if($request->alamat_usaha['kelurahan']['nama'] == 'undefined'){
        $kelurahan = $request->kelurahan;
      }else{
        $kelurahan = $request->alamat_usaha['kelurahan']['nama'];
      }     
    }else if($request->alamat_usaha['kelurahan']){
      $kelurahan = $request->alamat_usaha['kelurahan'];
    }else{
      $kelurahan = $request->kelurahan;
    }


    
    if ($request->katalog_produks[0]['foto_produk'][0]['file'] == null && 
    $request->katalog_produks[0]['foto_produk'][1]['file'] == null && 
    $request->katalog_produks[0]['foto_produk'][2]['file'] == null && 
    $request->katalog_produks[0]['foto_produk'][3]['file'] == null &&
    $request->katalog_produks[0]['foto_produk'][4]['file'] == null){
      return response()->json([
        'success' => false,
        'message'    => 'Wajib upload foto produk',
        'code'    => 501
      ]);
    }
    $request->merge([
      'user_id'                 => $usaha->user_id,
      'jenis_usaha'             => isset($request->jenis_usaha['jenis_usaha']) ? $request->jenis_usaha['jenis_usaha'] : $request->jenis_usaha,
      'status_badan_usaha'      => $request->status_badan_usaha,
      'nama_lengkap_perusahaan' => $request->nama_lengkap_perusahaan,
      'nama_komersil'           => $request->nama_komersil,
      'tempat_usaha'            => isset($request->tempat_usaha['nama']) ? $request->tempat_usaha['nama'] : $request->tempat_usaha,
      'provinsi'                => isset($request->alamat_usaha['provinsi']['nama']) ? $request->alamat_usaha['provinsi']['nama'] : $request->provinsi,
      'kabupaten'               => $kabupaten,
      'kecamatan'               => $kecamatan,
      'kelurahan'               => $kelurahan,
      'alamat_usaha'            => isset($request->alamat_usaha['alamat_usaha']) ? $request->alamat_usaha['alamat_usaha'] : $request->alamat_usaha,
      'no_rt'               => isset($request->alamat_usaha['no_rt']) ? $request->alamat_usaha['no_rt'] : $request->no_rt,
      'no_rw'               => isset($request->alamat_usaha['no_rw']) ? $request->alamat_usaha['no_rw'] : $request->no_rw,
      'id_jenis_usaha'          => $request->id_jenis_usaha,
      'kode_kbli'               => $request->kode_kbli,
    ]);
    try {
      DB::beginTransaction();

      $dataUsaha                          = $usaha;
      $dataUsaha->jenis_usaha             = $request->jenis_usaha;
      $dataUsaha->status_badan_usaha      = $request->status_badan_usaha;
      $dataUsaha->nama_lengkap_perusahaan = $request->nama_lengkap_perusahaan;
      $dataUsaha->nama_komersil           = $request->nama_komersil;
      $dataUsaha->nib                     = $request->nib;
      $dataUsaha->modal_usaha             = $request->modal_usaha;
      $dataUsaha->npwp                    = $request->npwp;
      $dataUsaha->mulai_beroperasi        = $request->mulai_beroperasi;
      $dataUsaha->tempat_usaha            = $request->tempat_usaha;
      $dataUsaha->alamat_usaha            = $request->alamat_usaha;
      $dataUsaha->provinsi                = is_array($request->provinsi) ? $request->provinsi['nama'] : $request->provinsi;
      $dataUsaha->kabupaten               = $request->kabupaten;
      $dataUsaha->kecamatan               = $request->kecamatan;
      $dataUsaha->kelurahan               = $request->kelurahan;
      $dataUsaha->no_rt                   = $request->no_rt;
      $dataUsaha->no_rw                   = $request->no_rw;
      $dataUsaha->geotagging              = $request->geotagging;
      $dataUsaha->email                   = $request->email;
      $dataUsaha->ponsel                  = $request->ponsel;
      $dataUsaha->website_utama           = $request->website_utama;
      $dataUsaha->verifikasi              = null;
      $dataUsaha->alamat_rumah            = $request->alamat_rumah;
      $dataUsaha->omset                   = $request->total_omset;
      $dataUsaha->tenaga_kerja            = $request->tenaga_kerja;
      $dataUsaha->operasional_usaha       = $request->operasional_usaha ?? '1';
      $dataUsaha->id_kbli                 = $request->id_jenis_usaha;
      $dataUsaha->kode_kbli               = $request->kode_kbli;

      $dataUsaha->save();

      // simpan alamat usaha online
      foreach ($request->websites as $website) {
        if ($website['jenis'] != null) {
          $mediaPemasaran = is_array($website['jenis']) ? $website['jenis']['nama'] : $website['jenis'];
          $checkAlamatUsahaOnline = AlamatUsahaOnline::where(['profil_usaha_id' => $dataUsaha->id, 'media_pemasaran' => $mediaPemasaran])->first();
          if($checkAlamatUsahaOnline) {
            $alamatUsahaOnline = $checkAlamatUsahaOnline;
          } else {
            $alamatUsahaOnline = new AlamatUsahaOnline();
          }
          $alamatUsahaOnline->profil_usaha_id = $dataUsaha->id;
          $alamatUsahaOnline->media_pemasaran = $mediaPemasaran;
          $alamatUsahaOnline->nama_usaha = $website['nama'];
          $alamatUsahaOnline->url = $website['url'];
          $alamatUsahaOnline->verifikasi = 0;
          $alamatUsahaOnline->created_at = now('Asia/Jakarta');
          $alamatUsahaOnline->updated_at = null;
          $alamatUsahaOnline->save();
        }
      }

      // simpan katalog usaha
      $katalogProduk = $request->katalog_produks;
      foreach ($katalogProduk as $row) {
        if ($row['nama_produk']) {
          // check exist produk usaha
          $produkUsaha = ProdukUsaha::where(['profil_usaha_id' => $dataUsaha->id, 'nama_produk' => $row['nama_produk']])
          ->with(['foto'])
          ->first();
          if ($produkUsaha) {
            $modelProdukUsaha = $produkUsaha;
            $modelProdukUsaha->updated_at = now('Asia/Jakarta');
          } else {
            $modelProdukUsaha = new ProdukUsaha();
            $modelProdukUsaha->profil_usaha_id = $dataUsaha->id;
            $modelProdukUsaha->nama_produk = $row['nama_produk'];
            $modelProdukUsaha->created_at = now('Asia/Jakarta');
          }

          $modelProdukUsaha->deskripsi = $row['deskripsi'];
          $modelProdukUsaha->harga_asli = $row['hargaAsli'];
          $modelProdukUsaha->harga_diskon = $row['diskon'] == "NaN" ? 0 : $row['diskon'];
          $modelProdukUsaha->diskon_persen = $row['diskonPersen'] == "NaN" ? 0 : $row['diskonPersen'];
          $modelProdukUsaha->diskon_is_manual = $row['diskonIsManual'];
          $modelProdukUsaha->status = 0;
          $modelProdukUsaha->save();


          // $produkUsahaSave = ProdukUsaha::insert($produkUsaha);
          if ($row['foto_produk'] && count($row['foto_produk']) > 0) {  //simpan gambar baru
            $dataFotoId = collect($modelProdukUsaha->foto)->pluck('id')->toArray();
            foreach ($row['foto_produk'] as $i => $file) {
              if(isset($file['id'])){
                //check file[id] string contains _
                if(str_contains($file['id'], '_')){
                  $fotoProdukUsaha = new FotoProdukUsaha();
                  if(isset($dataFotoId[$i]) && $dataFotoId[$i] !== null){
                    $fotoProdukUsaha = FotoProdukUsaha::where('id',$dataFotoId[$i])->first();
                  }else{
                    $fotoProdukUsaha = new FotoProdukUsaha();
                  }
                }else{
                  $fotoProdukUsaha = FotoProdukUsaha::where('id',$file['id'])->first();
                }
                $fotoProdukUsaha->produk_usaha_id = $modelProdukUsaha->id;
                $fotoProdukUsaha->verifikasi = 0;
                $fotoProdukUsaha->verif_by = null;
                if($file['file'] == null){
                  $fotoProdukUsaha->filename = null;
                }
                else if (is_string($file['file'])) {
                  $fileName = basename($file['file']);
                  $fotoProdukUsaha->filename = $fileName;
                } else {
                  $upload = $fotoProdukUsaha->addMedia($file['file'])
                  ->toMediaCollection('foto produk usaha katalog');
                  $fotoProdukUsaha->filename = $upload->file_name;
                }
                $fotoProdukUsaha->save();
              }
            }
          }
        }
      } //end foreach

      DB::commit();
      return response()->json([
        'status'     => true,
        'message'     => 'Berhasil mengubah profil usaha'
      ]);
    } catch (\Throwable $th) {
      DB::rollBack();
      return response()->json([
        'status'     => false,
        'message'     => $th->getMessage() . $th->getLine()
      ], 500);
    }
  }

  public function deleteProductUsahaById($id, $nama_produk){
    $produkUsaha = ProdukUsaha::where(['profil_usaha_id' => $id, 'nama_produk' => $nama_produk])->with(['foto'])->first();
    if($produkUsaha){
      $produkUsaha->delete();
      return response()->json([
        'status' => true,
        'message' => 'Berhasil Delete Product ',
      ]);
    }else{
      return response()->json([
        'status' => false,
      ]);
    }
    
  }
}
