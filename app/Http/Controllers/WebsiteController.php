<?php

namespace App\Http\Controllers;

use App\Http\Resources\ArticleResource;
use App\Http\Resources\BlockContentResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\ManufacturingStageGalleryResource;
use App\Http\Resources\ManufacturingStageResource;
use App\Http\Resources\NewsSliderContentResource;
use App\Http\Resources\OurServiceDetailsResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TestimonialResource;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContactRequest;
use App\Models\Faq;
use App\Models\ManufacturingStage;
use App\Models\ManufacturingStageGallery;
use App\Models\NewsSliderContent;
use App\Models\OurService;
use App\Models\Page;
use App\Models\Product;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;

class WebsiteController extends Controller
{
    //
    public function changeLanguage($locale)
    {
        // $languages = array_keys(config('app.locales'));
        $languages = ['en', 'ar'];
        if ($locale && in_array($locale, $languages)) {
            App::setLocale($locale);
            Session::put('lang', $locale);
            Session::save();

            return redirect()->back()->with('locale', $locale);
        } else {
            return redirect()->back();
        }
    }

    public function indexHomePage(Request $request)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'home');

        // Check if the requested page is available.
        $page = $this->getPageContents($language, $pageKey);

        if (!$page) {
            abort(404, 'Page not found');
        }

        $newsSliderContents = NewsSliderContent::where('is_active', true)
            ->orderBy('order', 'asc')
            ->get();

        return Inertia::render('home', [
            'contents' => BlockContentResource::collection($page->contents),
            'news_slider_contents' => NewsSliderContentResource::collection($newsSliderContents),
        ]);
    }

    public function indexArticlesPage(Request $request)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'articles');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            abort(404, 'Page not found');
        }

        $categories = Category::where('type', 'article')
            ->where('is_active', true)
            ->whereHas('articles', function ($query) use ($language) {
                $query->where('is_active', true)
                    ->whereJsonContains('content', ['language' => $language]);
            })
            ->get();

        $articles = Article::query()
            ->whereJsonContains('content', ['language' => $language])
            ->where('is_active', true)
            ->withWhereHas('category', function ($query) {
                $query->where('is_active', true);
            })
            ->whereNotNull('published_at')
            ->orderBy('is_featured', 'desc')
            ->orderBy('is_popular', 'desc')
            ->orderBy('published_at', 'desc')
            ->get();

        return Inertia::render('articles/articles', [
            'contents' => BlockContentResource::collection($page->contents),
            'categories' => CategoryResource::collection($categories),
            'articles' => ArticleResource::collection($articles),
        ]);
    }

    public function indexArticlesByCategory(Request $request, $categorySlug)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'articles');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            abort(404, 'Page not found');
        }

        $categories = Category::where('type', 'article')
            ->where('is_active', true)
            ->get();

        $category = $categories->where('slug', $categorySlug)->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        // Apply cache - 24 hours
        $articles = Cache::remember('articles_by_category_' . $category->slug, 60 * 60 * 24, function () use ($category, $language) {
            return Article::query()
                ->where('is_active', true)
                ->whereJsonContains('content', ['language' => $language])
                ->whereHas('category', function ($query) use ($category) {
                    $query->where('is_active', true)
                        ->where('type', 'article')
                        ->where('slug', $category->slug);
                })
                ->whereNotNull('published_at')
                ->orderBy('is_featured', 'desc')
                ->orderBy('is_popular', 'desc')
                ->orderBy('published_at', 'desc')
                ->get();
        });

        return Inertia::render('articles/articles', [
            'selected_category' => new CategoryResource($category),
            'contents' => BlockContentResource::collection($page->contents),
            'categories' => CategoryResource::collection($categories),
            'articles' => ArticleResource::collection($articles),
        ]);
    }

    public function indexArticleBySlug(Request $request, $slug)
    {
        $language = Session::get('lang', 'ar');
        $article = Article::where('slug', $slug)
            ->with('category')
            ->where('is_active', true)
            ->whereJsonContains('content', ['language' => $language])
            ->first();

        if (!$article) {
            abort(404, 'Article not found');
        }

        // Apply cache - 24 hours
        $relatedArticles = Cache::remember('related_articles', 60 * 60 * 24, function () use ($article, $language) {
            return Article::query()
                ->where('is_active', true)
                ->whereJsonContains('content', ['language' => $language])
                ->where('category_id', $article->category_id)
                ->where('id', '!=', $article->id)
                ->orderBy('is_featured', 'desc')
                ->orderBy('is_popular', 'desc')
                ->orderBy('published_at', 'desc')
                ->limit(3)
                ->get();
        });

        return Inertia::render('articles/oneArticle/oneArticle', [
            'article' => new ArticleResource($article),
            'related_articles' => ArticleResource::collection($relatedArticles),
        ]);
    }

    public function indexFaqsPage(Request $request)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'faqs');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            abort(404, 'Page not found');
        }

        // Apply cache - 24 hours
        $featuredFaqs = Cache::remember('featured_faqs', 60 * 60 * 24, function () {
            return  Faq::query()
                ->where('is_active', true)
                ->where('is_featured', true)
                ->where('target', 'general')
                ->withWhereHas('category', function ($query) {
                    $query->where('is_active', true)
                        ->where('type', 'faq');
                })
                ->orderBy('sort_order', 'asc')
                ->limit(6)
                ->get();
        });

        // Apply cache - 24 hours
        $faqs = Cache::remember('faqs', 60 * 60 * 24, function () {
            return Faq::query()
                ->where('is_active', true)
                ->where('is_featured', false)
                ->where('target', 'general')
                ->withWhereHas('category', function ($query) {
                    $query->where('is_active', true)
                        ->where('type', 'faq');
                })
                ->orderBy('sort_order', 'asc')
                ->get();
        });

        return Inertia::render('faq/faq', [
            'contents' => BlockContentResource::collection($page->contents),
            'featured_faqs' => FaqResource::collection($featuredFaqs),
            'faqs' => FaqResource::collection($faqs),
        ]);
    }

    public function indexContactPage(Request $request)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'contact');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            abort(404, 'Page not found');
        }

        return Inertia::render('contactUs/contactUs', [
            'contents' => BlockContentResource::collection($page->contents),
        ]);
    }

    public function storeContactRequest(Request $request)
    {
        ($request->all());
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        ContactRequest::create($request->all());

        return redirect()->back()->with('success', 'Contact request submitted successfully');
    }

    // public function indexGalleries(Request $request)
    // {
    //     $language = Session::get('lang', 'ar');
    //     $pageKey = $request->header('X-Current-Page', 'gallery');

    //     $page = $this->getPageContents($language, $pageKey);
    //     if (!$page) {
    //         abort(404, 'Page not found');
    //     }

    //     $categories = Category::where('type', 'gallery')
    //         ->where('is_active', true)
    //         ->whereHas('galleries', function ($query) {
    //             $query->where('is_published', true);
    //         })
    //         ->get();

    //     $galleries = Gallery::where('is_published', true)
    //         ->withWhereHas('items', function ($query) {
    //             $query->where('is_published', true)
    //                 ->orderBy('sort_order', 'asc');
    //         })
    //         ->with(['category'])
    //         ->withCount('items')
    //         ->orderBy('published_at', 'desc')
    //         ->get();

    //     // return response()->json([
    //     //     'categories' => CategoryResource::collection($categories),
    //     //     'galleries' => GalleryResource::collection($galleries),
    //     // ]);

    //     return Inertia::render('gallery/gallery', [
    //         'contents' => BlockContentResource::collection($page->contents),
    //         'categories' => CategoryResource::collection($categories),
    //         'galleries' => GalleryResource::collection($galleries),
    //     ]);
    // }

    // public function indexGalleriesByCategory(Request $request, $slug)
    // {
    //     $language = Session::get('lang', 'ar');
    //     $pageKey = $request->header('X-Current-Page', 'gallery');

    //     $page = $this->getPageContents($language, $pageKey);
    //     if (!$page) {
    //         abort(404, 'Page not found');
    //     }

    //     $categories = Category::where('type', 'gallery')
    //         ->where('is_active', true)
    //         ->whereHas('galleries', function ($query) {
    //             $query->where('is_published', true);
    //         })
    //         ->get();

    //     $selectedCategory = $categories->where('slug', $slug)->first();

    //     $galleries = Gallery::query()
    //         ->has('items')
    //         ->where('is_published', true)
    //         ->withCount('items')
    //         ->withWhereHas('category', function ($query) use ($slug) {
    //             $query->where('is_active', true)
    //                 ->where('type', 'gallery')
    //                 ->where('slug', $slug);
    //         })
    //         ->withWhereHas('items', function ($query) {
    //             $query->where('is_published', true);
    //         })
    //         ->orderBy('published_at', 'desc')
    //         ->get();

    //     // return response()->json([
    //     //     'gallery' => new GalleryResource($gallery),
    //     // ]);

    //     return Inertia::render('gallery/gallery', [
    //         'contents' => BlockContentResource::collection($page->contents),
    //         'selected_category' => new CategoryResource($selectedCategory),
    //         'categories' => CategoryResource::collection($categories),
    //         'galleries' => GalleryResource::collection($galleries),
    //     ]);
    // }

    public function indexOurServiceBySlug(Request $request, $slug)
    {
        $language = Session::get('lang', 'ar');
        $ourService = OurService::query()
            ->where('slug', $slug)
            ->where('active', true)
            // ->withAvg('testimonials', 'rating')
            // ->withWhereHas('faqs', function ($query) use ($language) {
            //     $query->where('is_active', true)
            //         ->where('target', 'service')
            //         ->orderBy('sort_order', 'asc');
            // })
            // ->withWhereHas('testimonials', function ($query) {
            //     $query->where('active', true)
            //         ->orderBy('rating', 'desc')
            //         ->orderBy('position', 'asc');
            // })
            // ->whereJsonContains('stages', ['language' => $language])
            // ->whereJsonContains('steps', ['language' => $language])
            ->whereJsonContains('features', ['language' => $language])
            // ->whereJsonContains('target_audience', ['language' => $language])
            // ->whereJsonContains('why_choose_us', ['language' => $language])
            ->first();

        if (!$ourService) {
            abort(404, 'Our service not found');
        }

        // return response()->json([
        //     'our_service' => new OurServiceDetailsResource($ourService),
        // ]);
        return Inertia::render('service/service', [
            'service' => new OurServiceDetailsResource($ourService),
        ]);
    }

    public function indexAboutUsPage(Request $request)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'aboutus');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            abort(404, 'Page not found');
        }

        $teamMembers = TeamMember::where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();

        $testimonials = Testimonial::where('active', true)
            ->where('service_id', null)
            ->orderBy('rating', 'desc')
            ->orderBy('position', 'asc')
            ->get();

        return Inertia::render('aboutus/aboutus', [
            'contents' => BlockContentResource::collection($page->contents),
            'team_members' => TeamMemberResource::collection($teamMembers),
            'testimonials' => TestimonialResource::collection($testimonials),
        ]);
    }

    public function indexCategoriesPage(Request $request)
    {

        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'categories');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            // abort(404, 'Page not found');
        }

        $categories = Category::where('type', 'product')
            ->where('is_active', true)
            ->whereHas('products', function ($query) {
                $query->where('is_published', true)
                    ->where('published_at', '!=', null)
                    ->whereHas('items', function ($query) {
                        $query->where('is_published', true)
                            ->orderBy('is_featured', 'desc');
                    });
            })
            ->orderBy('sort_order', 'asc')
            ->withCount('products')
            ->get();

        return Inertia::render('categories/categories', [
            'contents' => BlockContentResource::collection($page->contents),
            'categories' => CategoryResource::collection($categories),
        ]);
    }

    public function indexCategoriesBySlug(Request $request, $slug)
    {
        $language = Session::get('lang', 'ar');
        $category = Category::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$category) {
            abort(404, 'Category not found');
        }

        $products = Product::where('category_id', $category->id)
            ->where('is_published', true)
            ->where('published_at', '!=', null)
            ->withWhereHas('items', function ($query) {
                $query->where('is_published', true)
                    ->orderBy('is_featured', 'desc');
            })
            ->orderBy('sort_order', 'asc')
            ->get();

        return Inertia::render('products/products', [
            'category' => new CategoryResource($category),
            'products' => ProductResource::collection($products),
        ]);
    }

    public function indexAboutFactoryPage(Request $request)
    {
        $language = Session::get('lang', 'ar');
        $pageKey = $request->header('X-Current-Page', 'factory');

        $page = $this->getPageContents($language, $pageKey);
        if (!$page) {
            abort(404, 'Page not found');
        }

        $manufacturingStages = ManufacturingStage::where('is_active', true)
            ->withCount('galleries')
            ->whereHas('galleries', function ($query) {
                $query->where('is_published', true);
            })
            ->orderBy('order', 'asc')
            ->get();

        return Inertia::render('aboutFactory/aboutFactory', [
            'contents' => BlockContentResource::collection($page->contents),
            'manufacturing_stages' => ManufacturingStageResource::collection($manufacturingStages),
        ]);
    }

    public function indexManufacturingStageGalleriesPage(Request $request, $slug)
    {
        $language = Session::get('lang', 'ar');
        // $pageKey = $request->header('X-Current-Page', 'manufacturingStageGalleries');

        // $page = $this->getPageContents($language, $pageKey);
        // if (!$page) {
        //     abort(404, 'Page not found');
        // }

        // $manufacturingStageGallery = ManufacturingStageGallery::query()
        //     ->withWhereHas('manufacturingStage', function ($query) use ($slug) {
        //         $query->where('is_active', true)
        //             ->where('slug', $slug);
        //     })
        //     ->where('is_published', true)
        //     ->withCount('galleryItems')
        //     ->withWhereHas('galleryItems', function ($query) {
        //         $query->where('is_published', true);
        //     })
        //     ->get();

        $manufacturingStageGallery = ManufacturingStage::where('slug', $slug)
            ->where('is_active', true)
            ->withWhereHas('galleries', function ($query) {
                $query->where('is_published', true)
                    ->withCount('galleryItems')
                    ->withWhereHas('galleryItems', function ($query) {
                        $query->where('is_published', true);
                    });
            })
            ->first();

        return Inertia::render('aboutFactory/albums/albums', [
            'manufacturing_stage' =>  ManufacturingStageResource::make($manufacturingStageGallery),
        ]);
    }

    private function getPageContents(string $language, string $pageKey)
    {
        $data = Page::where('key', $pageKey)
            ->where('is_published', true)
            ->withWhereHas('contents', function ($query) use ($language) {
                $query->whereHas('language', function ($query) use ($language) {
                    $query->where('code', $language);
                })->where('active', true)
                    ->withWhereHas('section', function ($query) {
                        $query->where('is_active', true)
                            ->select(['id', 'key']);
                    })
                    ->withWhereHas('block', function ($query) {
                        $query->where('is_active', true)
                            ->select(['id', 'key']);
                    });
                // ->with(['section:id,key', 'block:id,key']);
            })
            ->first();

        return $data;
    }
}
