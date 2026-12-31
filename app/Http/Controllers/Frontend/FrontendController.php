<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use App\Models\Skpd;
use App\Models\Berita;
use App\Models\JenisUsaha;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use App\Models\GeneralReferensi;
use App\Services\InstagramGetMedia;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\View;
use App\Http\Resources\BeritaResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\TestimonialResource;
use App\Http\Resources\UsahaOnlineResource;
use App\Http\Resources\SkpdCategoryResource;
use App\Http\Resources\KategoriPemasaranResource;
use App\Models\pengunjung;
use Response;
use Shetabit\Visitor\Models\Visit;

// use App\pengunjung as AppPengunjung;
// use Closure;
// use Shetabit\Visitor\Models\Visit;
// use Visitor;

class FrontendController extends Controller
{
    /**
     * Create a new controller instance.
     */
    // public function __construct()
    // {
    //     Route::bind('post', function ($value) {
    //         $posts = app(PostRepository::class);

    //         return $posts->findBySlug($value);
    //     });

    //     Route::bind('tag', function ($value) {
    //         $tags = app(TagRepository::class);

    //         return $tags->findBySlug($value);
    //     });

    //     Route::bind('user', function ($value) {
    //         $users = app(UserRepository::class);

    //         return $users->findBySlug($value);
    //     });
    // }

    public function index()
    {
        if (auth()->check()) return redirect()->route('admin.home');
        return view('frontend.home');
    }

    public function ipunique(request $request )
    {
      $year = Carbon::now()->format('Y-m-d');
      $visit = $request->visitor()->useragent();
     
      // $cek = Visit::whereRaw("to_char(created_at, 'yyyy-mm-dd') = '$year' ")->whereRaw("to_char(useragent) = '$visit'")
      $cek = Visit::whereDate('created_at', Carbon::today())->get();
      // return getQueries($cek);
      // die();
      // ->get();
      $jumlahPengunjung = count($cek);
      // return count($cek);
      if(count($cek) <= 0){
        visitor()->visit();
      }

      return $jumlahPengunjung;

   }
    /**
     * Push attributes in order to correctly localize slugs.
     *
     * @param $attributes
     */
    protected function setLocalesAttributes($attributes)
    {
        View::composer(['partials.alternates', 'partials.locales'], function (\Illuminate\View\View $view) use ($attributes) {
            $view->withAttributes($attributes);
        });
    }

    /**
     * Push translatable object in order to correctly localize slugs.
     *
     * @param $translatable
     */
    protected function setTranslatable($translatable)
    {
        View::composer(['partials.alternates', 'partials.locales'], function (\Illuminate\View\View $view) use ($translatable) {
            $view->withTranslatable($translatable);
        });
    }

    public function category(Request $request)
    {
      $category = JenisUsaha::select(['id', 'nama', 'keterangan'])
      ->where('active', 1)
      ->orderBy('created_at')
      ->get();

      $year = Carbon::now()->format('Y');
      $select = ['id', 'id_induk', 'kode', 'nama', 'description', 'tahun_aktif', 'akronim'];
      $skpd = Skpd::select($select)
      ->where('id_induk', 0)
      ->where('tahun_aktif', $year)
      ->where('active', 1)
      ->orWhereHas('sudinSkpd', function ($q) use ($select, $year) {
        return $q->select($select)->where('tahun_aktif', $year)->where('active', 1);
      })
      ->orderBy('kode', 'ASC')
      ->get();

      $usaha_online = GeneralReferensi::select([
        'id',
        'nama',
        'description',
        'code',
      ])
      ->where('jenis_referensi', 1)
      ->where('active', 1)
      ->groupBy([
        'id',
        'nama',
        'description',
        'code',
      ])
      ->get();

      $pemasaran = GeneralReferensi::select([
        'id',
        'nama',
        'description',
        'code',
      ])
      ->where('jenis_referensi', 11)
      ->where('active', 1)
      ->groupBy([
        'id',
        'nama',
        'description',
        'code',
      ])
      ->get();

      $wilayah = [
        ['slug_path' => 1,'nama' => "Pusat", 'image'=>image_template_url('medium', '/assets/jakpreneur/jakpreneur-icon.png')],
        ['slug_path' => 2,'nama' => "Utara", 'image'=>image_template_url('medium', '/assets/jakpreneur/jakpreneur-icon.png')],
        ['slug_path' => 3,'nama' => "Barat", 'image'=>image_template_url('medium', '/assets/jakpreneur/jakpreneur-icon.png')],
        ['slug_path' => 4,'nama' => "Selatan", 'image'=>image_template_url('medium', '/assets/jakpreneur/jakpreneur-icon.png')],
        ['slug_path' => 5,'nama' => "Timur", 'image'=>image_template_url('medium', '/assets/jakpreneur/jakpreneur-icon.png')],
        ['slug_path' => 6,'nama' => "Kepulauan Seribu", 'image'=>image_template_url('medium', '/assets/jakpreneur/jakpreneur-icon.png')]
      ];

      return [
        'category' => CategoryResource::collection($category),
        'pemasaran' => KategoriPemasaranResource::collection($pemasaran),
        'skpd' => SkpdCategoryResource::collection($skpd),
        'usahaonline' => UsahaOnlineResource::collection($usaha_online),
        'wilayah' => $wilayah,
      ];
    }

    public function mappingByKode($kode_skpd)
    {
      $skpd = Skpd::whereIn('kode', $kode_skpd)->get();
      return [
        'id' => $skpd->pluck('id'),
        'id_induk' => $skpd->pluck('id_induk'),
      ];
    }

    // get id & id induk by id/id induk
    public function mappingById($id_skpd, $is_skpd = false)
    {
      $id = $is_skpd ? 'id_induk' : 'id';
      $skpd = Skpd::whereIn($id, $id_skpd)->get();
      return [
        'id' => $skpd->pluck('id'),
        'id_induk' => $skpd->pluck('id_induk'),
      ];
    }

    public function mappingSkpd($kode_skpd, $includeSudin = true)
    {
      $skpd = Skpd::where('kode', $kode_skpd)->latest('id')->first();
      if (!$skpd) abort(403, 'Skpd tidak ditemukan!');

      $kode = !empty(trim($skpd->kode_lama))
        ? array_map(function ($s) {
          return trim($s);
        }, explode(",", optional($skpd)->kode_lama)) //jika punya kode lama
        : [$skpd->kode_baru]; //jika punya kode baru

      $res = [
        'id' => $skpd->id,
        'id_induk' => $skpd->id_induk,
        'lama_baru' => collect($this->mappingByKode($kode))->flatten(1),
      ];

      $unique = collect($res)->flatten(1)->filter(function ($d) {
        return $d !== 0;
      })->unique()->sort()->values();
      // jika skpd maka dapatkan id sudinnya
      if ($skpd->is_skpd && $includeSudin) {
        $sudin = collect($this->mappingById($unique, true))->flatten(1)->filter(function ($d) {
          return $d !== 0;
        })->unique()->sort()->values();
        return $sudin;
      }

      return collect($unique);
    }

  public function allContent(Request $request)
  {
    $testimonial = Testimonial::actives()->validated()->orderBy('created_at', 'desc')->limit(3)->get();
    $berita = $this->berita(null, $request);

    return [
      'testimonial' => TestimonialResource::collection($testimonial),
      'berita' => $berita,
    ];
  }

  public function berita($id, Request $request)
  {
    $berita_latest = $id ? Berita::findBySlug($id) : Berita::actives()->latest()->first();
    $berita = new Berita();
    $berita = $berita->actives();
    if ($berita_latest) {
      $berita = $berita->where('id', '!=', $berita_latest->id);
    }
    $berita = $berita->limit($request->limit)->orderBy('created_at', 'desc')->get();
    return [
      'headline' => $berita_latest ? new BeritaResource($berita_latest) : null,
      'lainnya' => BeritaResource::collection($berita),
    ];
  }

  public function allTestimonial(Request $request)
  {
    $limit = $request->has('limit') ? $request->limit : 3;
    if($request->has('perPage')) {
      $testimonial = Testimonial::actives()->validated()->orderBy('created_at', 'desc')->paginate($request->perPage);
    }
    else {
      $testimonial = Testimonial::actives()->validated()->orderBy('created_at', 'desc')->limit($limit)->get();
    }

    return TestimonialResource::collection($testimonial);
  }

  public function beritaAll(Request $request)
  {
    $berita = Berita::actives()->orderBy('created_at', 'desc')->paginate($request->perPage);

    return BeritaResource::collection($berita);
  }

  public function igMedia($limit = 3)
  {
    $ig = new InstagramGetMedia();
    return $ig->getMedia($limit);
  }
}
