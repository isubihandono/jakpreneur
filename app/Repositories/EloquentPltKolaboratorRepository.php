<?php

namespace App\Repositories;

use DB, Gate;
use Illuminate\Http\UploadedFile;
use App\Models\PltKolaborator;
use App\Exceptions\GeneralException;
use App\Models\PltKolaboratorDetails;
use App\Repositories\Contracts\PltKolaboratorRepository;

/**
 * Class EloquentKolaboratorRepository.
 */
class EloquentPltKolaboratorRepository extends EloquentBaseRepository implements PltKolaboratorRepository
{
  /**
   * EloquentAcaraRepository constructor.
   *
   * @param PltKolaborator
   */
  public function __construct(PltKolaborator $item)
  {
    parent::__construct($item);
  }

  public function activate($id)
  {
    $item = $this->model->find($id);
    return $item ? $item->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $item = $this->model->find($id);
    return $item ? $item->update(['active', false]) : null;
  }

  /**
   * @param array $ids
   *
   * @return \Illuminate\Database\Eloquent\Builder
   */
  private function batchQuery(array $id)
  {
    $query = $this->query()->whereIn('id', $id);
    return $query;
  }

  /**
   * @param array $id
   *
   * @throws \Exception|\Throwable
   *
   * @return mixed
   */
  public function batchDestroy(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      /** @var PltKolaborator[] $items */
      $items = $query->get();

      foreach ($items as $item) {
        $this->destroy($item);
      }

      return true;
    });

    return true;
  }

  /**
   * @param array $id
   *
   * @throws \Throwable
   * @throws \Exception
   *
   * @return mixed
   */
  public function batchActivate(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      if (Gate::check('Manage Referensi SKPD')) {
        if ($query->update(['active' => true])) {
          return true;
        }
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $id)
  {
    DB::transaction(function () use ($id) {
      $query = $this->batchQuery($id);

      if (Gate::check('Manage Referensi SKPD')) {
        if ($query->update(['active' => false])) {
          return true;
        }
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function save(PltKolaborator $item, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($item, $input, $image) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      $posterImage = $item->getMedia('Poster Pelatihan Kolaborator')->first();

      $pelatihan_ksbb_detail = new PltKolaboratorDetails();
      $pelatihan_ksbb_detail = $pelatihan_ksbb_detail->create([
        'pelatihan_kolaborator_id' => $item->id,
        'phone' => $input['phone'],
        'url_address' => $input['url_address'],
        'nama_penanggung_jawab' => $input['nama_penanggung'],
        'pelaksanaan_pelatihan' => $input['pelaksanaan'],
      ]);

      if ($posterImage && ($image)) {
        $posterImage->delete();
      }

      if ($image) {
        $item->addMedia($image)
          ->toMediaCollection('Poster Pelatihan Kolaborator');
      }

      return true;
    });

    return true;
  }

  public function ubah(PltKolaborator $item, array $input, UploadedFile $image = null)
  {
    // $contact->fill($input);

    // if (!$this->save($contact, $input)) {
    //   throw new GeneralException('Error Edit Contact');
    // }

    // return $contact;

    DB::transaction(function () use ($item, $input, $image) {
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }

      $posterImage = $item->getMedia('Poster Pelatihan Kolaborator')->first();

      $pelatihan_ksbb_detail = PltKolaboratorDetails::where('pelatihan_kolaborator_id', $item->id)->update([
        'phone' => $input['phone'],
        'url_address' => $input['url_address'],
        'nama_penanggung_jawab' => $input['nama_penanggung'],
        'pelaksanaan_pelatihan' => $input['pelaksanaan'],
      ]);

      if ($posterImage && ($image || !$input['poster_image'])) {
        $posterImage->delete();
      }

      if ($image) {
        $item->addMedia($image)
          ->toMediaCollection('Poster Pelatihan Kolaborator');
      }

      return true;
    });

    return true;
  }


  public function saveKsbb(PltKolaborator $item, array $input)
  {
    DB::transaction(function () use ($item, $input) {
      $input = (object) $input;
      if (!$item->save()) {
        throw new GeneralException(__('exceptions.backend.items.save'));
      }
      $pelatihan_ksbb_detail = new PltKolaboratorDetails();
      $pelatihan_ksbb_detail = $pelatihan_ksbb_detail->create([
        'pelatihan_kolaborator_id' => $item->id,
        'id_pelatihan_ksbb' => $input->id_pelatihan_ksbb,
        'code' => $input->code,
        'type' => $input->type,
        'wilayah' => $input->wilayah,
        'location_detail' => $input->location_detail,
        'package_category' => $input->package_category,
        'package_content' => $input->package_content,
        'nama_penanggung_jawab' => $input->nama_penanggung_jawab,
        'email' => $input->email,
        'phone' => $input->phone,
        'instance' => $input->instance,
        'mitra_kolaborator' => $input->mitra_kolaborator,
        'pelaksanaan_pelatihan' => $input->pelaksanaan_pelatihan,
        'url_address' => $input->url_address,
        'status' => $input->status,
        'poster' => $input->poster,
        'document' => $input->document,
        'id_skpd' => $input->id_skpd,
        'ket_referensi' => $input->ket_referensi,
        'desc_pelatihan' => $input->desc_pelatihan,
        'create_pelatihan_at' => $input->create_pelatihan_at
      ]);

      return true;
    });

    return true;
  }

  /**
   * @param PltKolaborator $item
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PltKolaborator $item)
  {
    if (!$item->delete()) {
      throw new GeneralException('Error Delete Kolaborator');
    }

    return true;
  }
}
