<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Tag;
use App\Traits\HasSeoMeta;

class CategoryPageController extends Controller
{
    use HasSeoMeta;

    /* /categories: every topic that has at least one published article */
    public function index()
    {
        $categories = Category::withCount(['posts' => fn ($q) => $q->published()])
            ->whereHas('posts', fn ($q) => $q->published())
            ->orderByDesc('posts_count')
            ->orderBy('name')
            ->get();

        $seo = $this->buildSeo(
            title:       'Topics',
            description: 'Browse every topic on ' . config('app.name') . ' and find articles that interest you.',
            type:        'website',
        );

        return view('frontend.categories', compact('categories', 'seo'));
    }

    /* /category/{slug} */
    public function show(string $slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $posts = $category->posts()
            ->with(['user', 'category', 'tags'])
            ->published()
            ->latest('published_at')
            ->paginate(12);

        $categories  = Category::withCount(['posts' => fn ($q) => $q->published()])
            ->orderByDesc('posts_count')->get();
        $popularTags = Tag::withCount(['posts' => fn ($q) => $q->published()])
            ->orderByDesc('posts_count')->limit(15)->get();

        // The category image becomes the preview image when the page is shared
        $seoArgs = [
            'title'       => $category->name . ' — Articles',
            'description' => $category->description
                ?? 'Browse ' . $posts->total() . ' articles in the ' . $category->name . ' category on ' . config('app.name') . '.',
            'type'        => 'website',
        ];

        if ($category->image_url) {
            $seoArgs['image'] = $category->image_url;
        }

        $seo = $this->buildSeo(...$seoArgs);

        return view('frontend.category', compact('category', 'posts', 'categories', 'popularTags', 'seo'));
    }
}
