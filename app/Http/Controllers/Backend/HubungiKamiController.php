<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use App\Http\Controllers\Controller;
use App\Models\HubungiKami;
use App\Http\Resources\HubungiKamiListResource;
use App\Repositories\Contracts\HubungiKamiRepository;
use App\Utils\RequestSearchQuery;
use App\Utils\RequestSearchQueryOracle;

class HubungiKamiController extends Controller
{
    protected $hubungikami;

    public function __construct(HubungiKamiRepository $HubungiKami){
        $this->hubungikami = $HubungiKami;
    }

    public function index(Request $request){
        if ($request->q) {
            $data = $this->hubungikami->select([
                'id',
                'nama',
                'ponsel',
                'jenis_usaha',
                'deskripsi_jenis_usaha',
                'status',
                'created_at',
                'active'
                ])->actives()
                ->where('nama','like', '%' . $request->q . '%')
                ->orWhere('ponsel','like', '%' . $request->q . '%')
                ->orWhere('jenis_usaha','like', '%' . $request->q . '%')
                ->groupBy([
                    'id',
                    'nama',
                    'ponsel',
                    'jenis_usaha',
                    'deskripsi_jenis_usaha',
                    'status',
                    'created_at',
                    'active'
                ])->get();
            return $data;
        }

        return $this->hubungikami->select([
            'id',
            'nama',
            'ponsel',
            'jenis_usaha',
            'deskripsi_jenis_usaha',
            'status',
            'created_at',
            'active'
            ])->actives()->get();
    }

    public function searchB(Request $request)
    {
        $query = $this->hubungikami->query();

        $requestSearchQuery = new RequestSearchQuery($request, $query);

        if($request->get('exportData')) {
            $mapping = $query->get()->map(function ($row) {
                return [
                    'Nama Lengkap'              => $row->nama,
                    'Ponsel'                    => $row->ponsel,
                    'Jenis Usaha'               => $row->jenis_usaha,
                    'Deskripsi'                 => $row->deskripsi_jenis_usaha,
                    'Tanggal Didaftarkan'       => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') : '',
                    'Deskripsi Penyelesaian'    => $row->deskripsi_penyelesaian,
                    'Status'                    => $row->status,
                    'Aktif'                     => $row->active
                ];
            });

            $requestSearchQuery = new RequestSearchQuery($request, $query, [
                'contact_us.id',
                'contact_us.nama',
                'contact_us.ponsel',
                'contact_us.jenis_usaha',
                'contact_us.deskripsi_jenis_usaha',
                'contact_us.status',
                'contact_us.created_at',
                'contact_us.active'
            ]);

            return $requestSearchQuery->fastExport($mapping, 'HubungiKami');
        }

        return $requestSearchQuery->result([
            'id',
            'nama',
            'ponsel',
            'jenis_usaha',
            'deskripsi_jenis_usaha',
            'status',
            'created_at',
            'active'
        ]);
    }

    public function search(Request $request)
    {
        if ($request->has('column') && $request->column == 'created_at') {
            $request->merge(['column' => 'contact_us.created_at']);
        }

        $query = $this->hubungikami->select([
            'contact_us.id',
            'contact_us.nama',
            'contact_us.ponsel',
            'contact_us.jenis_usaha',
            'contact_us.deskripsi_jenis_usaha',
            'contact_us.status',
            'contact_us.created_at',
            'contact_us.active'
        ])->groupBy([
            'contact_us.id',
            'contact_us.nama',
            'contact_us.ponsel',
            'contact_us.jenis_usaha',
            'contact_us.deskripsi_jenis_usaha',
            'contact_us.status',
            'contact_us.created_at',
            'contact_us.active'
        ]);


        if($request->get('exportData')) {
            $mapping = $query->get()->map(function ($row) {
                return [
                    'Nama Lengkap'              => $row->nama,
                    'Ponsel'                    => $row->ponsel,
                    'Jenis Usaha'               => $row->jenis_usaha,
                    'Deskripsi'                 => $row->deskripsi_jenis_usaha,
                    'Tanggal Didaftarkan'       => $row->created_at ? \Carbon\Carbon::parse($row->created_at)->format('d-m-Y') : '',
                    'Deskripsi Penyelesaian'    => $row->deskripsi_penyelesaian,
                    'Status'                    => $row->status,
                    'Aktif'                     => $row->active
                ];
            });

            $requestSearchQuery = new RequestSearchQuery($request, $query, [
                'contact_us.id',
                'contact_us.nama',
                'contact_us.ponsel',
                'contact_us.jenis_usaha',
                'contact_us.deskripsi_jenis_usaha',
                'contact_us.status',
                'contact_us.created_at',
                'contact_us.active'
            ]);

            return $requestSearchQuery->fastExport($mapping, 'HubungiKami');
        }

        $cache_key = HubungiKami::CACHE_TAG . md5(json_encode($request->all()));
        $cache_time = config('cache.timeout', 0 * 0 * 0);
        $data = cache()->tags([HubungiKami::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request, $query) {
            $requestSearchQuery = new RequestSearchQuery($request, $query, [
                'contact_us.id',
                'contact_us.nama',
                'contact_us.ponsel',
                'contact_us.jenis_usaha',
                'contact_us.deskripsi_jenis_usaha',
                'contact_us.status',
                'contact_us.created_at',
                'contact_us.active'
            ]);
            $result = $requestSearchQuery->result([
                'contact_us.id',
                'contact_us.nama',
                'contact_us.ponsel',
                'contact_us.jenis_usaha',
                'contact_us.deskripsi_jenis_usaha',
                'contact_us.status',
                'contact_us.created_at',
                'contact_us.active'
            ]);
            return HubungiKamiListResource::collection($result);
        });

        return $data;
    }
    public function proses($slug)
    {
        $data = HubungiKami::where('id', HubungiKami::findBySlug($slug)->id)->first();
        $data->status       = 'proses';
        $data->updated_by   = (auth()->user()) ? auth()->user()->id : "SYSTEM";
        $data->save();

        return response()->json([
            'success' => true,
            'message' => 'Data Update to Process!'
        ]);
    }

    public function finish($slug)
    {
        $data = HubungiKami::where('id', HubungiKami::findBySlug($slug)->id)->first();
        $data->status       = 'selesai';
        $data->updated_by   = (auth()->user()) ? auth()->user()->id : "SYSTEM";
        $data->save();

        \Artisan::call("cache:clear");

        return response()->json([
            'success' => true,
            'message' => 'Data Finish!'
        ]);
    }

    public function show($slug)
    {
        $find = HubungiKami::findBySlug($slug);
        return HubungiKami::where('id', $find->id)->first();
    }

    public function store(Request $request)
    {
        $request->merge([
            'nama'          => strtoupper($request->nama),
            'kabupaten'     => $request->kabupaten['nama'],
            'kecamatan'     => $request->kecamatan['nama'],
            'status'        => 'open',
            'active'        => true
        ]);

        $this->hubungikami->store($request->input());

        return response()->json([
            'success' => true,
            'message' => 'Data Successfully Insert'
        ]);
    }


    public function updateData ($data, Request $request)
    {
        $this->authorize('Manage Content');

        $data = HubungiKami::where('id', HubungiKami::findBySlug($data)->id)->first();
        $data->deskripsi_penyelesaian       = $request->deskripsi_penyelesaian;
        $data->updated_by                   = (auth()->user()) ? auth()->user()->id : "SYSTEM";
        $data->save();

        return response()->json([
            'success' => true,
            'message' => 'Data Successfully Updated!'
        ]);
    }
}
