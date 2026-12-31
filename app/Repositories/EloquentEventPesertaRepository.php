<?php

namespace App\Repositories;

use Gate, DB;
use App\Models\Events;
use App\Models\EventIndikator;
use App\Models\EventStakeholder;
use App\Models\PesertaEvent;
use App\Models\ProfilPeserta;
use App\Exceptions\GeneralException;
use App\Http\Resources\EventsInfoResource;
use App\Repositories\Contracts\EventPesertaRepository;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

/**
 * Class EloquentEventPesertaRepository.
 */
class EloquentEventPesertaRepository extends EloquentBaseRepository implements EventPesertaRepository
{
  /**
   * EloquentEventPesertaRepository constructor.
   *
   * @param PesertaEvent                                              $event
   */
  public function __construct(PesertaEvent $event)
  {
    parent::__construct($event);
  }

  public function activate($id)
  {
    $event = $this->model->find($id);
    if ($event)
    {
      $event->update(['active', true]);
      $user = $event->user;
      if ($user) $user->update(['active', true]);
      return true;
    }
    return false;
    // return $event ? $event->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $event = $this->model->find($id);
    if ($event)
    {
      $event->update(['active', false]);
      $user = $event->user;
      if ($user) $user->update(['active', false]);
      return true;
    }
    return false;
    // return $event ? $event->update(['active', false]) : null;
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

      /** @var PesertaEvent[] $event */
      $event = $query->get();

      foreach ($event as $item) {
        $this->destroy($item);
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

      if ($query->update(['active' => true])) {
        return true;
      }

      throw new GeneralException('Batch Activate Error!');
    });
  }

  public function batchDeactivate(array $ids)
  {
    DB::transaction(function () use ($ids) {
      $query = $this->batchQuery($ids);

      if ($query->update(['active' => false])) {
        return true;
      }

      throw new GeneralException('Batch Deactivate Error!');
    });
  }

  public function savePKT(PesertaEvent $event_peserta, array $input)
  {
    $skpd = optional(auth()->user()->profil)->skpd;

    $skpd_pembina = $skpd->id;
    $event = Events::findBySlug($input['slug']);

    if($event->is_pendamping_event){
      $skpd_pembina = $input['skpd'];
    }

    // ===============================================
    //
    // DIHILANGKAN KARENA TIDAK MEMBACA STAKEHOLDER
    //
    // $event_stakeholder = EventStakeholder::where('event_id', $event->id)->where('stakeholder', $skpd_pembina)->first();
    // if($skpd->is_skpd && $event->is_pendamping_event){
    //   $stk = null;
    //   if($input['stakeholder_id']){
    //     $stk = $input['stakeholder_id'];
    //   }
    //   $count_peserta = $count_peserta->where('stakeholder_id', $stk);
    //   $event_stakeholder = EventStakeholder::where('id', $stk)->first();
    // }
    // else {
    //   $count_peserta = $count_peserta->where('stakeholder_id', $event_stakeholder->id);
    //   // $count_peserta = $count_peserta->where('skpd_pembina', $skpd->id);
    // }
    //
    // =================================================

    $count_peserta = PesertaEvent::where('event_id', $event->id)->where('is_validated', 1);

    $count_peserta = $count_peserta->count();
    // dd($count_peserta);
    $kuota = $event->jumlah_tenan;
    $peserta_input = count($input['peserta']);
    // $new_count = $peserta_input + $count_peserta;

    if(($count_peserta > $kuota)
    // || ($new_count > $kuota)
    // || ($peserta_input > $kuota)
    ){
      $res = (object) [
        'status' => '429',
        'message' => 'kuota tidak cukup'
      ];
      return $res;
    }
    $psrt = collect($input['peserta']);


    $psrt_id = $psrt->pluck('peserta_id');
    if($input['terdaftar_pkt']){
      $pesertas = ProfilPeserta::whereIn('id', $psrt_id);
      $pesertas = $pesertas->get()->toArray();
    }
    else {
      $pesertas = $input['peserta'];
    }

    $result = DB::transaction(function () use ($event_peserta, $event, $input, $pesertas, $psrt) {
      try {
        if(isset($pesertas)){
          foreach ($pesertas as $peserta) {
            $ppu = $psrt->where('peserta_id', $peserta['id'])->first();
            if($input['terdaftar_pkt']){
              $alamat_usaha = $peserta['profil_kelompok_sasaran'] ? $peserta['profil_kelompok_sasaran']['alamat_usaha'] : null;
              $nama_usaha = $peserta['profil_kelompok_sasaran'] ? $peserta['profil_kelompok_sasaran']['nama_usaha'] : null;
              $jenis_usaha = $peserta['profil_kelompok_sasaran'] ? $peserta['profil_kelompok_sasaran']['jenis_usaha_id'] : null;
              $skpd = $peserta['skpd_id'];
              $tgl_lahir = Carbon::parse($peserta['tgl_lahir'])->format('Y-m-d');
              $agama = $peserta['agama'];
              $status_kawin = $peserta['status_kawin'];
              $status_keluarga = $peserta['status_keluarga'];
              $pendidikan = $peserta['pendidikan'];
              $pekerjaan = $peserta['pekerjaan'];
            }
            else {
              $alamat_usaha = $peserta['alamat_usaha'];
              $nama_usaha = $peserta['nama_usaha'];
              $jenis_usaha = $peserta['jenis_usaha']['id'];
              $skpd = $peserta['skpd'];
              $tgl_lahir = Carbon::createFromFormat('d/m/Y', $peserta['tgl_lahir']);
              $agama = $peserta['agama_dsc'];
              $status_kawin = $peserta['status_kawin_dsc'];
              $status_keluarga = $peserta['status_keluarga_dsc'];
              $pendidikan = $peserta['pendidikan_dsc'];
              $pekerjaan = $peserta['pekerjaan_dsc'];
            }
              $new_input = array(
                'nik' => $peserta['nik'],
                'nama' => $peserta['nama'],
                'ponsel' => $peserta['ponsel'],
                'jenis_kelamin' => $peserta['jenis_kelamin'],
                'tempat_lahir' => $peserta['tempat_lahir'],
                'tgl_lahir' => $tgl_lahir,
                'agama' => $agama,
                'status_kawin' => $status_kawin,
                'status_keluarga' => $status_keluarga,
                'pendidikan' => $pendidikan,
                'pekerjaan' => $pekerjaan,
                'alamat' => $peserta['alamat'],
                'alamat_usaha' => $alamat_usaha,
                'nama_usaha' => $nama_usaha,
                'jenis_usaha' => $jenis_usaha,
                'skpd_pembina' => $skpd,
                'event_id' => $event->id,
                'terdaftar_pkt' => $input['terdaftar_pkt'],
                'profil_usaha_id' => $ppu['profil_usaha_id'],
                'created_by' => auth()->user()->username,
                // 'stakeholder_id' => $event_stakeholder->id
              );

              $event_peserta->firstOrCreate($new_input);
          }
        }
      } catch (\Exception $ex) {
        throw new GeneralException('Peserta Event tidak bisa disimpan!');

        return false;
      }

      return $input;
    });

    $data = (object) [
      'status' => 'success',
      'data' => $result
    ];
    return $data;
  }

  public function updatePKT(PesertaEvent $event, array $input)
  {
    $curEvent = $event->update($input);
    if ($curEvent) {
      $eIndikator = $event->eventIndikator()
                    ->find($event->eventIndikator->id)
                    ->update($input);
      if (!$eIndikator) {
        throw new GeneralException('Error Edit Event');
      }
    }
    if (!$curEvent) {
      throw new GeneralException('Error Edit Event');
    }

    return $curEvent;
  }

  /**
   * @param PesertaEvent $event
   *
   * @throws \Exception|\Throwable
   *
   * @return bool|null
   */
  public function destroy(PesertaEvent $event)
  {
    if (!$event->delete()) {
      throw new GeneralException('Error Delete Event');
    }

    return true;
  }

  public function validasi(PesertaEvent $peserta, $request)
  {
    $peserta = $peserta->update([
      'is_validated' => $request->is_validated,
      'catatan_validasi' => $request->catatan_validasi,
      'validated_by' => auth()->user()->profil_id
    ]);

    if (!$peserta) {
      throw new GeneralException('Gagal validasi peserta event');
    }
  }
}
