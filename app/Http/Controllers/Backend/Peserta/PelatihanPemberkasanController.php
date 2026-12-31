<?php

namespace App\Http\Controllers\Backend\Peserta;

use Gate;
use Illuminate\Http\Request;
use App\Exceptions\GeneralException;
use App\Models\PelatihanPemberkasan;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\PelatihanPemberkasanRepository;

class PelatihanPemberkasanController extends BackendController
{

  protected $pelatihan_pemberkasan;

  public function __construct(PelatihanPemberkasanRepository $pelatihan_pemberkasan)
  {
    $this->pelatihan_pemberkasan = $pelatihan_pemberkasan;
  }

  public function show($pelatihan_pemberkasan)
  {
    $pelatihan_pemberkasan = PelatihanPemberkasan::findBySlug($pelatihan_pemberkasan);
    if (!$pelatihan_pemberkasan){
      throw new GeneralException('Pelatihan Pemberkasan yang anda maksud tidak ada!');
    }

    return response()->json($pelatihan_pemberkasan);
  }

  /**
   * Get a validator for an incoming registration request.
   *
   * @param array $data
   *
   * @return \Illuminate\Contracts\Validation\Validator
   */
  protected function validator(array $data)
  {
    return \Validator::make($data, [
      'peserta_pelatihan' => 'required',
      'dokumen_pemberkasan' => 'required',
      // 'file' => 'required',
    ]);
  }

  /**
   * @param User              $user
   * @param UpdateUserRequest $request
   *
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   *
   * @return mixed
   */
  public function store(Request $request)
  {
    $this->validator($request->all());  //this will throw error 422 if validation fail

    $request->merge([
      'peserta_pelatihan_id'=>$request->peserta_pelatihan['id'],
      'pelatihan_dokumen_id'=>$request->peserta_pelatihan['pelatihan']['dokumen']['id']
    ]);

    $pemberkasan = $this->pelatihan_pemberkasan->make(
      $request->only(
        'peserta_pelatihan_id',
        'pelatihan_dokumen_id'
      )
    );

    $saved = $this->pelatihan_pemberkasan->save($pemberkasan, $request->input(), $request->file('upload'));

    return $saved ? $this->redirectResponse($request, 'Upload Dokumen Pemberkasan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Upload Dokumen Pemberkasan GAGAL disimpan!');

  }

  public function update($pelatihan_pemberkasan, Request $request)
  {
    $this->validator($request->all());  //this will throw error 422 if validation fail
    $pelatihan_pemberkasan = PelatihanPemberkasan::findBySlug($pelatihan_pemberkasan);
    $pelatihan_pemberkasan->fill(
      $request->only(
        'peserta_pelatihan_id',
        'pelatihan_dokumen_id'
      )
    );

    $saved = $this->pelatihan_pemberkasan->save($pelatihan_pemberkasan, $request->input(), $request->file('upload'));

    return $saved ? $this->redirectResponse($request, 'Upload Dokumen Pemberkasan BERHASIL disimpan!')
      : $this->redirectResponse($request, 'Upload Dokumen Pemberkasan GAGAL disimpan!','error');

  }

  public function destroy($pelatihan_pemberkasan, Request $request)
  {
    // $this->authorize('Upload Dokumen Sendiri');
    $pelatihan_pemberkasan = PelatihanPemberkasan::findBySlug($pelatihan_pemberkasan);

    //@fix perlu dicek terlebih dahulu apakah berkas sudah diverifikasi atau divalidasi, jika sudah maka tidak boleh dihapus
    $deleted = $this->pelatihan_pemberkasan->destroy($pelatihan_pemberkasan);

    return $deleted ? $this->redirectResponse($request, 'Dokumen Pemberkasan Pelatihan BERHASIL dihapus!')
    : $this->redirectResponse($request, 'Dokumen Pemberkasan Pelatihan GAGAL dihapus!','error');
  }

}
