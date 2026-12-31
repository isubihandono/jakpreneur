<?php

namespace App\Repositories\Contracts;

use App\Models\Testimonial;
use Illuminate\Http\UploadedFile;

/**
 * Interface TestimonialRepository.
 */
interface TestimonialRepository extends BaseRepository
{
  public function activate($id);

  public function deactivate($id);

  public function nextUrutan();

  public function save(Testimonial $banner, array $input, UploadedFile $image = null);

  public function destroy(Testimonial $banner);
}
