<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\CabangBankDkiResource;
use App\Models\CabangDki;

class CabangBankDkiController extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(Request $request)
    {
        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diambil',
            'data' => CabangBankDkiResource::collection(
                CabangDki::all()
            )
        ]);
    }
}
