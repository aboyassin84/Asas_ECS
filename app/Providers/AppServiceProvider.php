<?php

namespace App\Providers;

use App\Models\BookStock;
use App\Models\Notification;
use App\Observers\NotificationObserver;
use App\Support\Impersonation;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();
        Notification::observe(NotificationObserver::class);

        View::composer('*', function ($view) {
            $impersonating = ! app()->runningInConsole() && Impersonation::active();
            $view->with('impersonating', $impersonating);
            $view->with('impersonatorName', $impersonating ? Impersonation::actorName() : null);
        });

        View::composer(['layouts.app', 'layouts.navigation'], function ($view) {
            $payload = [
                'lowStockCount' => 0,
                'lowStockBooks' => collect(),
            ];

            try {
                if (! Schema::hasTable('book_stocks') || ! Schema::hasTable('book_types')) {
                    $view->with($payload);

                    return;
                }

                $payload = Cache::remember('low_stock_books_nav', 60, function () {
                    $lowStockBooks = BookStock::query()
                        ->join('book_types', 'book_stocks.book_type_id', '=', 'book_types.id')
                        ->whereColumn('book_stocks.total_books', '<', 'book_types.minimum_order')
                        ->where('book_stocks.total_books', '>', 0)
                        ->select('book_stocks.*', 'book_types.name as book_type_name', 'book_types.minimum_order')
                        ->get()
                        ->map(fn ($book) => $book->toArray())
                        ->values()
                        ->all();

                    return [
                        'lowStockCount' => count($lowStockBooks),
                        'lowStockBooks' => $lowStockBooks,
                    ];
                });

                $payload['lowStockBooks'] = collect($payload['lowStockBooks'])->map(fn ($book) => (object) $book);
            } catch (Throwable) {
                // Keep the layout rendering even if stock tables are unavailable.
            }

            $view->with($payload);
        });
    }
}
