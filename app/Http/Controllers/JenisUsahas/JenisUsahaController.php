<?php

namespace App\Http\Controllers\JenisUsahas;
use App\Models\V2JenisUsaha;
// use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Resources\JenisUsahaResource;
use App\Http\Resources\RoleResource;
use App\Http\Controllers\Controller;
use Auth;

class JenisUsahaController extends Controller
{

    public function index(Request $request){
        $V2JenisUsaha = V2JenisUsaha::latest()->get();
        return JenisUsahaResource::collection($V2JenisUsaha);
    }

    public function search(Request $request){;
        $V2JenisUsaha = V2JenisUsaha::where('name', 'LIKE','%'.$request->keyword.'%')->get();
        // return JenisUsahaResource::collection($V2JenisUsaha);
        return response()->json($V2JenisUsaha);
    }
}
