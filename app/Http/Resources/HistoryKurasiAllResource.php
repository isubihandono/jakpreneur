<?php

namespace App\Http\Resources;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Resources\Json\JsonResource;

class HistoryKurasiAllResource extends JsonResource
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
        'produk' => $this->produk ? new ProdukUsahaDetailResource($this->produk) : null,
      ];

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

      $kriteria = $this->kriteria_quest ? collect($this->kriteria_quest)->first() : null;
      $data['kriteria'] = $kriteria ? [
        'nama' => $kriteria['kriteria'],
        'is_food' => $kriteria['kategori'] === 'food',
      ] : null;

      $data['penilaian'] = [
        'kualitas_produk' => $this->kualitas_produk,
        'catatan_kualitas_produk' => $this->catatan_kualitas_produk,
        'rasa_produk' => $this->rasa_produk,
        'catatan_rasa_produk' => $this->catatan_rasa_produk,
        'kepemilikan_dapur' => $this->kepemilikan_dapur,
        'penampilan_produk' => $this->penampilan_produk,
        'catatan_penampilan_produk' => $this->catatan_penampilan_produk,
        'packaging' => $this->packaging,
        'catatan_packaging_produk' => $this->catatan_packaging_produk,
        'bahan_baku' => $this->bahan_baku,
        'ramah_lingkungan' => $this->ramah_lingkungan,
        'konsep_produk' => $this->konsep_produk,
        'kontinuitas_produksi' => $this->kontinuitas_produksi,
        'memiliki_qris' => $this->memiliki_qris,
        'legalitas_usaha' => str_replace(';', ', ' ,$this->legalitas_usaha),
        'branding_storage_pemasaran' => str_replace(';', ', ', $this->branding_storage_pemasaran),
        'aktivitas_medsos' => $this->aktivitas_medsos,
        'pernah_jumat_beli_lokal' => $this->pernah_jumat_beli_lokal,
        // 'acara_tersebut' => $this->acara_tersebut,
        'catatan_khusus' => $this->catatan_khusus,
        'tgl_kurasi' => $this->tgl_kurasi,
        'catatan_kurasi' => $this->catatan_kurasi,
        // 'dikurasi_oleh' => $this->dikurasi_oleh,
        'nilai_wawancara' => $this->nilai_wawancara,
        'nilai_akhir' => $this->nilai_akhir,
      ];

      if($kriteria && $kriteria['kategori'] === 'food') {
        $data['penilaian']['rasa_produk'] = $this->catatan_rasa_produk;
      }


      return $data;
    }
}
