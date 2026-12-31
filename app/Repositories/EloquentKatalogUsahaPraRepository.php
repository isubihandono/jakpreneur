<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\KatalogUsaha;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\KatalogUsahaPra;
use App\Repositories\Contracts\KatalogUsahaPraRepository;
use App\Repositories\Contracts\KatalogUsahaRepository;

/**
 * Class EloquentKatalogUsahaRepository.
 */
class EloquentKatalogUsahaPraRepository extends EloquentBaseRepository implements KatalogUsahaPraRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param KatalogUsahaPra                                              $katalog_usaha_pra
   */
  public function __construct(KatalogUsahaPra $katalog_usaha_pra)
  {
    parent::__construct($katalog_usaha_pra);
  }

  public function activate($id)
  {
    $katalog_usaha_pra = $this->model->find($id);
    return $katalog_usaha_pra ? $katalog_usaha_pra->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $katalog_usaha_pra = $this->model->find($id);
    return $katalog_usaha_pra ? $katalog_usaha_pra->update(['active', false]) : null;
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

        /** @var KatalogUsahaPra[] $katalog_usahas */
        $katalog_usahas = $query->get();

        foreach ($katalog_usahas as $katalog_usaha_pra) {
          $this->destroy($katalog_usaha_pra);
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

  // public function save(KatalogUsahaPra $katalog_usaha_pra, array $input, array $gambar_produk = null, UploadedFile $kartu_nama = null)
  // {
  //   DB::transaction(function () use ($katalog_usaha_pra, $input, $gambar_produk, $kartu_nama) {
  //     if (!$katalog_usaha_pra->save()) {
  //       throw new GeneralException('Simpan Katalog Usaha GAGAL!');
  //     }

  //     // Katalog Usaha image
  //     $currentGambar = $katalog_usaha_pra->gambar;
  //     // Delete current file if replaced or delete asking
  //     if ($currentGambar && count($currentGambar) > 0) {
  //       //cek jika ada gambar sebelumnya yg dihapus
  //       $gambar = isset($input['gambar']) ? collect($input['gambar'])->pluck('id')->toArray() : [];
  //       if (count($gambar) > 0) {
  //         $currentGambar->each(function ($g) use ($gambar) {
  //           if (!in_array($g->id, $gambar))  //jika tidak ada didaftar gambar yg disimpan maka hapus gambar tersebut
  //           {
  //             $g->delete();
  //           }
  //         });
  //       } else {  //hapus semua gambar sebelumnya
  //         $currentGambar->each(function ($g) {
  //           $g->delete();
  //         });
  //       }
  //     }

  //     if ($gambar_produk && count($gambar_produk) > 0) {  //simpan gambar baru
  //       foreach ($gambar_produk as $file) {
  //         $katalog_usaha_pra->addMedia($file)
  //           ->toMediaCollection('gambar produk');
  //       }
  //     }

  //     $currentKartu = $katalog_usaha_pra->getMedia('kartu nama')->first();
  //     // Delete current file if replaced or delete asking
  //     if ($currentKartu && $kartu_nama) {
  //       $currentKartu->delete();
  //     }

  //     if ($kartu_nama) {
  //       $katalog_usaha_pra->addMedia($kartu_nama)
  //         ->toMediaCollection('kartu nama');
  //     }
  //     return true;
  //   });

  //   return true;
  // }

  public function save(KatalogUsahaPra $katalog_usaha_pra, array $input, array $foto_produk = null)
  {
    DB::transaction(function () use ($katalog_usaha_pra, $input, $foto_produk) {
      if (!$katalog_usaha_pra->save()) {
        throw new GeneralException('Simpan Katalog Usaha GAGAL!');
      }

      // Katalog Usaha image
      $currentGambar = $katalog_usaha_pra->gambar;
      // Delete current file if replaced or delete asking
      if ($currentGambar && count($currentGambar) > 0) {
        //cek jika ada gambar sebelumnya yg dihapus
        $gambar = isset($input['foto_produk']) ? collect($input['foto_produk'])->pluck('id')->toArray() : [];

        if (count($gambar) > 0) {
          $currentGambar->each(function ($g) use ($gambar) {
            if (!in_array($g->id, $gambar)) { //jika tidak ada didaftar gambar yg disimpan maka hapus gambar tersebut
              $g->delete();
            }
          });
        }
      }

      if ($foto_produk && count($foto_produk) > 0) {  //simpan gambar baru
        foreach ($foto_produk as $file) {
          $katalog_usaha_pra->addMedia($file['file'])
            ->toMediaCollection('gambar produk');
        }
      }

      return true;
    });

    return true;
  }

  /**
   * @param KatalogUsahaPra $katalog_usaha_pra
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(KatalogUsahaPra $katalog_usaha_pra)
  {
    if (!$katalog_usaha_pra->delete()) {
      throw new GeneralException('Error Delete Katalog Usaha');
    }

    return true;
  }
}
