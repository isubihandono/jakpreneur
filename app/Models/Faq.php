<?php

namespace App\Models;

use App\Models\Traits\HasHashSlug;
use Illuminate\Support\Facades\Gate;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * App\Models\Faq
 *
 * @property int $id
 * @property string $question
 * @property string $answer
 * @property int $urutan
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $can_delete
 * @property-read mixed $can_edit
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq actives()
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereAnswer($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereQuestion($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Models\Faq whereUrutan($value)
 * @mixin \Eloquent
 */
class Faq extends Model
{
  use HasHashSlug;

  protected $fillable = [
      'question',
      'answer',
      'urutan',
      'active',
  ];

  /**
   * The attributes that should be cast to native types.
   *
   * @var array
   */
  protected $casts = [
      'active' => 'boolean',
      'urutan' => 'integer'
  ];

  /**
   * The accessors to append to the model's array form.
   *
   * @var array
   */  
  protected $appends = ['can_edit', 'can_delete'];

  public function getCanEditAttribute()
  {
    return Gate::check('Manage Content');
  }

  public function getCanDeleteAttribute()
  {
      return Gate::check('Manage Content');
  }

  public function scopeActives(Builder $query)
  {
      return $query->where('active', '=', true);
  }

}
