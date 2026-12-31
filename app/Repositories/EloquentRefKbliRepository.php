<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Models\RefKbli;
use App\Repositories\Contracts\RefKbliRepository;
use Illuminate\Support\Facades\File;

/**
 * Class EloquentJenisUsahaRepository.
 */
class EloquentRefKbliRepository extends EloquentBaseRepository implements RefKbliRepository
{

  public function __construct(RefKbli $refKbli)
  {
    parent::__construct($refKbli);
  }

  public function activate($id)
  {
    $refKbli = $this->model->find($id);
    return $refKbli ? $refKbli->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $refKbli = $this->model->find($id);
    return $refKbli ? $refKbli->update(['active', false]) : null;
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


  public function batchDestroy(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $refKblis = $query->get();

      foreach ($refKblis as $refKbli) {
        $this->destroy($refKbli);
      }

      return true;
    });

    return true;
  }


  public function batchActivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => true]);
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      $rows = $query->get();

      foreach ($rows as $row) {
        $row->update(['active' => false]);
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }


  public function store(array $input)
  {
    $refKbli = $this->make($input);

    if (!$this->save($refKbli, $input)) {
      throw new GeneralException('Error Create KBLI!');
    }

    return $refKbli;
  }


  public function update(RefKbli $refKbli, array $input)
  {
    //query update
    $collect = collect($input)->fill('kategori', 'kode', 'digit', 'judul', 'deskripsi', 'updated_at');
    RefKbli::where('id', $refKbli->id)->update($collect);
    return true;
  }

  public function save(RefKbli $refKbli, array $input)
  {
    DB::transaction(function () use ($refKbli, $input) {
      if (!$refKbli->save()) {
        throw new GeneralException('Error Create KBLI!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param $refKbli
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(RefKbli $refKbli, array $input)
  {
    DB::transaction(function () use ($refKbli, $input) {
      //delete the refKbli with input post
      $refKbli->where('id', $input['refkbli'])->delete();
      return true;
    });

    return true;
  }
}
