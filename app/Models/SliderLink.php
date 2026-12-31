<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\SliderLink
 *
 * @property int $id
 * @property int $slide_id
 * @property string $title
 * @property string|null $description
 * @property string|null $icon
 * @property int $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereIcon($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereSlideId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\SliderLink whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class SliderLink extends Model
{
  protected $fillable = [
    'id',
    'slide_id',
    'url',
    'title',
    'description',
    'icon',
    'active',
  ];
}
