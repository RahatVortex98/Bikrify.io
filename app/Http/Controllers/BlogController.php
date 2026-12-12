<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = Str::limit(trim((string) $request->string('q')), 80, '');
        $query = Post::published();

        if ($search !== '') {
            $like = '%'.addcslashes($search, '%_\\').'%';
            $query->where(fn (Builder $q) => $q->where('title', 'like', $like)
                ->orWhere('excerpt', 'like', $like)
                ->orWhere('body', 'like', $like));
        }

        return $this->listing($query, ['search' => $search]);
    }

    public function category(Category $category): View
    {
        return $this->listing(Post::published()->whereBelongsTo($category), ['category' => $category]);
    }

    public function tag(Tag $tag): View
    {
        return $this->listing(Post::published()->whereRelation('tags', 'tags.id', $tag->id), ['tag' => $tag]);
    }

    public function show(Post $post): View
    {
        abort_unless($post->is_active && $post->published_at && $post->published_at->lte(now()), 404);

        $post->load('category', 'tags');
        $tagIds = $post->tags->pluck('id');

        // Same category first, then shared tags, then newest.
        $related = Post::published()->with('category')->whereKeyNot($post->id)
            ->withCount(['tags as shared_tags' => fn (Builder $q) => $q->whereIn('tags.id', $tagIds)])
            ->orderByRaw('case when category_id = ? then 0 else 1 end', [$post->category_id])
            ->orderByDesc('shared_tags')
            ->latest('published_at')
            ->limit(3)->get();

        return view('blog.show', [
            'post' => $post,
            'related' => $related,
            'html' => Str::markdown($post->body, [
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]),
        ]);
    }

    private function listing(Builder $query, array $filters): View
    {
        $filters += ['search' => '', 'category' => null, 'tag' => null];
        $posts = $query->with('category')->latest('published_at')->latest('id')->paginate(9)->withQueryString();

        abort_if($posts->currentPage() > 1 && $posts->isEmpty(), 404);

        $unfiltered = $filters['search'] === '' && ! $filters['category'] && ! $filters['tag'];

        return view('blog.index', $filters + [
            'posts' => $posts,
            'featured' => $unfiltered && $posts->currentPage() === 1
                ? Post::published()->with('category')->where('is_featured', true)->latest('published_at')->first()
                : null,
            'categories' => Category::whereHas('posts', fn (Builder $q) => $q->published())->orderBy('name')->get(),
        ]);
    }
}
