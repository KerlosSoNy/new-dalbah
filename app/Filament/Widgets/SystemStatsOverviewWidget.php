<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\BlockContent;
use App\Models\Category;
use App\Models\ContactRequest;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\GalleryItem;
use App\Models\JobAnnouncement;
use App\Models\JobAnnouncementApplication;
use App\Models\OurService;
use App\Models\Page;
use App\Models\Testimonial;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\DB;

class SystemStatsOverviewWidget extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    /**
     * @var int | array<string, ?int> | null
     */
    protected int | array | null $columns = 4;

    protected function getStats(): array
    {
        return [
            // Content Management Stats
            Stat::make(__('system_status_overview_widget.total_articles'), Article::count())
                ->description(__('system_status_overview_widget.active_articles') . ': ' . Article::where('is_active', true)->count())
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),

            Stat::make(__('system_status_overview_widget.total_categories'), Category::count())
                ->description(__('system_status_overview_widget.active_categories') . ': ' . Category::where('is_active', true)->count())
                ->descriptionIcon('heroicon-m-tag')
                ->color('info'),

            Stat::make(__('system_status_overview_widget.total_pages'), Page::count())
                ->description(__('system_status_overview_widget.active_pages') . ': ' . Page::where('is_published', true)->count())
                ->descriptionIcon('heroicon-m-document')
                ->color('warning'),

            // Media & Gallery Stats
            // Stat::make(__('system_status_overview_widget.total_galleries'), Gallery::count())
            //     ->description(__('system_status_overview_widget.active_galleries') . ': ' . Gallery::where('is_published', true)->count())
            //     ->descriptionIcon('heroicon-m-photo')
            //     ->color('success'),

            // Stat::make(__('system_status_overview_widget.gallery_items'), GalleryItem::count())
            //     ->description(__('system_status_overview_widget.gallery_items_description'))
            //     ->descriptionIcon('heroicon-m-photo')
            //     ->color('info'),

            Stat::make(__('system_status_overview_widget.total_block_contents'), BlockContent::count())
                ->description(__('system_status_overview_widget.active_block_contents') . ': ' . BlockContent::where('active', true)->count())
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('warning'),

            // // Job & Recruitment Stats
            // Stat::make(__('system_status_overview_widget.total_job_announcements'), JobAnnouncement::count())
            //     ->description(__('system_status_overview_widget.active_job_announcements') . ': ' . JobAnnouncement::where('is_published', true)->count())
            //     ->descriptionIcon('heroicon-m-briefcase')
            //     ->color('success'),

            // Stat::make(__('system_status_overview_widget.total_job_announcement_applications'), JobAnnouncementApplication::count())
            //     ->description(__('system_status_overview_widget.active_job_announcement_applications') . ': ' . JobAnnouncementApplication::where('status', '!=', 'pending')->count())
            //     ->descriptionIcon('heroicon-m-user-plus')
            //     ->color('info'),

            // Stat::make(__('system_status_overview_widget.urgent_jobs'), JobAnnouncement::where('need_level', 'urgent')->count())
            //     ->description(__('system_status_overview_widget.urgent_jobs_description'))
            //     ->descriptionIcon('heroicon-m-exclamation-triangle')
            //     ->color('danger'),

            // Services & Support Stats
            Stat::make(__('system_status_overview_widget.total_services'), OurService::count())
                ->description(__('system_status_overview_widget.active_services') . ': ' . OurService::where('active', true)->count())
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('success'),

            Stat::make(__('system_status_overview_widget.total_faqs'), Faq::count())
                ->description(__('system_status_overview_widget.active_faqs') . ': ' . Faq::where('is_active', true)->count())
                ->descriptionIcon('heroicon-m-question-mark-circle')
                ->color('info'),

            Stat::make(__('system_status_overview_widget.total_testimonials'), Testimonial::count())
                ->description(__('system_status_overview_widget.active_testimonials') . ': ' . Testimonial::where('active', true)->count())
                ->descriptionIcon('heroicon-m-chat-bubble-left-right')
                ->color('warning'),

            // User & Contact Stats
            Stat::make(__('system_status_overview_widget.total_users'), User::count())
                ->description(__('system_status_overview_widget.verified_users') . ': ' . User::whereNotNull('email_verified_at')->count())
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),

            Stat::make(__('system_status_overview_widget.total_contact_requests'), ContactRequest::count())
                ->description(__('system_status_overview_widget.recent_contact_requests') . ': ' . ContactRequest::where('created_at', '>=', now()->subDays(7))->count())
                ->descriptionIcon('heroicon-m-envelope')
                ->color('info'),

            // System Performance Stats
            Stat::make(__('system_status_overview_widget.database'), $this->getDatabaseSize())
                ->description(__('system_status_overview_widget.database_size_description'))
                // ->descriptionIcon('heroicon-m-database')
                ->color('warning'),

            Stat::make(__('system_status_overview_widget.system_health'), $this->getSystemHealth())
                ->description(__('system_status_overview_widget.system_health_description'))
                ->descriptionIcon('heroicon-m-heart')
                ->color('success'),
        ];
    }

    private function getDatabaseSize(): string
    {
        try {
            $database = env('DB_DATABASE');
            $result = DB::select("
                SELECT
                    ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS size_mb
                FROM
                    information_schema.tables
                WHERE
                    table_schema = ?
            ", [$database]);

            $sizeMb = $result[0]->size_mb ?? null;

            if ($sizeMb === null) {
                return 'N/A';
            }

            if ($sizeMb >= 1024) {
                $sizeGb = round($sizeMb / 1024, 2);
                return $sizeGb . ' GB';
            }

            return $sizeMb . ' MB';
        } catch (\Exception $e) {
            return 'N/A';
        }
    }

    private function getSystemHealth(): string
    {
        $totalItems = Article::count() + Category::count() + Page::count() +
            +OurService::count() + Faq::count() + Testimonial::count();

        $activeItems = Article::where('is_active', true)->count() +
            Category::where('is_active', true)->count() +
            Page::where('is_published', true)->count() +
            // Gallery::where('is_published', true)->count() +
            // JobAnnouncement::where('is_published', true)->count() +
            OurService::where('active', true)->count() +
            Faq::where('is_active', true)->count() +
            Testimonial::where('active', true)->count();

        if ($totalItems === 0) {
            return '100%';
        }

        $healthPercentage = round(($activeItems / $totalItems) * 100);
        return $healthPercentage . '%';
    }
}
