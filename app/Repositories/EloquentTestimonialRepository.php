<?php

namespace App\Repositories;

use DB, Gate;
use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;
use App\Exceptions\GeneralException;
use App\Repositories\Contracts\TestimonialRepository;

/**
 * Class EloquentTestimonialRepository.
 */
class EloquentTestimonialRepository extends EloquentBaseRepository implements TestimonialRepository
{
  public function __construct(Testimonial $testimonial)
  {
    parent::__construct($testimonial);
  }

  public function activate($id)
  {
    $testimonial = $this->model->find($id);
    return $testimonial ? $testimonial->update(['active', true]) : null;
  }

  public function deactivate($id)
  {
    $testimonial = $this->model->find($id);
    return $testimonial ? $testimonial->update(['active', false]) : null;
  }

  public function nextUrutan()
  {
    $current = $this->query()->max('urutan');
    return $current + 1;
  }

  public function storeFrontend(Testimonial $testimonial, array $input, UploadedFile $pengusaha = null, UploadedFile $produk = null)
  {
    DB::transaction(function () use ($testimonial, $input, $pengusaha, $produk) {
      if (!$testimonial->save()) {
        throw new GeneralException('Simpan testimonial gagal');
      }

      $currentImagePengusaha = $testimonial->getMedia('testimonial_image')->first();
      // Delete current image if replaced or delete asking
      if ($currentImagePengusaha && ($pengusaha)) {
        $currentImagePengusaha->delete();
      }

      if ($pengusaha) {
        $testimonial->addMedia($pengusaha)
          ->toMediaCollection('testimonial_image');
      }

      $currentImageProduk = $testimonial->getMedia('testimonial_produk_image')->first();
      // Delete current image if replaced or delete asking
      if ($currentImageProduk && ($produk)) {
        $currentImageProduk->delete();
      }

      if ($produk) {
        $testimonial->addMedia($produk)
          ->toMediaCollection('testimonial_produk_image');
      }

      return true;
    });

    return true;
  }

  public function save(Testimonial $testimonial, array $input, UploadedFile $image = null)
  {
    DB::transaction(function () use ($testimonial, $input, $image) {
      if (!$testimonial->save()) {
        throw new GeneralException('Simpan testimonial gagal');
      }

      $currentImage = $testimonial->getMedia('testimonial_image')->first();

      // Delete current image if replaced or delete asking
      if ($currentImage && ($image || !$input['has_image'])) {
        $currentImage->delete();
      }

      if ($image) {
        $testimonial->addMedia($image)
          ->toMediaCollection('testimonial_image');
      }

      return true;
    });

    return true;
  }

  public function destroy(Testimonial $testimonial)
  {
    if (!$testimonial->delete()) {
      throw new GeneralException('Error hapus Testimonial');
    }

    return true;
  }

}
