<?php

namespace App\Http\Controllers\Backend\Peserta;

use App\Models\Tahapan;
use App\Services\PtspApi;
use Illuminate\Http\Request;
use App\Models\ProfilPeserta;
use App\Models\JenisPerizinan;
use App\Models\PesertaTahapan;
use App\Models\PesertaPerizinan;
use App\Utils\RequestSearchQuery;
use App\Models\PesertaKelompokSasaran;
use App\Http\Resources\PesertaPerizinanResource;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PesertaTahapanRepository;
use App\Repositories\Contracts\PesertaPerizinanRepository;
use App\Models\V2\ProfilUsaha;

class PesertaPerizinanController extends BackendController
{
  /**
  * @var PesertaPerizinanRepository
  */
  protected $peserta_perizinan;
  protected $ptspApi;
  protected $peserta_tahapan;

  /**
  * Create a new controller instance.
  *
  * @param PesertaPerizinanRepository $peserta_perizinan
  */
  public function __construct(PesertaPerizinanRepository $peserta_perizinan, PtspApi $ptspApi,PesertaTahapanRepository $peserta_tahapan)
  {
    $this->peserta_perizinan = $peserta_perizinan;
    $this->ptspApi = $ptspApi;
    $this->peserta_tahapan = $peserta_tahapan;
  }

  public function index(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 10;
    $query = $this->peserta_perizinan->select(['id', 'nama', 'keterangan']);
    return $query->orderBy('created_at', 'desc')->limit($limit)->get();
  }

  public function listPerizinan($peserta_id, Request $request)
  {

    $profil = auth()->user()->profil;

    $idSaya = $profil->id;
    $search = $request->get('search');
    $page = $request->get('page');
    $perpage = $request->get('perPage', 9);
    $orderColumn = $request->get('column');
    $orderDirection = $request->get('direction', 'ASC');
    $out = PesertaPerizinan::with('jenisPerizinan')->select([
      'id',
      'peserta_id',
      'peserta_kelompok_sasaran_id',
      'jenis_perizinan_id',
      'nomor',
      \DB::raw("TO_CHAR(tanggal_sk, 'YYYY-MM-DD') as tanggal_sk"),
      'nama_usaha',
      'alamat_usaha',
      'jenis_usaha',
      'status', //menunggu: belum diverifikasi ke ptsp, terverifikasi, tidak valid
      'created_at',
      'updated_at',
      ])
      ->where("peserta_id", $idSaya)
      ->when($search, function ($query, $search) {
        return $query->where(function ($q) use ($search) {
          $q->whereRaw("UPPER(nama_usaha) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(alamat_usaha) like '%" . strtoupper($search) . "%'")
          ->orWhereRaw("UPPER(nomor) like '%" . strtoupper($search) . "%'");
        });
      });
      $request->merge(['req_peserta' => $idSaya]);

      $cache_key = PesertaPerizinan::CACHE_TAG . '-listptst-' . md5(json_encode($request->all()));
      $cache_time = config('cache.timeout', 60 * 24 * 7);
      $data = cache()->tags([PesertaPerizinan::CACHE_TAG . $request->peserta_id])->remember($cache_key, $cache_time, function () use ($page, $out, $perpage) {
        if (!$page) {
          return $out->get();
        }
        return $out->paginate($perpage);
      });

      return PesertaPerizinanResource::collection($data);
    }

    public function cekPerizinanPtsp(PesertaKelompokSasaran $pks)
    {
      $peserta = $pks->profilPeserta;
      if (!$peserta) return response()->json(['status' => false, 'message' => 'Peserta tersebut tidak ada!'], 504);
      $perizinan = $this->ptspApi->getPerijinanByNik($peserta->nik);
      if (!$perizinan['items']->isEmpty()) {
        foreach ($perizinan['items'] as $item) {
          $izin = (array)$item;
          $exist = PesertaPerizinan::where('peserta_id', $peserta->id)->where('nomor', $izin['sk'])->first();
          if ($exist) {
            [$hasChanged, $updateData] = $this->checkingDataChanges($item, $exist, $peserta->nik);
            if (!$hasChanged) continue;

            // update data
            $ret = $exist->update($updateData);
            continue;
          }

          // if ($exist) continue;
          $jenis = JenisPerizinan::where('kode', $izin['kode'])->first();
          $in = [
            'peserta_id' => $peserta->id,
            'peserta_kelompok_sasaran_id' => $pks->id,
            'jenis_perizinan_id' => $jenis ? $jenis->id : 1,
            'nama_usaha' => $izin['nama_usaha'],
            'alamat_usaha' => $izin['alamat_usaha'],
            'nomor' => $izin['sk'],
            'nik' => $peserta->nik,
            'keterangan' => $izin['keterangan'],
            'status' => 'terverifikasi', //karena via api maka sudah otomatis terverifikasi
            'tanggal_sk' => $izin['tanggal_sk'],
            'masa_berlaku' => $izin['masa_berlaku'],
            'lat' => $jenis->id == 1 ? $izin['lat'] : null,
            'long' => $jenis->id == 1 ? $izin['long'] : null,
            // 'no_permohonan'=>$izin['_key'],
            'jenis_usaha' => $izin['jenis_usaha'],
          ];
          $saved = PesertaPerizinan::create($in);
        }
        //tambahkan peserta tahapan perizinan
        $this->peserta_tahapan->inputTahapan(4, $peserta->id, $pks->id);
      }
      return response()->json(['status' => true, 'message' => 'Cek Perizinan PTSP telah selesai dilakukan.'], 200);
    }

    protected function checkingDataChanges($item, $izin, $nik = null)
    {
      $hasChanged = false;
      $updateData = [];
      $izinAsArray = $izin->toArray();

      $addons = ['status' => 'terverifikasi'];
      if ($nik) {
        $addons['nik'] = $nik;
      }
      $merged = array_merge($item, $addons);

      foreach ($merged as $key => $value) {
        if (
          array_key_exists($key, $izinAsArray)
          && $value != $izinAsArray[$key]
          ) {
            $hasChanged = true;
            if ($key == 'tanggal_sk') {
              if (substr($izinAsArray[$key], 0, 10) != $value) {
                $updateData[$key] = $value;
              }
            } else {
              $updateData[$key] = $value;
            }
          }
        }
        return [$hasChanged, $updateData];
      }

      public function getPerizinan($pks)
      {
        $pks = $pks ? PesertaKelompokSasaran::findBySlug($pks) : null;
        if (!$pks) {
          abort(403, 'Data Peserta yang anda maksud tidak ada!');
        }

        $q = $this->peserta_perizinan
        ->query()
        ->where('peserta_kelompok_sasaran_id', $pks->id);

        return response()->json($q->get(), 200, [], JSON_PRETTY_PRINT);
      }

      public function searchAll($pks = null, Request $request)
      {
        $query = $request->get('q');
        $cari = $this->peserta_perizinan
        ->select([
          'id',
          'peserta_id',
          'peserta_kelompok_sasaran_id',
          'jenis_perizinan_id',
          'nama_usaha',
          'alamat_usaha',
          'nomor',
          'nik',
          'keterangan',
          'created_at',
          'updated_at',
          ])
          ->where("nama_usaha", 'like', "%$query%");

          $pks = $pks ? PesertaKelompokSasaran::findBySlug($pks) : null;
          if ($pks) {
            $cari = $cari->where('peserta_kelompok_sasaran_id', $pks->id);
          }

          return [
            'items' => $cari->get(),
          ];
        }

        public function getPerijinanPtsp($pks)
        {
          $cari = $this->peserta_perizinan
          ->query()
          ->where("peserta_kelompok_sasaran_id", $pks);

          return $cari->get();
        }

        /**
        * Show the application dashboard.
        *
        * @param Request $request
        *
        * @throws \Exception
        *
        * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Symfony\Component\HttpFoundation\BinaryFileResponse
        */
        public function search($pks, Request $request)
        {
          $pks = PesertaKelompokSasaran::findBySlug($pks);
          if (!$pks) {
            throw new GeneralException('Parameter Peserta Kelompok Sasaran tidak ada/tidak ditemukan.');
          }

          $query = $this->peserta_perizinan
          ->query()
          ->where('peserta_id', auth()->user()->profil->id)
          ->where('peserta_kelompok_sasaran_id', $pks->id);

          $requestSearchQuery = new RequestSearchQuery($request, $query);

          if ($request->get('exportData')) {
            return $requestSearchQuery->export(
              [
                'nama_usaha',
                'alamat_usaha',
                'nomor',
                'keterangan',
              ],
              [
                'Nama Usaha',
                'Alamat Usaha',
                'Nomor Izin Usaha',
                'Keterangan',
              ],
              'peserta_perizinan'
            );
          }

          return $requestSearchQuery->result([
            'id',
            'peserta_id',
            'peserta_kelompok_sasaran_id',
            'jenis_perizinan_id',
            'nama_usaha',
            'alamat_usaha',
            'nomor',
            'nik',
            'keterangan',
            'created_at',
            'updated_at',
          ]);
        }

        /**
        * @param PesertaPerizinan $peserta_perizinan
        *
        * @return PesertaPerizinan
        */
        public function show($peserta_perizinan)
        {
          return PesertaPerizinan::findBySlug($peserta_perizinan);
        }

        /**
        * @param StorePesertaPerizinanRequest $request
        *
        * @return mixed
        */
        public function store(Request $request)
        {
          // $this->authorize('Cek Perizinan PTSP Sendiri');
          // if ($request->has('jenis_perizinan')) {
            //   $request->merge(['jenis_perizinan_id'=>$request->jenis_perizinan['id']]);
            // }
            $isNomorExist = $this->peserta_perizinan->where('nomor', $request->nomor)->count();
            if ($isNomorExist > 0) return $this->redirectResponse($request, 'Perizinan dengan tersebut sudah pernah ditambahkan', 'error');

            $peserta_perizinan = $this->peserta_perizinan->make(
              $request->only(
                'peserta_id',
                'peserta_kelompok_sasaran_id',
                'jenis_perizinan_id',
                'nama_usaha',
                'alamat_usaha',
                'nomor',
                'nik',
                'keterangan'
                )
              );

              $saved = $this->peserta_perizinan->save($peserta_perizinan, $request->input());

              return $saved ? $this->redirectResponse($request, 'Perizinan Usaha BERHASIL disimpan.')
              : $this->redirectResponse($request, 'Perizinan Usaha GAGAL disimpan.', 'error');
            }

            /**
            * @param PesertaPerizinan              $peserta_perizinan
            * @param UpdatePesertaPerizinanRequest $request
            *
            * @return mixed
            */
            public function update($peserta_perizinan, Request $request)
            {
              // $this->authorize('Cek Perizinan PTSP Sendiri');
              $peserta_perizinan = PesertaPerizinan::findBySlug($peserta_perizinan);
              $peserta_perizinan->fill(
                $request->only(
                  'jenis_perizinan_id',
                  'nama_usaha',
                  'alamat_usaha',
                  'nomor',
                  'nik',
                  'keterangan'
                  )
                );

                $saved = $this->peserta_perizinan->save($peserta_perizinan, $request->input());

                return $saved ? $this->redirectResponse($request, 'Perizinan Usaha BERHASIL disimpan.')
                : $this->redirectResponse($request, 'Perizinan Usaha GAGAL disimpan.', 'error');
              }

              /**
              * @param PesertaPerizinan    $peserta_perizinan
              * @param Request $request
              *
              * @return mixed
              */
              public function destroy($peserta_perizinan, Request $request)
              {
                // $this->authorize('Cek Perizinan PTSP Sendiri');
                $peserta_perizinan = PesertaPerizinan::findBySlug($peserta_perizinan);

                $this->peserta_perizinan->destroy($peserta_perizinan);

                return $this->redirectResponse($request, 'Perizinan Usaha telah dihapus!');
              }

              /**
              * @param \Illuminate\Http\Request $request
              *
              * @return array|\Illuminate\Http\RedirectResponse
              */
              public function batchAction(Request $request)
              {
                // $this->authorize('Cek Perizinan PTSP Sendiri');

                $action = $request->get('action');
                $ids = $request->get('ids');

                switch ($action) {
                  case 'destroy':
                    $this->peserta_perizinan->batchDestroy($ids);

                    return $this->redirectResponse($request, 'Perizinan Usaha terpilih telah dihapus!');
                    break;
                  }

                  return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
                }
              }
