<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Inspiring;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;
use Illuminate\Support\Facades\Cache;
use App\Models\OurService;
use App\Http\Resources\OurServiceResource;
use App\Facades\SettingLevelFacade;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        [$message, $author] = str(Inspiring::quotes()->random())->explode('-');

        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'quote' => ['message' => trim($message), 'author' => trim($author)],
            'auth' => [
                'user' => $request->user(),
            ],
            'ziggy' => fn(): array => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
            'sidebarOpen' => ! $request->hasCookie('sidebar_state') || $request->cookie('sidebar_state') === 'true',
            'locale' => Session::get('lang', 'ar'),
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],
            'settings' => $this->getSettingLevel(),
            'our_services' => $this->getServices(),

        ];
    }

    private function getSettingLevel()
    {
        $settingLevel = Cache::remember('setting_level', 60 * 60 * 24, function () {
            return SettingLevelFacade::getLatestSettings();
        });

        return $settingLevel;
    }

    private function getServices()
    {
        // Apply cache
        $cacheKey = 'our_services';
        $cacheDuration = 60 * 60 * 24; // 24 hours

        $ourServices = Cache::remember($cacheKey, $cacheDuration, function () {
            return OurService::where('active', true)
                ->orderBy('order', 'asc')
                ->get(['slug', 'title_en', 'title_ar']);
        });

        return OurServiceResource::collection($ourServices);
    }
}
