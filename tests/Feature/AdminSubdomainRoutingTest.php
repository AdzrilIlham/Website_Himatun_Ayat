<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Laravel\Fortify\FortifyServiceProvider;
use Tests\TestCase;

class AdminSubdomainRoutingTest extends TestCase
{
    public function test_admin_subdomain_routes_and_signed_verification_url(): void
    {
        $adminDomain = 'admin.himatunayatbandung.my.id';
        $publicDomain = 'himatunayatbandung.my.id';

        config([
            'app.url' => "https://{$publicDomain}",
            'fortify.domain' => $adminDomain,
            'fortify.prefix' => '',
            'fortify.home' => '/dashboard',
            'fortify.redirects.logout' => '/login',
        ]);

        URL::forceScheme('https');
        $this->app['url']->setRequest(Request::create("https://{$publicDomain}"));

        // Re-register routes with ADMIN_DOMAIN enabled
        Route::setRoutes(new RouteCollection);
        $this->app->register(FortifyServiceProvider::class, true);
        require base_path('routes/web.php');
        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();

        $this->assertSame("https://{$adminDomain}/dashboard", route('admin.dashboard'));
        $this->assertSame("https://{$adminDomain}/login", route('login'));
        $this->assertSame("https://{$adminDomain}/email-otp", route('admin.email-otp.show'));
        $this->assertSame("https://{$publicDomain}", route('home'));

        $user = new User(['id' => 1, 'email' => 'admin@example.test']);
        $user->id = 1;
        $verifyUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => $user->getKey(), 'hash' => sha1($user->getEmailForVerification())]
        );

        $this->assertStringStartsWith("https://{$adminDomain}/email/verify/1/", $verifyUrl);

        $this->get("https://{$adminDomain}/")
            ->assertRedirect("https://{$adminDomain}/dashboard");

        $this->get("https://{$adminDomain}/robots.txt")
            ->assertOk()
            ->assertSee('Disallow: /', false);

        $this->get("https://{$publicDomain}/login")
            ->assertRedirect("https://{$adminDomain}/login");

        $this->get("https://{$publicDomain}/admin/dashboard")
            ->assertRedirect("https://{$adminDomain}/dashboard");
    }
}
