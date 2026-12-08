<?php

declare(strict_types=1);

namespace Pest\Browser\Api;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire as LivewireFacade;

final readonly class Livewire
{
    /**
     * Tests a Livewire component with the given name and parameters.
     *
     * @param  array<string, mixed>  $parameters
     */
    public static function test(Component|string $name, array $parameters = []): TestableLivewire
    {
        // A Component instance goes to Livewire as is: it registers the object
        // under a random name. Passing $name::class would hand an anonymous
        // class name (with a NUL byte) to the Finder, and is_dir() throws a
        // ValueError on NUL bytes since PHP 8.6. An anonymous class name given
        // as a string is registered under an alias for the same reason.
        if (is_string($name) && str_contains($name, "\0") && is_subclass_of($name, Component::class)) {
            $alias = 'pest-browser-'.hash('sha256', $name);
            LivewireFacade::component($alias, $name);
            $name = $alias;
        }

        $testable = Testable::create(
            $name,
            $parameters,
        );

        /** @var Component $component */
        $component = $testable->instance();

        $componentId = $component->id();
        assert(is_string($componentId));

        $routeName = '/pest/livewire-visit/'.$componentId;

        Route::get($routeName, function () use ($testable) {
            $html = $testable->html();

            return Blade::render(<<<HTML
                <html>
                    <head>
                        @livewireStyles
                    </head>
                    <body>
                        @livewireScripts

                        $html
                    </body>
                    </html>
                HTML,
            );

        })->middleware('web');

        return new TestableLivewire(
            visit($routeName), $componentId,
        );
    }
}
