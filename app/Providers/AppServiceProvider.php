<?php

namespace App\Providers;

use App\Models\BhpItem;
use App\Models\BhpStockOpname;
use App\Models\BhpTransaction;
use App\Models\Disposition;
use App\Models\Employee;
use App\Models\GeneralLetter;
use App\Models\Guest;
use App\Models\IncomingLetter;
use App\Models\OfficialTravel;
use App\Models\OutgoingLetter;
use App\Policies\BhpPolicy;
use App\Policies\BukuTamuPolicy;
use App\Policies\DisposisiPolicy;
use App\Policies\EmployeePolicy;
use App\Policies\SuratKeluarPolicy;
use App\Policies\SuratMasukPolicy;
use App\Policies\SuratPerjalananDinasPolicy;
use App\Policies\SuratUmumPolicy;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale(config('app.locale', 'id'));

        Gate::policy(IncomingLetter::class, SuratMasukPolicy::class);
        Gate::policy(OutgoingLetter::class, SuratKeluarPolicy::class);
        Gate::policy(OfficialTravel::class, SuratPerjalananDinasPolicy::class);
        Gate::policy(GeneralLetter::class, SuratUmumPolicy::class);
        Gate::policy(Disposition::class, DisposisiPolicy::class);
        Gate::policy(Guest::class, BukuTamuPolicy::class);
        Gate::policy(Employee::class, EmployeePolicy::class);
        Gate::policy(BhpItem::class, BhpPolicy::class);
        Gate::policy(BhpTransaction::class, BhpPolicy::class);
        Gate::policy(BhpStockOpname::class, BhpPolicy::class);

        RateLimiter::for('login', function (Request $request) {
            $key = Str::transliterate(Str::lower($request->string('email')).'|'.$request->ip());

            return Limit::perMinute(5)->by($key)->response(function (Request $request, array $headers) {
                $retryAfter = $headers['Retry-After'] ?? 60;

                return back()->withErrors([
                    'email' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$retryAfter} detik.",
                ])->onlyInput('email');
            });
        });

        RateLimiter::for('kiosk-submit', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip())->response(function (Request $request, array $headers) {
                $retryAfter = $headers['Retry-After'] ?? 60;

                return back()->withErrors([
                    'kiosk' => "Terlalu banyak pengiriman data dari perangkat ini. Silakan tunggu {$retryAfter} detik.",
                ])->withInput();
            });
        });
    }
}
