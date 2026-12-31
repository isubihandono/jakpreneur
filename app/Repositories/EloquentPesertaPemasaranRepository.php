<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PesertaPemasaran;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\PesertaPemasaranRepository;

/**
 * Class EloquentPesertaPemasaranRepository.
 */
class EloquentPesertaPemasaranRepository extends EloquentBaseRepository implements PesertaPemasaranRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PesertaPemasaran                                              $pemasaran
   */
  public function __construct(PesertaPemasaran $pemasaran)
  {
    parent::__construct($pemasaran);
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $ids)
  {
    $query = $this->query()->whereIn('id', $ids);
    return $query;
  }

  /**
   * @param array $ids
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        /** @var PesertaPemasaran[] $pemasarans */
        $pemasarans = $query->get();

        foreach ($pemasarans as $pemasaran) {
          $this->destroy($pemasaran);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Activate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function save(PesertaPemasaran $pemasaran, array $input, array $foto = null)
  {
    DB::transaction(function () use ($pemasaran, $input, $foto) {
      if (!$pemasaran->save()) {
        throw new GeneralException('Simpan Pemasaran Usaha GAGAL!');
      }

      // Pemasaran Usaha image
      $currentGambar = $pemasaran->gambar;
      // Delete current file if replaced or delete asking
      if ($currentGambar && count($currentGambar) > 0) {
        //cek jika ada gambar sebelumnya yg dihapus
        $gambar = isset($input['gambar']) ? collect($input['gambar'])->pluck('id')->toArray() : [];
        if (count($gambar) > 0)
        {
          $currentGambar->each(function($g) use ($gambar){
            if (!in_array($g->id,$gambar))  //jika tidak ada didaftar gambar yg disimpan maka hapus gambar tersebut
            {
              $g->delete();
            }
          });  
        }else{  //hapus semua gambar sebelumnya
          $currentGambar->each(function($g){
            $g->delete();
          });
        }
      }

      if ($foto && count($foto) > 0) {  //simpan foto baru
        foreach ($foto as $file) {
          $pemasaran->addMedia($file)
            ->toMediaCollection('foto pemasaran');
        }
      }

      return true;
    });

    return true;
  }

  /**
   * @param PesertaPemasaran $pemasaran
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaPemasaran $pemasaran)
  {
    if (!$pemasaran->delete()) {
      throw new GeneralException('Error Delete Pemasaran Usaha');
    }

    return true;
  }

}
