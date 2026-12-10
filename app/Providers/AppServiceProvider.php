<?php

namespace App\Providers;

use App\Models\User;
use App\Support\Site;
use Dedoc\Scramble\Scramble;
use Dedoc\Scramble\Support\Generator\OpenApi;
use Dedoc\Scramble\Support\Generator\SecurityScheme;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Http\Kernel;
use Illuminate\Http\Request;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;
use Inertia\Inertia;
use Symfony\Component\Mime\Address;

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
        // Sender name of every email = the shop name from Site settings (not APP_NAME).
        Event::listen(function (MessageSending $event) {
            $from = $event->message->getFrom()[0] ?? null;
            if ($from && $from->getAddress() === config('mail.from.address')) {
                $event->message->from(new Address($from->getAddress(), Site::name()));
            }
        });

        // Public storefront forms (contact, newsletter, checkout, coupon codes): per form and visitor IP.
        RateLimiter::for('storefront-forms', fn (Request $request) => Limit::perMinute(6)->by($request->route()?->getName().'|'.$request->ip()));

        /** @var Kernel $kernel */
        $kernel = app()->make(Kernel::class);

        Vite::prefetch(concurrency: 3);

        Gate::guessPolicyNamesUsing(function (string $modelClass) {
            $prefix = request()->route()?->getPrefix();

            if (str_starts_with($prefix, 'api/v1')) {
                $namespace = 'App\\Policies\\V1\\';
            } else {
                $namespace = 'App\\Policies\\';
            }

            return $namespace.class_basename($modelClass).'Policy';

        });

        Inertia::share([
            // Add this
            'appUrl' => config('app.url'),
            'lang' => fn () => json_decode(file_get_contents(
                lang_path(app()->getLocale().'.json')
            ), true),
            'locale' => app()->getLocale(),
        ]);

        Gate::define('viewApiDocs', function (User $user) {
            return in_array($user->email, ['super_admin@gmail.com']);
        });

        Scramble::configure()
            ->withDocumentTransformers(function (OpenApi $openApi) {
                $openApi->secure(
                    SecurityScheme::http('bearer')
                );
            });
    }
}
