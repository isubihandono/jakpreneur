<?php

namespace App\Http\Resources;

use App\Models\KriteriaKurasi;
use App\Models\KriteriaKurasiDetail;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Str;

class HistoryKurasiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
      $data = [
        'id' => $this->id,
        'slug_path' => $this->slug_path,
        'status' => $this->status,
        'nilai_akhir' => $this->nilai_akhir,
        'hasil_akhir' => $this->hasil_akhir,
        'tgl_kurasi' => $this->tgl_kurasi,
        'dikurasi_oleh' => $this->dikurasi_oleh,
        'is_pendamping' => $this->is_pendamping,
        'is_kecamatan' => $this->is_kecamatan,
        'is_kasudin' => $this->is_kasudin,
        'is_dinas' => $this->is_dinas,
        'status_kurasi' => $this->status_kurasi,
        'is_batal' => $this->is_batal,
        'catatan_batal_kurasi' => $this->catatan_batal_kurasi,
        'produk' => $this->produk ? new ProdukUsahaDetailResource($this->produk) : null,
      ];
      // $kriteria = explode(",", $this->kriteria_id);
      // $find = KriteriaKurasiDetail::whereIn('id', $kriteria)->first();
      // $data['nama_kriteria'] = $find ? Str::title($find->nama) : '-';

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

      $peserta = $this->pesertaKurasi;
      $data['peserta'] = $peserta->peserta ? [
        'nama' => $peserta->peserta->nama,
        'nik' => $peserta->peserta->nik,
        'jenis_kelamin' => $peserta->peserta->jenis_kelamin
      ] : null;
      if($peserta) {
        $mulai = Carbon::parse($peserta->kurasi->jadwal_pelaksanaan_mulai)->format('d M Y');
        $selesai = Carbon::parse($peserta->kurasi->jadwal_pelaksanaan_selesai)->format('d M Y');
        $data['kurasi'] = $peserta->kurasi ? [
          "nama_kurasi" => $peserta->kurasi->nama_kurasi,
          "penyelenggara" => $peserta->kurasi->nama_penyelenggara,
          "pelaksanaan" => "{$mulai} - {$selesai}",
        ] : null;
      }

     
      // $kriteria = $this->kriteria_id ? collect($this->kriteria_id)->first() : null;
      // $data['kriteria'] = $kriteria ? [
      //   'nama' => $kriteria['kriteria'],
      //   'is_food' => $kriteria['kategori'] === 'food',
      // ] : null;



      $data['penilaian'] = [
        'kualitas_produk' => $this->catatan_kualitas_produk,
        'penampilan_produk' => $this->catatan_penampilan_produk,
        'packaging_produk' => $this->catatan_packaging_produk,
        'bahan_baku' => $this->bahan_baku,
        'konsep_produk' => $this->konsep_produk,
        'catatan_khusus' => $this->catatan_khusus,
      ];

      // if($kriteria && $kriteria['kategori'] === 'food') {
      //   $data['penilaian']['rasa_produk'] = $this->catatan_rasa_produk;
      // }


      return $data;
    }
}
