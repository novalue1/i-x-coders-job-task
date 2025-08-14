<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Collection;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Constants\HeaderKeysConstants;
use App\Constants\ApiMessagesConstants;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response as SymfonyResponse;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->registerSingletonServices();
        $this->registerLocalServices();
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        
        $this->enforceHttps();
        
        $this->configureEloquent();
        
        $this->registerResponseMacros();
        
        $this->registerCollectionMacros();
        
        $this->registerRequestMacros();
        
        $this->configurePagination();

        $this->configureJsonResources();

        $this->configureComposerViews();
    }

    private function registerSingletonServices(): void
    {
    }

    private function registerLocalServices(): void
    {}

    private function configureEloquent(): void
    {
        if (App::isLocal()) {
            Model::preventLazyLoading();
        }
        
        Model::preventSilentlyDiscardingAttributes();
        
        Model::preventAccessingMissingAttributes();
    }

    private function registerResponseMacros(): void
    {
        Response::macro('success', fn($data = null, string $message = null, int $code = SymfonyResponse::HTTP_OK) => 
            Response::json([
                'success' => true,
                'message' => $message ?? __(ApiMessagesConstants::SUCCESS),
                'data' => $data,
                'timestamp' => now()->toISOString(),
                'request_id' => Request::header(HeaderKeysConstants::REQUEST_ID, uniqid()),
            ], $code)
        );

        Response::macro('error', fn(string $message = null, int $code = SymfonyResponse::HTTP_BAD_REQUEST, $errors = null) => 
            Response::json([
                'success' => false,
                'message' => $message ?? __(ApiMessagesConstants::SERVER_ERROR),
                'errors' => $errors,
                'timestamp' => now()->toISOString(),
                'request_id' => Request::header(HeaderKeysConstants::REQUEST_ID, uniqid()),
            ], $code)
        );

        Response::macro('created', fn($data = null, string $message = null) => 
            Response::success($data, $message ?? __(ApiMessagesConstants::CREATED), SymfonyResponse::HTTP_CREATED)
        );

        Response::macro('updated', fn($data = null, string $message = null) => 
            Response::success($data, $message ?? __(ApiMessagesConstants::UPDATED), SymfonyResponse::HTTP_OK)
        );

        Response::macro('deleted', fn(string $message = null) => 
            Response::success(null, $message ?? __(ApiMessagesConstants::DELETED), SymfonyResponse::HTTP_OK)
        );

        Response::macro('notFound', fn(string $message = null) => 
            Response::error($message ?? __(ApiMessagesConstants::NOT_FOUND), SymfonyResponse::HTTP_NOT_FOUND)
        );

        Response::macro('unauthorized', fn(string $message = null) => 
            Response::error($message ?? __(ApiMessagesConstants::UNAUTHORIZED), SymfonyResponse::HTTP_UNAUTHORIZED)
        );

        Response::macro('forbidden', fn(string $message = null) => 
            Response::error($message ?? __(ApiMessagesConstants::FORBIDDEN), SymfonyResponse::HTTP_FORBIDDEN)
        );

        Response::macro('validationError', fn($errors, string $message = null) => 
            Response::error($message ?? __(ApiMessagesConstants::VALIDATION_FAILED), SymfonyResponse::HTTP_UNPROCESSABLE_ENTITY, $errors)
        );

        Response::macro('tooManyRequests', fn(string $message = null) => 
            Response::error($message ?? __(ApiMessagesConstants::TOO_MANY_REQUESTS), SymfonyResponse::HTTP_TOO_MANY_REQUESTS)
        );
    }

    private function registerCollectionMacros(): void
    {
        Collection::macro('paginate', function (int $perPage = 15, int $page = null, array $options = []) {
            $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
            $results = $this->slice(($page - 1) * $perPage, $perPage)->values();
            
            return new LengthAwarePaginator(
                $results,
                $this->count(),
                $perPage,
                $page,
                array_merge($options, [
                    'path' => request()->url(),
                    'pageName' => 'page',
                ])
            );
        });

        Collection::macro('toSelectArray', fn(string $value = 'id', string $text = 'name') => 
            $this->mapWithKeys(fn($item) => [$item->$value => $item->$text])->toArray()
        );

        Collection::macro('groupByDate', fn(string $dateField = 'created_at', string $format = 'Y-m-d') => 
            $this->groupBy(fn($item) => $item->$dateField->format($format))
        );
    }

    private function registerRequestMacros(): void
    {
        Request::macro('isApiRequest', fn() => str_starts_with(request()->path(), 'api/'));

        Request::macro('wantsJsonResponse', fn() => request()->expectsJson() || request()->isApiRequest());

        Request::macro('getPerPage', fn(int $default = 15, int $max = 100) => 
            min((int) request()->query('per_page', $default), $max)
        );

        Request::macro('getSortField', fn(string $default = 'created_at') => 
            request()->query('sort_by', $default)
        );

        Request::macro('getSortOrder', function (string $default = 'desc') {
            $order = strtolower(request()->query('sort_order', $default));
            return in_array($order, ['asc', 'desc']) ? $order : $default;
        });

        Request::macro('getSearchQuery', fn() => request()->query('search', ''));

        Request::macro('hasSearch', fn() => !empty(request()->getSearchQuery()));
    }

    private function configurePagination(): void
    {
        Paginator::defaultView('pagination::bootstrap-4');
        Paginator::defaultSimpleView('pagination::simple-bootstrap-4');
    }

    private function configureJsonResources(): void
    {
        JsonResource::withoutWrapping();
    }

    private function enforceHttps(): void
    {
        if (App::isProduction()) {
            URL::forceScheme('https');
        }
    }
    
    private function configureComposerViews(): void
    {
        $composer = function ($view) {
            $user = Auth::user();
            $view->with('currentUser', $user);
        };

        View::composer(['layouts.navigation', 'layouts.app'], $composer);
    }
}