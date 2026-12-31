<?php

namespace App\Repositories;

use DB, Gate;
use App\Exceptions\GeneralException;
use App\Models\V2\JenisUsahaKbli;
use App\Repositories\Contracts\KbliJenisUsahaRepository;

/**
 * Class EloquentJenisUsahaRepository.
 */
class EloquentKbliJenisUsahaRepository extends EloquentBaseRepository implements KbliJenisUsahaRepository
{

  public function __construct(JenisUsahaKbli $jenisUsahaKbli)
  {
    parent::__construct($jenisUsahaKbli);
  }

  public function store(array $input)
  {
    $jenisUsahaKbli = $this->make($input);

    if (!$this->save($jenisUsahaKbli, $input)) {
      throw new GeneralException('Error Create KBLI!');
    }

    return $jenisUsahaKbli;
  }


  public function update(JenisUsahaKbli $jenisUsahaKbli, array $input)
  {
    //query update
    $collect = collect($input)->fill('kategori', 'kode', 'digit', 'judul', 'deskripsi', 'updated_at');
    JenisUsahaKbli::where('id', $jenisUsahaKbli->id)->update($collect);
    return true;
  }

  public function save(JenisUsahaKbli $jenisUsahaKbli, array $input)
  {
    DB::transaction(function () use ($jenisUsahaKbli, $input) {
      if (!$jenisUsahaKbli->save()) {
        throw new GeneralException('Error Create KBLI!');
      }

      return true;
    });

    return true;
  }

  /**
   * @param $jenisUsahaKbli
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(JenisUsahaKbli $jenisUsahaKbli, array $input)
  {
    DB::transaction(function () use ($jenisUsahaKbli, $input) {
      //delete the refKbli with input post
      $jenisUsahaKbli->where('id', $input['refkbli'])->delete();
      return true;
    });

    return true;
  }
}
