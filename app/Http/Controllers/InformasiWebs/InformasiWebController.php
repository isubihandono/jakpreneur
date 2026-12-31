<?php

namespace App\Http\Controllers\InformasiWebs;
use App\Models\V2InformasiWeb;
use Illuminate\Http\Request;
use App\Http\Resources\InformasiWebResource;
use App\Http\Controllers\Controller;
use Auth;

class InformasiWebController extends Controller
{
    
    public function index(){
        $V2InformasiWeb = V2InformasiWeb::latest()->get();
        return InformasiWebResource::collection($V2InformasiWeb);
    }

    public function store(Request $request)
    {   
        // sleep(1);
        // $this->validate($request, [
        //    'user_id'=>['required'],
        //    'pemberi_informasi'=>['required'],
        //    'active'=>['required'],
        // ]);
        
        $V2InformasiWeb = V2InformasiWeb::create([
            'id' => request('id'),
            'user_id' => request('user_id'),
            'pemberi_informasi' => request('pemberi_informasi'),
            'active' => request('active'),
            'created_at' => request('published'),
            'updated_at' => request('update')
        ]);
        
       
        return response(['message'=>'Informasi Berhasil Dibuat', 'informasiweb'=>$V2InformasiWeb]);
    }
}
