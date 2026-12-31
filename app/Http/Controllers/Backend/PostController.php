<?php

namespace App\Http\Controllers\Backend;

use App\Models\Post;
use Spatie\Tags\Tag;
use Illuminate\Http\Request;
use App\Utils\RequestSearchQuery;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use Illuminate\Database\Eloquent\Builder;
use App\Repositories\Contracts\PostRepository;
use App\Repositories\Contracts\TagRepository;

class PostController extends BackendController
{
    /**
     * @var PostRepository
     */
    protected $posts;
    protected $tags;

    /**
     * Create a new controller instance.
     *
     *
     * @param \App\Repositories\Contracts\PostRepository $posts
     */
    public function __construct(PostRepository $posts, TagRepository $tags)
    {
        $this->posts = $posts;
        $this->tags = $tags;
    }

    public function postTags()
    {
      return $this->tags->getTagsByType('post');
    }

    public function index(Request $request)
    {
      $limit = $request->has('limit') ? $request->limit : 12;
      return $this->posts->select([
          'id',
          'title',
          'summary',
          'body',
          'slug',
          'status',
          'created_at'
      ])->published()->orderBy('published_at','desc')->paginate($limit);
    }

    public function indexByTag(Request $request, $tag)
    {
      $limit = $request->has('limit') ? $request->limit : 12;
      $dtag = $this->tags->findBySlug($tag);

      if (! $dtag)
      {
        abort('403','Data yang anda maksud tidak ada!');
      }

      return $this->posts->publishedByTag($dtag)->select([
          'id',
          'title',
          'summary',
          'body',
          'slug',
          'status',
          'created_at'
      ])->published()->orderBy('published_at','desc')->paginate($limit);
    }

    public function getFreshPosts(Request $request)
    {
      $limit = $request->has('limit') ? $request->limit : 9;
      $query = $this->posts->select([
                                'id',
                                'title',
                                'summary',
                                'body',
                                'slug',
                                'status',
                                'created_at',
                                'published_at',
                            ])->published();

      return $query->orderByDesc('published_at')->limit($limit)->get();
    }

    public function getDraftPostCounter()
    {
        return $this->posts->query()->whereStatus(Post::DRAFT)->count();
    }

    public function getPendingPostCounter()
    {
        return $this->posts->query()->whereStatus(Post::PENDING)->count();
    }

    public function getPublishedPostCounter()
    {
        return $this->posts->query()->whereStatus(Post::PUBLISHED)->count();
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection|static[]
     */
    public function getLastestPosts()
    {
        $query = $this->posts->query();

        if (! Gate::check('Manage Content')) {
            // Filter to only current user's posts
            $query->whereUserId(auth()->id());
        }

        return $query->orderByDesc('created_at')->limit(10)->get();
    }

    /**
     * Show the application dashboard.
     *
     * @param Request $request
     *
     * @throws \Exception
     *
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function search(Request $request)
    {
        /** @var Builder $query */
        $query = $this->posts->query();

        if (! Gate::check('Manage Content')) {
            // Filter to only current user's posts
            $query->whereUserId(auth()->id());
        }

        $query
            ->join('users', 'users.id', '=', 'user_id');

        $requestSearchQuery = new RequestSearchQuery($request, $query, [
            'title',
            'summary',
            'body',
        ]);

        if ($request->get('exportData')) {
            return $requestSearchQuery->export([
                'title',
                'status',
                'pinned',
                'promoted',
                'posts.created_at',
                'posts.updated_at',
            ],
                [
                    __('validation.attributes.title'),
                    __('validation.attributes.status'),
                    __('validation.attributes.pinned'),
                    __('validation.attributes.promoted'),
                    __('labels.created_at'),
                    __('labels.updated_at'),
                ],
                'posts');
        }

        return $requestSearchQuery->result([
            'posts.id',
            'user_id',
            'users.name as owner',
            'title',
            'posts.slug',
            'status',
            'pinned',
            'promoted',
            'posts.created_at',
            'posts.updated_at',
        ]);
    }

    /**
     * @param Post $post
     *
     * @return Post
     */
    public function show(Post $post)
    {
        // $post = $this->posts->findBySlug($post);
        if (! $post)
        {
          abort('403','Data yang dimaksud tidak ada!');
        }
        // $this->authorize('view', $post);
        $tags = $post->tags->map(function(Tag $item){
          return $item->name;
        });
        return [$post->toArray()];
        $prev = $this->posts->prevPost($post);
        $prev_slug = $prev ? ['title'=>$prev->title,'slug'=>$prev->slug] : '';
        $next = $this->posts->nextPost($post);
        $next_slug = $next ? ['title'=>$next->title,'slug'=>$next->slug] : '';
        $out = [
          'id'=>$post->id,
          'title'=>$post->title,
          'summary'=>$post->summary,
          'body'=>$post->body,
          'featured_image_path'=>route('imagecache',['template'=>'large','filename'=>$post->featured_image_path]),
          'created_at'=>$post->created_at->formatLocalized('%d %B %Y'),
          'tags'=>$tags,
          'prev'=>$prev_slug,
          'next'=>$next_slug,
          'slug'=>$post->slug,
          'published_at'=>$post->published_at,
          'unpublished_at'=>$post->unpublished_at,
          'pinned'=>$post->pinned,
          'promoted'=>$post->promoted,
        ];
        $return = array_merge($post->toArray(),$out);

        return $return;
    }

    public function showBerita($slug)
    {
        $post = $this->posts->findBySlug($slug);
        if (! $post)
        {
          abort('403','Data yang dimaksud tidak ada!');
        }
        // $this->authorize('view', $post);
        $tags = $post->tags->map(function(Tag $item){
          return $item->name;
        });
        $prev = $this->posts->prevPost($post);
        $prev_slug = $prev ? ['title'=>$prev->title,'slug'=>$prev->slug] : '';
        $next = $this->posts->nextPost($post);
        $next_slug = $next ? ['title'=>$next->title,'slug'=>$next->slug] : '';
        $out = [
          'id'=>$post->id,
          'title'=>$post->title,
          'summary'=>$post->summary,
          'body'=>$post->body,
          'featured_image_path'=>route('imagecache',['template'=>'large','filename'=>$post->featured_image_path]),
          'created_at'=>$post->created_at->formatLocalized('%d %B %Y'),
          'tags'=>$tags,
          'prev'=>$prev_slug,
          'next'=>$next_slug,
          'slug'=>$post->slug,
          'published_at'=>$post->published_at,
          'unpublished_at'=>$post->unpublished_at,
          'pinned'=>$post->pinned,
          'promoted'=>$post->promoted,
        ];
        $return = array_merge($post->toArray(),$out);

        return $return;
    }

    /**
     * @param StorePostRequest $request
     *
     * @return mixed
     */
    public function store(StorePostRequest $request)
    {
        $this->authorize('Manage Content');

        /** @var Post $post */
        $post = $this->posts->make(
            $request->only('title',
            'summary', 'body', 'published_at', 'unpublished_at', 'pinned', 'promoted')
        );

        if ('publish' === $request->input('status')) {
            $this->posts->saveAndPublish($post, $request->input(), $request->file('featured_image'));
        } else {
            $this->posts->saveAsDraft($post, $request->input(), $request->file('featured_image'));
        }

        return $this->redirectResponse($request, __('alerts.backend.posts.created'));
    }

    /**
     * @param Post              $post
     * @param UpdatePostRequest $request
     *
     * @throws \Illuminate\Database\Eloquent\MassAssignmentException
     *
     * @return mixed
     */
    public function update(Post $post, UpdatePostRequest $request)
    {
        $this->authorize('update', $post);

        $post->fill(
            $request->only('title', 'summary', 'body', 'published_at', 'unpublished_at', 'pinned', 'promoted')
        );

        if ('publish' === $request->input('status')) {
            $this->posts->saveAndPublish($post, $request->input(), $request->file('featured_image'));
        } else {
            $this->posts->saveAsDraft($post, $request->input(), $request->file('featured_image'));
        }

        return $this->redirectResponse($request, __('alerts.backend.posts.updated'));
    }

    /**
     * @param Post    $post
     * @param Request $request
     *
     * @return mixed
     */
    public function destroy(Post $post, Request $request)
    {
        $this->authorize('delete', $post);

        $this->posts->destroy($post);

        return $this->redirectResponse($request, __('alerts.backend.posts.deleted'));
    }

    /**
     * @param \Illuminate\Http\Request $request
     *
     * @return array|\Illuminate\Http\RedirectResponse
     */
    public function batchAction(Request $request)
    {
        $action = $request->get('action');
        $ids = $request->get('ids');

        switch ($action) {
            case 'destroy':
                $this->authorize('Manage Content');

                $this->posts->batchDestroy($ids);

                return $this->redirectResponse($request, __('alerts.backend.posts.bulk_destroyed'));
                break;
            case 'publish':
                $this->authorize('Manage Content');

                $this->posts->batchPublish($ids);

                if (Gate::check('Manage Content')) {
                    return $this->redirectResponse($request, __('alerts.backend.posts.bulk_published'));
                }

                return $this->redirectResponse($request, __('alerts.backend.posts.bulk_pending', 'warning'));
                break;
            case 'pin':
                $this->authorize('Manage Content');

                $this->posts->batchPin($ids);

                return $this->redirectResponse($request, __('alerts.backend.posts.bulk_pinned'));
                break;
            case 'promote':
                $this->authorize('Manage Content');

                $this->posts->batchPromote($ids);

                return $this->redirectResponse($request, __('alerts.backend.posts.bulk_promoted'));
                break;
        }

        return $this->redirectResponse($request, __('alerts.backend.actions.invalid'), 'error');
    }

    public function pinToggle(Post $post)
    {
        $this->authorize('Manage Content');
        $post->update(['pinned' => ! $post->pinned]);
    }

    public function promoteToggle(Post $post)
    {
        $this->authorize('Manage Content');
        $post->update(['promoted' => ! $post->promoted]);
    }
}
