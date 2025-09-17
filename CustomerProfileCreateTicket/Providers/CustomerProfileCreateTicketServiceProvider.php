<?php

namespace Modules\CustomerProfileCreateTicket\Providers;

use Modules\Core\Providers\BaseModuleServiceProvider;
use Modules\Core\Events\RegisterHooks;

class CustomerProfileCreateTicketServiceProvider extends BaseModuleServiceProvider
{
    public function boot()
    {
        // Load your Views folder
        $this->loadViewsFrom(__DIR__ . '/../Views', 'CustomerProfileCreateTicket');

        // Listen for FreeScout hooks
        \Event::listen(RegisterHooks::class, function ($event) {
            // Use the sidebar hook (more reliable than extra_actions)
            $event->addHook('users.show.sidebar', function ($user) {

                // DEBUG: confirm hook is firing
                \Log::info('CustomerProfileCreateTicket hook fired for user '.$user->id);

                // Render the button view
                return view('CustomerProfileCreateTicket::button', compact('user'))->render();
            });
        });
    }
}

