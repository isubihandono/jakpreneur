<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Tag;
use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Response;
use App\Repositories\Contracts\TagRepository;
use App\Repositories\Contracts\PostRepository;
use App\Repositories\Contracts\UserRepository;
use Mcamara\LaravelLocalization\LaravelLocalization;

class SeoController extends Controller
{
    /**
     * @var LaravelLocalization
     */
    protected $localization;

    /**
     * @var \App\Repositories\Contracts\PostRepository
     */
    protected $posts;

    /**
     * @var TagRepository
     */
    protected $tags;

    /**
     * @var \App\Repositories\Contracts\UserRepository
     */
    protected $users;

    /**
     * SeoController constructor.
     *
     * @param LaravelLocalization                        $localization
     * @param TagRepository                              $tags
     * @param \App\Repositories\Contracts\UserRepository $users
     * @param \App\Repositories\Contracts\PostRepository $posts
     */
    public function __construct(LaravelLocalization $localization, TagRepository $tags, UserRepository $users, PostRepository $posts)
    {
        $this->localization = $localization;
        $this->tags = $tags;
        $this->users = $users;
        $this->posts = $posts;
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow:',
            'Sitemap: '.url('/').'/sitemap.xml',
        ];

        return Response::make(implode(PHP_EOL, $lines), 200,
            ['Content-Type' => 'text/plain']);
    }

    public function sitemap()
    {
        $sitemap = app('sitemap');

        $sitemap->addItem([
            'loc'      => url('/'),
            'lastmod'  => Carbon::now(),
            'priority' => '1.0',
            'freq'     => 'daily',
        ]);

        $sitemap->addItem([
            'loc'          => url('program'),
            'lastmod'      => Carbon::now(),
            'priority'     => '1.0',
            'freq'         => 'daily',
            // 'translations' => $this->getTranslations('about'),
            'translations' => 'Program PKT',
        ]);

        $sitemap->addItem([
            'loc'          => url('faq'),
            'lastmod'      => Carbon::now(),
            'priority'     => '1.0',
            'freq'         => 'daily',
            'translations' => 'Pertanyaan seputar PKT',
        ]);

        $sitemap->addItem([
            'loc'          => url('daftar'),
            'lastmod'      => Carbon::now(),
            'priority'     => '1.0',
            'freq'         => 'daily',
            'translations' => 'Mendaftar jadi anggota PKT',
        ]);

        $sitemap->addItem([
          'loc'          => url('about'),
          'lastmod'      => Carbon::now(),
          'priority'     => '1.0',
          'freq'         => 'daily',
          'translations' => 'Mendaftar jadi anggota PKT',
      ]);

        $sitemap->addItem([
            'loc'          => url('berita'),
            'lastmod'      => Carbon::now(),
            'priority'     => '1.0',
            'freq'         => 'daily',
            'translations' => 'Berita Seputar PKT',
        ]);

        $publishedPosts = $this->posts->published();

        $publishedPosts->each(function (Post $post) use ($sitemap) {
            $item = [
                'loc'      => url('/berita/show', $post->slug),
                'lastmod'  => $post->published_at,
                'priority' => '1.0',
                'freq'     => 'daily',
                'translations' => $post->title,
            ];

            // foreach ($this->getLocalesWithoutDefault() as $localeCode => $properties) {
            //     $item['translations'][] = [
            //         'language' => $localeCode,
            //         // 'url'      => url("$localeCode/".route('blog.show', $post->translate('slug', $localeCode))),
            //         'url'      => url('/berita/show', $post->translate('slug', $localeCode)),
            //     ];
            // }

            $sitemap->addItem($item);
        });

        $tags = $this->tags->query()->get();

        $tags->each(function (Tag $tag) use ($sitemap) {
            $item = [
                'loc'      => url('/berita/tag', $tag->slug),
                'lastmod'  => Carbon::now(),
                'priority' => '1.0',
                'freq'     => 'daily',
                'language' => $tag->locale,
                'translations' => $tag->name,
            ];

            // foreach ($this->getLocalesWithoutDefault() as $localeCode => $properties) {
            //     $item['translations'][] = [
            //         'language' => $localeCode,
            //         // 'url'      => url("$localeCode/".route('blog.tag', $tag->translate('slug', $localeCode))),
            //         'url'      => url('/berita/tag', $tag->translate('slug', $localeCode)),
            //     ];
            // }

            $sitemap->addItem($item);
        });

        // $users = $this->users->query()->get();

        // $users->each(function (User $user) use ($sitemap) {
        //     $sitemap->addItem([
        //         'loc'      => route('blog.owner', $user->slug),
        //         'lastmod'  => $user->created_at,
        //         'priority' => '1.0',
        //         'freq'     => 'daily',
        //     ]);
        // });

        return $sitemap->render();
    }

    private function getLocalesWithoutDefault()
    {
        $defaultLocale = $this->localization->getDefaultLocale();

        return array_filter($this->localization->getSupportedLocales(), function ($localCode) use ($defaultLocale) {
            return $localCode !== $defaultLocale;
        }, ARRAY_FILTER_USE_KEY);
    }

    private function getTranslations($routeName)
    {
        $translations = [];

        foreach ($this->getLocalesWithoutDefault() as $localeCode => $properties) {
            $translations[] = [
                'language' => $localeCode,
                'url'      => url("$localeCode/".__("routes.$routeName", [], $localeCode)),
            ];
        }

        return $translations;
    }
}
