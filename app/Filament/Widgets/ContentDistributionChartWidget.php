<?php

namespace App\Filament\Widgets;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\JobAnnouncement;
use App\Models\OurService;
use App\Models\Page;
use Filament\Widgets\ChartWidget;

class ContentDistributionChartWidget extends ChartWidget
{
    protected ?string $heading = 'Content Distribution';

    protected static ?int $sort = 5;

    protected ?string $maxHeight = '400px';

    protected function getData(): array
    {
        $articles = Article::count();
        // $galleries = Gallery::count();
        // $jobs = JobAnnouncement::count();
        $services = OurService::count();
        $pages = Page::count();

        return [
            'datasets' => [
                [
                    'label' => 'Content Types',
                    // 'data' => [$articles, $galleries, $jobs, $services, $pages],
                    'data' => [$articles, $services, $pages],
                    'backgroundColor' => [
                        '#10B981', // Green for Articles
                        '#3B82F6', // Blue for Galleries
                        '#F59E0B', // Yellow for Jobs
                        '#EF4444', // Red for Services
                        '#8B5CF6', // Purple for Pages
                    ],
                    'borderColor' => [
                        '#10B981',
                        '#3B82F6',
                        '#F59E0B',
                        '#EF4444',
                        '#8B5CF6',
                    ],
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Articles', 'Galleries', 'Jobs', 'Services', 'Pages'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
