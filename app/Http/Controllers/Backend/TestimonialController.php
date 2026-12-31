<?php

namespace App\Http\Controllers\Backend;

use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use App\Http\Controllers\Backend\BackendController;
use App\Repositories\Contracts\TestimonialRepository;

class TestimonialController extends BackendController
{
  /**
   * @var TestimonialRepository
   */
  protected $testimonial;

  public function __construct(TestimonialRepository $testimonial)
  {
    $this->testimonial = $testimonial;
  }

  public function search(Request $request)
  {
    $query = $this->testimonial->query();

    $requestSearchQuery = new RequestSearchQuery($request, $query);

    return $requestSearchQuery->result([
      'id',
      'title',
      'desc',
      'nama_peserta',
      'nama_usaha',
      'order',
      'peserta_id',
      'validated',
      'created_by',
      'active',
    ]);
  }

  public function all(Request $request)
  {
    $cache_key = 'fp-testimonial-all-' . md5(json_encode($request->all()));
    $cache_time = config('cache.timeout', 60 * 24 * 7);
    $data = cache()->tags([Testimonial::CACHE_TAG])->remember($cache_key, $cache_time, function () use ($request) {
      $query = $this->testimonial->query()->orderBy('order')->actives();
      if($request->has('limit')) {
        $query = $query->limit($request->limit);
      }
      $query = $query->get();

      return [
        'items' => $query
      ];
    });

    return $data;
  }

  public function show($testimonial)
  {
    $testimonial = Testimonial::findBySlugOrFail($testimonial);
    return $testimonial;
  }

  public function lastOrder()
  {
    $find = Testimonial::latest()->first();
    return $find ? (int)$find->order : 0;
  }

  public function storeFrontend(Request $request)
  {
    $order = $this->lastOrder();
    $request->merge([
      'order' => $order + 1
    ]);
    $testimonial = $this->testimonial->make(
      $request->only(
        'title',
        'desc',
        'nama_peserta',
        'nama_usaha',
        'order',
        'peserta_id',
        'validated',
        'created_by',
        'active'
      )
    );

    $this->testimonial->storeFrontend(
      $testimonial,
      $request->input(),
      $request->file('image_pengusaha'),
      $request->file('image_produk')
    );

    return $this->redirectResponse($request, 'Testimonial berhasil disimpan.');
  }

  public function store(Request $request)
  {
    $this->authorize('Manage Content');
    $order = $this->lastOrder();
    $request->merge([
      'created_by' => auth()->user()->id,
      'order' => $order + 1,
      'validated' => 1
    ]);

    $testimonial = $this->testimonial->make(
      $request->only(
        'title',
        'desc',
        'nama_peserta',
        'nama_usaha',
        'order',
        'peserta_id',
        'validated',
        'created_by',
        'active'
      )
    );

    $this->testimonial->save($testimonial, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Testimonial berhasil disimpan.');
  }

  public function update($testimonial_id, Request $request)
  {
    $this->authorize('Manage Content');
    $testimonial = Testimonial::findBySlug($testimonial_id);

    $testimonial->fill(
      $request->only(
        'title',
        'desc',
        'nama_peserta',
        'nama_usaha',
        'peserta_id'
      )
    );

    $this->testimonial->save($testimonial, $request->input(), $request->file('image'));

    return $this->redirectResponse($request, 'Testimonial berhasil diupdate.');
  }

  public function destroy($testimonial, Request $request)
  {
    $this->authorize('Manage Content');
    $testimonial = Testimonial::findBySlugOrFail($testimonial);

    $this->testimonial->destroy($testimonial);

    return $this->redirectResponse($request, 'Testimonial telah dihapus!');
  }

  public function activeToggle($testimonial)
  {
    $this->authorize('Manage Content');
    $testimonial = Testimonial::findBySlugOrFail($testimonial);
    $testimonial->update(['active' => !$testimonial->active]);
  }
}
