<?php

namespace App\Http\Resources;

use App\Models\KriteriaKurasiDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;


class PesertaKurasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
    //  dd('PesertaKurasiResource');
      $kurator = auth()->user()->name;
      $ages = Carbon::parse($this->tgl_lahir)->age;
      $tgl_kurasi = Carbon::now()->format('d-m-Y');
      if($this->jenis_kelamin == '1'){
        $sex = 'Pria';
      }else{
        $sex = 'Wanita';
      }
      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'peserta_id' => $this->profil_id,
        'nik' => $this->nik,
        'email' => $this->email,
        'ponsel' => $this->ponsel,
        'nama' => $this->nama,
        'kelurahan' => !$this->ktp_jakarta ? ($this->ref_kelurahan()->first() ? $this->ref_kelurahan()->first()->nama : $this->kelurahan) : $this->kelurahan,
        'kecamatan' => !$this->ktp_jakarta ? ($this->ref_kecamatan()->first() ? $this->ref_kecamatan()->first()->nama : $this->kecamatan) : $this->kecamatan,
        'kabupaten' => !$this->ktp_jakarta ? ($this->ref_kabupaten()->first() ? $this->ref_kabupaten()->first()->nama : $this->kabupaten) : $this->kabupaten,
        'alamat' => $this->alamat,
        'active' => $this->active,
        'tgl_daftar' => $this->tgl_daftar,
        'peserta_kurasi_detail_id' => $this->kurasi_detail_id,
        'kriteria_id' => $this->kriteria_id,
        'status_produk_kurasi' => $this->status_kurasi,
        'nama_produk' => $this->nama_produk,
        'nilai_akhir' => $this->nilai_akhir,
       
      ];
      $data['slug_user'] = $this->peserta ? $this->peserta->user->slug_path : null;
      $data['slug_peserta'] = $this->peserta ? $this->peserta->slug_path : null;
      $data['produk_terkurasi'] = $this->terkurasi;
      $data['produk_diteruskan'] = $this->diteruskan;
      $data['status_keikutsertaan'] = $this->status_keikutsertaan;
      $data['age'] = $ages;
      $data['nama_kurator'] = $kurator;
      $data['tgl_kurasi'] = $tgl_kurasi;
      $data['sex'] = $sex;
      // $data['nilai_akhir'] = $nilai_akhir;
     
      $kriteria = explode(',', $this->kriteria_id);
      $cek = KriteriaKurasiDetail::select([
        'ref_kriteria_kurasi_detail.kriteria_id',
        'ref_kriteria_kurasi.nama'
      ])->join('ref_kriteria_kurasi','ref_kriteria_kurasi_detail.kriteria_id','=','ref_kriteria_kurasi.id')
      ->whereIn('ref_kriteria_kurasi_detail.id', $kriteria)
      ->groupBy(
        'ref_kriteria_kurasi.nama',
        'ref_kriteria_kurasi_detail.kriteria_id'
        
        )->get();
      $data['kategori_name'] = $cek;

      return $data;
    }
}
