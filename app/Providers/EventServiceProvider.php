<?php

declare(strict_types=1);

namespace Modules\Blog\Providers;

use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

// use SocialiteProviders\Auth0\Auth0ExtendSocialite;
// use SocialiteProviders\Manager\SocialiteWasCalled;

class EventServiceProvider extends ServiceProvider
{
    public string $name = 'Blog';

    /**
     * The event to listener mappings for the application.
     *
     * @var array<string, array<int, string>>
     */
    protected $listen = [
        Registered::class => [
            // ProfileRegisteredListener::class,
        ],

        // SocialiteWasCalled::class => [
        //     Auth0ExtendSocialite::class.'@handle',
        // ],
        Login::class => [
            // LoginListener::class,
        ],
        // Logout::class => [
        //     LogoutListener::class,
        // ],
    ];

    /**
     * Il listener che invia l'email di verifica lo registra una volta sola l'app: ogni provider di eventi di Laravel
     * lo aggiungerebbe di nuovo, e chi si registra senza email verificata riceverebbe un'email per ogni modulo.
     */
    protected function configureEmailVerification(): void {}
}
