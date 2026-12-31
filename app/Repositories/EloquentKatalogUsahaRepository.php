<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\KatalogUsaha;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\KatalogUsahaRepository;

/**
 * Class EloquentKatalogUsahaRepository.
 */
class EloquentKatalogUsahaRepository extends EloquentBaseRepository implements KatalogUsahaRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param KatalogUsaha                                              $katalog_usaha
   */
  public function __construct(KatalogUsaha $katalog_usaha)
  {
    parent::__construct($katalog_usaha);
  }

  public function activate($id)
  {
    $katalog_usaha = $this->model->find($id);
    return $katalog_usaha ? $katalog_usaha->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $katalog_usaha = $this->model->find($id);
    return $katalog_usaha ? $katalog_usaha->update(['active', false]) : null;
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

        /** @var KatalogUsaha[] $katalog_usahas */
        $katalog_usahas = $query->get();

        foreach ($katalog_usahas as $katalog_usaha) {
          $this->destroy($katalog_usaha);
        }

        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Activate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  /**
   * @param array $ids
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        $rows = $query->get();

        foreach ($rows as $row) {
          $row->update(['active' => true]);
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Activate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      try {
        $query = $this->batchQuery($ids);

        $rows = $query->get();

        foreach ($rows as $row) {
          $row->update(['active' => false]);
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Batch Deactivate Error! ' . $ex->getMessage());
      }
    });

    return true;
  }

  public function save(KatalogUsaha $katalog_usaha, array $input, array $gambar_produk = null, UploadedFile $kartu_nama = null)
  {
    DB::transaction(function () use ($katalog_usaha, $input, $gambar_produk, $kartu_nama) {
      if (!$katalog_usaha->save()) {
        throw new GeneralException('Simpan Katalog Usaha GAGAL!');
      }

      // Katalog Usaha image
      $currentGambar = $katalog_usaha->gambar;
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

      if ($gambar_produk && count($gambar_produk) > 0) {  //simpan gambar baru
        foreach ($gambar_produk as $file) {
          $katalog_usaha->addMedia($file)
            ->toMediaCollection('gambar produk');
        }
      }

      $currentKartu = $katalog_usaha->getMedia('kartu nama')->first();
      // Delete current file if replaced or delete asking
      if ($currentKartu && $kartu_nama) {
        $currentKartu->delete();
      }

      if ($kartu_nama)
      {
        $katalog_usaha->addMedia($kartu_nama)
        ->toMediaCollection('kartu nama');
      }
      return true;
    });

    return true;
  }

  public function saveV2(KatalogUsaha $katalog_usaha, array $input, array $foto_produk = null)
  {
    DB::transaction(function () use ($katalog_usaha, $input, $foto_produk) {
      if (!$katalog_usaha->save()) {
        throw new GeneralException('Simpan Katalog Usaha GAGAL!');
      }

      // Katalog Usaha image
      $currentGambar = $katalog_usaha->gambar;
      // Delete current file if replaced or delete asking
      if ($currentGambar && count($currentGambar) > 0) {
        //cek jika ada gambar sebelumnya yg dihapus
        $gambar = isset($input['foto_produk']) ? collect($input['foto_produk'])->pluck('id')->toArray() : [];

        if (count($gambar) > 0) {
          $currentGambar->each(function($g) use ($gambar){
            if (!in_array($g->id,$gambar)) { //jika tidak ada didaftar gambar yg disimpan maka hapus gambar tersebut
              $g->delete();
            }
          });
        }
      }

      if ($foto_produk && count($foto_produk) > 0) {  //simpan gambar baru
        foreach ($foto_produk as $file) {
          $katalog_usaha->addMedia($file['file'])
            ->toMediaCollection('gambar produk');
          }
        }

      return true;
    });

    return true;
  }

  /**
   * @param KatalogUsaha $katalog_usaha
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(KatalogUsaha $katalog_usaha)
  {
    if (!$katalog_usaha->delete()) {
      throw new GeneralException('Error Delete Katalog Usaha');
    }

    return true;
  }

  public function verify(KatalogUsaha $katalog_usaha)
  {
    DB::transaction(function () use ($katalog_usaha) {
      try {
        if (!$katalog_usaha->save()) {
          throw new GeneralException('Verifikasi Katalog Usaha gagal!');
        }
        return true;
      } catch (\Exception $ex) {
        throw new GeneralException('Verify Error! ' . $ex->getMessage());
      }
    });

    return true;
  }
}
