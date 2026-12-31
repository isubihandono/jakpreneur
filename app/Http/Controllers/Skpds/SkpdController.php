<?php

namespace App\Http\Controllers\Skpds;
use App\Models\Skpd;
use Illuminate\Http\Request;
use App\Http\Resources\V2SkpdResource;
use App\Http\Controllers\Controller;
use Auth;

class SkpdController extends Controller
{

    public function index(){
        $Skpd = Skpd::whereIn('id', [806, 799, 880, 908, 196, 901])->latest()->get();
        return V2SkpdResource::collection($Skpd);
    }

}
