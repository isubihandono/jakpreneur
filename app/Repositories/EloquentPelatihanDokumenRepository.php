<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\PelatihanDokumen;
use App\Exceptions\GeneralException;
use App\Models\PelatihanDokumenCeklis;
use App\Repositories\Contracts\PelatihanDokumenRepository;

/**
 * Class EloquentPelatihanDokumenRepository.
 */
class EloquentPelatihanDokumenRepository extends EloquentBaseRepository implements PelatihanDokumenRepository
{
  /**
   * EloquentUserRepository constructor.
   *
   * @param PelatihanDokumen                                              $pelatihan_dokumen
   */
  public function __construct(PelatihanDokumen $pelatihan_dokumen)
  {
    parent::__construct($pelatihan_dokumen);
  }

  public function activate($id)
  {
    $pelatihan_dokumen = $this->model->find($id);
    return $pelatihan_dokumen ? $pelatihan_dokumen->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $pelatihan_dokumen = $this->model->find($id);
    return $pelatihan_dokumen ? $pelatihan_dokumen->update(['active', false]) : null;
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
      $query = $this->batchQuery($ids);

      $pelatihan_dokumens = $query->get();

      foreach ($pelatihan_dokumens as $pelatihan_dokumen) {
        $this->destroy($pelatihan_dokumen);
      }

      return true;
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
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if (Gate::check('Manage Referensi')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  /**
   * @param PelatihanDokumen  $pelatihan_dokumen
   * @param array $input
   *
   * @throws Exception
   * @throws \Exception|\Throwable
   *
   * @return \App\Models\PelatihanDokumen
   */
  public function save(PelatihanDokumen $pelatihan_dokumen, array $input)
  {
    DB::transaction(function () use ($pelatihan_dokumen, $input) {
      if (!$pelatihan_dokumen->save()) {
        return false;
      }

      if (isset($input['ceklis'])) {
        //check first if thereis removed or added
        $current = collect($pelatihan_dokumen->ceklis);
        $ceklis = collect($input['ceklis']);
        $ids = $ceklis->pluck('id')->toArray();
        $removed = $current->filter(function($item) use ($ids) {
          return !in_array($item->id,$ids);
        });
        $added = $ceklis->filter(function($item) {
          return empty($item['id']) && !empty($item['nama_dokumen']);
        });
        if ($removed->count() > 0)  //delete ceklis dok
        {
          try {
            $removed->each(function($item) {
              $item->delete();
            }); //potensi error saat hapus ceklis yg sudah digunakan
          } catch (\Exception $ex) {
            //ignore error on delete
          }
        }
        if ($ceklis->count() > 0)
        {
          $ceklis->each(function($item) use ($pelatihan_dokumen){
            if (!empty($item['id']))  //edit ceklis dok
            {
              $dok = PelatihanDokumenCeklis::find($item['id']);
              if ($dok) {
                $dok->fill($item);
                $dok->save();
              }
            }else if(!empty($item['nama_dokumen'])) //add ceklis dok
            {
              $pelatihan_dokumen->ceklis()->create($item);
            }
          });
        }
      }      
      return true;
    });

    return true;
  }

  /**
   * @param PelatihanDokumen $pelatihan_dokumen
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PelatihanDokumen $pelatihan_dokumen)
  {
    if (!$pelatihan_dokumen->delete()) {
      throw new GeneralException('Error Delete Pelatihan Dokumen');
    }

    return true;
  }

}
