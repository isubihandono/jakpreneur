<?php

namespace App\Http\Controllers\GaleriJenisUsahas;
use App\Models\{V2GaleriJenisUsaha, V2JenisUsaha};
use Illuminate\Http\Request;
use App\Http\Resources\GaleriJenisUsahaResource;
use App\Http\Controllers\Controller;
use Auth;

class GaleriJenisUsahaController extends Controller
{
    
    public function index(){
        $V2GaleriJenisUsaha = V2GaleriJenisUsaha::with('V2JenisUsaha')->latest()->get();
        return GaleriJenisUsahaResource::collection($V2GaleriJenisUsaha);
    }

    public function store(Request $request)
    {   
        // sleep(1);
        // $this->validate($request, [
        //    'user_id'=>['required'],
        //    'pemberi_informasi'=>['required'],
        //    'active'=>['required'],
        // ]);
        if($request->upload_image){

            $name_image = time().'.' . explode('/', explode(':', substr($request->upload_image, 0, strpos($request->upload_image, ';')))[1])[1];
            \Image::make($request->upload_image)->save(public_path('images/galeri-jenisusaha/').$name_image);
            $request->merge(['avatar' => $name_image]);
           
        }

        $V2GaleriJenisUsaha = new V2GaleriJenisUsaha;
        $V2GaleriJenisUsaha->jenis_usaha_id   = $request->jenis_usaha_id;
        $V2GaleriJenisUsaha->upload_image   = $name_image;
        $V2GaleriJenisUsaha->save();
        
        return response()->json([
            'message'       => 'Data berhasil dimasukkan',
            'V2GaleriJenisUsaha' => $V2GaleriJenisUsaha,

        ]);
    }
    

}
