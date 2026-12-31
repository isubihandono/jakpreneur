<?php

namespace App\Http\Resources;

use App\Models\GeneralReferensi;
use Illuminate\Http\Resources\Json\JsonResource;

class PesertaKurasiDetailResource extends JsonResource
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
        // 'peserta_kurasi_id' => $this->peserta_kurasi_id,
        // 'produk_id' => $this->produk_id,
        'produk' => $this->produk ? new ProdukUsahaDetailResource($this->produk) : null,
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
        'legalitas_usaha' => explode(';', $this->legalitas_usaha),
        'branding_storage_pemasaran' => explode(';',$this->branding_storage_pemasaran),
        'aktivitas_medsos' => $this->aktivitas_medsos,
        'pernah_jumat_beli_lokal' => $this->pernah_jumat_beli_lokal,
        'acara_tersebut' => $this->acara_tersebut,
        'catatan_khusus' => $this->catatan_khusus,
        'status_kurasi' => $this->status_kurasi,
        'tgl_kurasi' => $this->tgl_kurasi,
        'catatan_kurasi' => $this->catatan_kurasi,
        'dikurasi_oleh' => $this->dikurasi_oleh,
        'nilai_wawancara' => $this->nilai_wawancara,
        'nilai_akhir' => $this->nilai_akhir,
       
        'kriteria_quest' => $this->kriteria_quest,
        'diajukan_sendiri' => $this->diajukan_sendiri,
        'foto_produk' => $this->images,
        'ikut_event' => $this->ikut_event,
        'is_pendamping' => $this->is_pendamping,
        'is_kecamatan' => $this->is_kecamatan,
        'is_kasudin' => $this->is_kasudin,
        'is_dinas' => $this->is_dinas
      ];

      $refStatus = GeneralReferensi::where('jenis_referensi', 20)->where('code', $this->status_kurasi)->first();
      $data['status_kurasi_txt'] = $refStatus ? $refStatus->nama : null;
   
      return $data;
    }
}
