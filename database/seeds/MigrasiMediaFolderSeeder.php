<?php

use App\Models\MediaDokumen;
use Illuminate\Database\Seeder;
use App\Utils\MediaPathGenerator;
use Spatie\MediaLibrary\PathGenerator\BasePathGenerator;

class MigrasiMediaFolderSeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @throws \InvalidArgumentException
   * @throws \Illuminate\Database\Eloquent\MassAssignmentException
   */
  public function run()
  {
    $md = Storage::disk(config('medialibrary.disk_name'));

    $medias = MediaDokumen::all();
    $basePg = app(BasePathGenerator::class);
    $mediaPg = app(MediaPathGenerator::class);

    //antisipasi jika sudah ada upload dengan id tahun
    $years = MediaDokumen::select(\DB::raw('DISTINCT YEAR(created_at) as tahun'))->get();
    $mediaY = MediaDokumen::whereIn('id', $years->pluck('tahun'))->get();
    $my = [];
    if (count($mediaY) > 0) {
      //move to temporari folder
      $mediaY->map(function ($media) use ($basePg, $mediaPg, $md, &$my) {
        $y = $basePg->getPath($media);
        $x = $mediaPg->getPath($media);
        if (!$md->exists($x) && $md->exists($y)) {
          $my[] = ['from' => 'xyz' . $y, 'to' => $x];
          $md->move($y, 'xyz' . $y);
          $this->command->info('Media directory conflict with id: ' . $media->id);
        }
      });
    }
    $medias->each(function ($media) use ($basePg, $mediaPg, $md) {
      $from = $basePg->getPath($media);
      $to = $mediaPg->getPath($media);
      if (!$md->exists($to) && $md->exists($from)) {
        $md->move($from, $to);
        $this->command->info('Media directory migrated:' . $media->id);
      } else {
        $this->command->info('Media directory already migrated:' . $media->id);
      }
    });

    //migrasi untuk media conflict dengan id = tahun
    if (count($my) > 0) {
      foreach ($my as $i => $v) {
        // $this->command->info('Media directory conflict from:' . $v['from']);
        // $this->command->info('Media directory conflict to:' . $v['to']);
        if (!$md->exists($v['to']) && $md->exists($v['from'])) {
          $md->move($v['from'], $v['to']);
          $this->command->info('Media directory conflict migrated');
        } else {
          $this->command->info('Media directory conflict already migrated');
        }
      }
    }
    $this->command->info('All Media directory migrated');
  }
}
