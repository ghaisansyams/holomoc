<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Inquiry;
use App\Models\Media;
use App\Models\Product;
use App\Models\Section;
use App\Models\SiteContent;

class DashboardController extends Controller
{
    /** Every number here is a live query; an empty database shows zeros and empty lists. */
    public function dashboard()
    {
        $live = Product::where('status', 1);
        $stats = [
            'products' => (clone $live)->count(),
            'published' => (clone $live)->where('publish_status', 'published')->count(),
            'drafts' => (clone $live)->where('publish_status', 'draft')->count(),
            'sections' => Section::where('status', 1)->count(),
            'categories' => Category::where('status', 1)->count(),
            'articles' => Article::where('status', 1)->count(),
            'articles_published' => Article::where('status', 1)->where('article_status', 1)->count(),
            'media' => Media::count(),
            'inquiries' => Inquiry::where('status', 1)->count(),
            'inquiries_new' => Inquiry::unread()->count(),
        ];

        $recent = collect()
            ->merge(Product::where('status', 1)->latest('updated_at')->limit(8)->get()->map(fn ($p) => ['type' => 'Product', 'title' => $p->name, 'at' => $p->updated_at, 'url' => route('admin.product.microsite', $p), 'draft' => $p->publish_status === 'draft' || $p->hasUnpublishedChanges()]))
            ->merge(Article::where('status', 1)->latest('updated_at')->limit(8)->get()->map(fn ($a) => ['type' => 'Article', 'title' => $a->name, 'at' => $a->updated_at, 'url' => route('admin.article.index'), 'draft' => $a->article_status != 1]))
            ->merge(SiteContent::latest('updated_at')->limit(8)->get()->map(fn ($d) => ['type' => 'Page content', 'title' => ucfirst($d->key), 'at' => $d->updated_at, 'url' => route('admin.cms.edit', $d->key), 'draft' => $d->hasUnpublishedChanges()]))
            ->sortByDesc('at')->take(10)->values();

        // Only things that still need a person. A product that was hidden on purpose is not one of them.
        $todo = collect([
            ['n' => SiteContent::all()->filter->hasUnpublishedChanges()->count(), 'one' => 'page has edits that are not live yet', 'many' => 'pages have edits that are not live yet', 'hint' => 'Open it and press Publish.', 'icon' => 'bi-file-earmark-text', 'url' => route('admin.cms.index')],
            ['n' => Product::where('status', 1)->whereNotNull('microsite_draft')->get()->filter->hasUnpublishedChanges()->count(), 'one' => 'product page has edits that are not live yet', 'many' => 'product pages have edits that are not live yet', 'hint' => 'Open the product and press Publish.', 'icon' => 'bi-box-seam', 'url' => route('admin.product.index')],
            ['n' => Product::where('status', 1)->doesntHave('images')->count(), 'one' => 'product has no picture', 'many' => 'products have no picture', 'hint' => 'Add one so the card is not empty.', 'icon' => 'bi-image', 'url' => route('admin.product.index')],
            ['n' => Media::where('type', 'image')->where(fn ($q) => $q->whereNull('alt')->orWhere('alt', ''))->count(), 'one' => 'image has no description', 'many' => 'images have no description', 'hint' => 'A short description helps search engines and screen readers.', 'icon' => 'bi-card-text', 'url' => route('admin.media.index')],
        ])->filter(fn ($a) => $a['n'] > 0)->values();

        $latest = Inquiry::with('product')->where('status', 1)->latest()->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recent', 'todo', 'latest'));
    }
}
