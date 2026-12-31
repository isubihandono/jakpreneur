<?php

namespace App\Http\Controllers\Backend\Event;

use App\Models\Events;
use App\Models\EventStakeholder;
use App\Models\EventPesertaIndikator;
use App\Models\PesertaEvent;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Backend\BackendController;
use App\Http\Resources\EventPesertaIndikatorResource;
use App\Utils\RequestSearchQuery;
use App\Repositories\Contracts\EventPesertaIndikatorRepository;

class EventPesertaIndikatorController extends BackendController
{
  /**
   * @var EventPesertaIndikatorRepository
   */
  protected $repo;

  /**
   * Create a new controller instance.
   *
   * @param EventPesertaIndikatorRepository $repo
   */
  public function __construct(EventPesertaIndikatorRepository $repo)
  {
    $this->repo = $repo;
  }

  public function inputPesertaIndikator(Request $request)
  {
    try {
      $in = [
        'tgl_trx_omset' => $request->tgl_trx_omset,
        'peserta_event_id' => $request->peserta_event_id,
        'omset' => $request->omset,
        'jumlah_transaksi' => $request->jumlah_transaksi,
        'created_by' => auth()->user()->id,
        'is_validated' => null,
      ];
      $data = EventPesertaIndikator::create($in);
      // $data = EventPesertaIndikator::where('peserta_event_id',$request->peserta_event_id)->first();
      // if ($data) { //edit
      //   dd($data);
      //   $data->tgl_trx_omset = $request->tgl_trx_omset;
      //   $data->omset = $request->omset;
      //   $data->jumlah_transaksi = $request->jumlah_transaksi;
      //   $data->updated_by = auth()->user()->id;
      //   $data->save();
      // } else {  //add
      //   $data = EventPesertaIndikator::create($in);
      // }
    } catch (\Exception $e) {
      return response()->json(['status' => false, 'message' => 'Input data event peserta indikator GAGAL disimpan! ' . $e->getMessage()], 504);
    }


    return $data ? response()->json(['status' => true, 'data' => new EventPesertaIndikatorResource($data), 'message' => 'Input data event peserta indikator BERHASIL disimpan!'], 200)
      : response()->json(['status' => false, 'message' => 'Input data event peserta indikator GAGAL disimpan!'], 504);
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */
  public function create()
  {
    //
  }

  public function searchPeserta(Request $request) //Daftar Peserta di pendamping / admin skpd
  {
    $skpd = optional(auth()->user()->profil)->skpd;

    if (empty(optional($skpd)->kode)) return $this->redirectResponse($request, 'Anda tidak mempunyai SKPD. Hanya admin SKPD yang dapat membuat event!', 'error');
    $profil_id = auth()->user()->profil_id;

    if ($request->has('column') && $request->column == 'created_at') {
      $request->merge(['column' => 'peserta_events.created_at']);
    }

    if ($request->has('column') && $request->column == 'nama_skpd') {
      $request->merge(['column' => 'ref_skpd.nama']);
    }

    $event = Events::findBySlug($request->slug);

    // $cek_pendamping = Events::whereIn('pendamping', [$profil_id])->first();
    $now = date('Y-m-d');
    $query = PesertaEvent::query()->with('skpd')
      ->join('event_stakeholder', 'event_stakeholder.event_id', '=', 'peserta_events.event_id')
      ->where('peserta_events.event_id', $event->id);

    // if(!$cek_pendamping){
    // if(auth()->user()->is_pendamping){
    //   $query = $query->where('peserta_events.skpd_pembina', $skpd->id);
    // }
    // }

    if (auth()->user()->is_admin_skpd) {
      $query = $query->where('event_stakeholder.is_confirmed', 1);
    }
    // dd($query->first());

    // $query = $query->groupBy('peserta_events.id');

    $requestSearchQuery = new RequestSearchQuery($request, $query, [
      'peserta_events.nik',
      'peserta_events.nama',
      'peserta_events.ponsel'
    ]);

    return $requestSearchQuery->result([
      'peserta_events.*',
    ]);
  }

  /**
   * Store a newly created resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @return \Illuminate\Http\Response
   */
  public function store(Request $request)
  {
    $this->authorize('Manage Event Pendamping');
    $skpd = optional(auth()->user()->profil)->skpd;

    $record = $this->repo->make(
      $request->only(
        'peserta_event_id',
        'omset',
        'jumlah_transaksi',
        'tgl_trx_omset',
        'created_by'
      )
    );

    $result = $this->repo->save($record, $request->input());

    return $this->redirectResponse($request, 'Peserta Indikator berhasil diinput.', 'success', $result);
  }

  /**
   * Display the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function show($id)
  {
    //
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function edit($id)
  {
    //
  }

  /**
   * Update the specified resource in storage.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function update($indikator, Request $request)
  {
    $this->authorize('Manage Event Pendamping');
    $peserta_indikator = EventPesertaIndikator::findBySlug($indikator);
    $result = $this->repo->update($peserta_indikator, $request->input());

    return $this->redirectResponse($request, 'Event Peserta Indikator berhasil diubah.', 'success', $result);
  }

  public function updateInputIndikator($event_peserta_indikators, Request $request)
  {
    // $this->authorize('Manage Event Pendamping');
    $peserta_indikator = EventPesertaIndikator::findBySlug($event_peserta_indikators);
    $result = $this->repo->update($peserta_indikator, $request->input());

    return $this->redirectResponse($request, 'Event Peserta Indikator berhasil diubah.', 'success', $result);
  }

  public function validasi(Request $request)
  {
    $this->authorize('Manage Event Kasatpel');
    // $peserta = PesertaEvent::findBySlug($request->slug);
    $indikators = EventPesertaIndikator::findBySlug($request->slug);
    $indikator = EventPesertaIndikator::where('id', $indikators->id)->first();
    // dd($indikator);

    try {
      $this->repo->validasi($indikator, $request);
    } catch (\Exception $ex) {
      return $this->redirectResponse($request, 'Validasi peserta gagal!', 'error');
    }

    return $this->redirectResponse($request, 'Peserta Event di validasi!');
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  int  $id
   * @return \Illuminate\Http\Response
   */
  public function destroy($indikator, Request $request)
  {
    //
  }

  public function getOmsetPeserta($id){
    $detail = EventPesertaIndikator::where('peserta_event_id', $id)->get();

    return response()->json([
      'success' => true,
      'data'    => $detail
    ]);

  }

  public function editIndikatorPeserta($id, Request $request){
    $edit = EventPesertaIndikator::where('id', $id)->first();
    $edit->omset = $request->omset;
    $edit->jumlah_transaksi = $request->jumlah_transaksi;
    $edit->update();

    $hasil = [
      'status' => 'success',
      'message' => 'Berhasil Update Omset Peserta Indikator'
    ];
    return $hasil;
  }
}
