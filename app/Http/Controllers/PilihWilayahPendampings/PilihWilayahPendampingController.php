<?php

namespace App\Http\Controllers\PilihWilayahPendampings;
use App\Models\V2PilihWilayahPendamping;
use Illuminate\Http\Request;
use App\Http\Resources\PilihWilayahPendampingResource;
use App\Http\Controllers\Controller;
use Auth;

class PilihWilayahPendampingController extends Controller
{

    public function index(){
        $V2PilihWilayahPendamping = V2PilihWilayahPendamping::latest()->get();
        return PilihWilayahPendampingResource::collection($V2PilihWilayahPendamping);
    }

    public function store(Request $request)
    {
        $V2PilihWilayahPendamping = V2PilihWilayahPendamping::create([
            'id' => request('id'),
            'user_id' => request('user_id'),
            'kabupaten_id' => request('kabupaten_id'),
            'kecamatan_id' => request('kecamatan_id'),
            'created_at' => request('published'),
            'updated_at' => request('update')
        ]);


        return response(['message'=>'Informasi Berhasil Dibuat', 'informasiweb'=>$V2PilihWilayahPendamping]);
    }

    public function show(Request $request)
    {
      $data = V2PilihWilayahPendamping::where('user_id', $request->user_id)->first();
      return $data;
    }

}
