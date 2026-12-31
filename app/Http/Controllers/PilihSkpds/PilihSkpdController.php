<?php

namespace App\Http\Controllers\PilihSkpds;
use App\Models\V2PilihSkpd;
use Illuminate\Http\Request;
use App\Http\Resources\PilihSkpdResource;
use App\Http\Controllers\Controller;
use Auth;

class PilihSkpdController extends Controller
{
    
    public function index(){
        $V2PilihSkpd = V2PilihSkpd::latest()->get();
        return PilihSkpdResource::collection($V2PilihSkpd);
    }

    public function store(Request $request)
    {   
        // sleep(1);
        // $this->validate($request, [
        //    'user_id'=>['required'],
        //    'pemberi_informasi'=>['required'],
        //    'active'=>['required'],
        // ]);
        
        $V2PilihSkpd = V2PilihSkpd::create([
            'id' => request('id'),
            'user_id' => request('user_id'),
            'skpd_id' => request('skpd_id'),
            'created_at' => request('published'),
            'updated_at' => request('update')
        ]);
        
       
        return response(['message'=>'Pilih SKPD Berhasil Dibuat', 'informasiweb'=>$V2PilihSkpd]);
    }

}
