<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => Post::latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.form', ['post' => new Post]);
    }

    public function store(Request $request): RedirectResponse
    {
        $post = Post::create($this->validatedData($request));
        $this->syncTags($request, $post);

        return redirect()->route('admin.blog.edit', $post)->with('ok', 'Post created.');
    }

    public function edit(Post $post): View
    {
        return view('admin.blog.form', compact('post'));
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $post->update($this->validatedData($request, $post));
        $this->syncTags($request, $post);

        return redirect()->route('admin.blog.edit', $post)->with('ok', 'Post updated.');
    }

    public function toggle(Post $post): RedirectResponse
    {
        // Switching on a post that was never dated publishes it now; switching off keeps its date.
        $activate = ! ($post->is_active && $post->published_at);
        $post->update(['is_active' => $activate, 'published_at' => $post->published_at ?? ($activate ? now() : null)]);

        return back()->with('ok', $activate ? 'Post is now active.' : 'Post is now inactive.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->tags()->detach();
        $post->delete();

        return redirect()->route('admin.blog.index')->with('ok', 'Post deleted.');
    }

    /** Cover images that ship with the site. */
    public static function images(): array
    {
        return array_map(fn (string $file) => 'images/blog/'.basename($file), glob(public_path('images/blog/*.{svg,jpg,png,webp}'), GLOB_BRACE) ?: []);
    }

    private function syncTags(Request $request, Post $post): void
    {
        if (! $request->has('tags')) {
            return;
        }

        $request->validate(['tags' => ['nullable', 'string', 'max:300']]);

        $ids = collect(explode(',', (string) $request->input('tags')))
            ->map(fn (string $name) => trim($name))
            ->filter(fn (string $name) => Str::slug($name) !== '')
            ->map(fn (string $name) => Tag::firstOrCreate(['slug' => Str::slug($name)], ['name' => $name])->id);

        $post->tags()->sync($ids->unique()->all());
    }

    private function validatedData(Request $request, ?Post $post = null): array
    {
        $slug = $request->input('slug');
        if (! is_string($slug) || trim($slug) === '') {
            $slug = $request->input('title');
        }

        $request->merge([
            'slug' => is_string($slug) ? Str::slug($slug) : '',
        ]);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('posts', 'slug')->ignore($post)],
            'excerpt' => ['required', 'string', 'max:300'],
            'meta_description' => ['required', 'string', 'max:155'],
            'body' => ['required', 'string', 'min:100', 'max:100000'],
            'published_at' => ['nullable', 'date_format:Y-m-d\TH:i'],
            'category_id' => ['sometimes', 'nullable', 'exists:categories,id'],
            'meta_title' => ['sometimes', 'nullable', 'string', 'max:60'],
            'focus_keyword' => ['sometimes', 'nullable', 'string', 'max:120'],
            'secondary_keywords' => ['sometimes', 'nullable', 'string', 'max:300'],
            'image' => ['sometimes', 'nullable', Rule::in(self::images())],
            'is_featured' => ['sometimes', 'boolean'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $data['published_at'] = $data['published_at']
            ? Carbon::createFromFormat('Y-m-d\TH:i', $data['published_at'], 'Asia/Dhaka')->utc()
            : null;

        return $data;
    }
}
