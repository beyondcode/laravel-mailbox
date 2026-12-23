<?php

namespace BeyondCode\Mailbox\Playground;

use BeyondCode\Mailbox\Facades\Mailbox;
use Illuminate\Support\ServiceProvider;

class PlaygroundServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // The app's own driver is "log". Registering the others too makes every webhook available at once.
        foreach (['mailgun', 'postmark', 'sendgrid', 'mailcare'] as $driver) {
            Mailbox::mailbox($driver)->register();
        }

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'playground');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/mailboxes.php');
    }
}
