<?php

namespace Automatio\Statamic;

use Statamic\Facades\Utility;
use Statamic\Providers\AddonServiceProvider;
use Statamic\Statamic;

class ServiceProvider extends AddonServiceProvider
{
    protected $viewNamespace = 'automatio';

    protected $scripts = [
        __DIR__.'/../resources/dist/desk.js',
        __DIR__.'/../resources/dist/section.js',
    ];

    protected $stylesheets = [
        __DIR__.'/../resources/dist/desk.css',
    ];

    public function bootAddon()
    {
        // Statamic adds the navigation item and the permission "Access Research" for a utility by itself.
        Utility::extend(function () {
            Utility::register('automatio')
                ->title('Research')
                ->navTitle('Research')
                ->icon('magnifying-glass')
                ->description('Research a question, write a draft or check a text with the Automatio agent')
                ->view(version_compare(Statamic::version(), '6', '<') ? 'automatio::page' : 'automatio::panel', fn () => ['draft' => (bool) config('statamic-automatio.collection')])
                ->routes(function ($router) {
                    $router->post('desk', DeskController::class)->name('desk');
                });
        });
    }
}
