<?php

namespace Framework\UiScaffold;

use Framework\UiScaffold\Runtime\ButtonComponent;
use Framework\UiScaffold\Runtime\InputComponent;
use Framework\UiScaffold\Runtime\UiComponentRegistry;
use Illuminate\Support\ServiceProvider;
use Framework\UiScaffold\Console\PublishUiCommand;
use Framework\UiScaffold\Console\GenerateFromYamlCommand;

class UiScaffoldServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        /**
         * Load package helpers (datatable(), button(), etc)
         */
        $helperPath = __DIR__ . '/helpers.php';
        if (file_exists($helperPath)) {
            require_once $helperPath;
        }
    }

    public function boot(): void
    {
        /**
         * Load package views (ui components, datatables, etc)
         *
         * They will be referenced as:
         *   ui-scaffold::datatable
         *   ui-scaffold::button
         *   etc
         */
        $this->loadViewsFrom(resource_path('vendor/ui-scaffold'), 'ui-scaffold');
        UiComponentRegistry::register('button', ButtonComponent::class);
        UiComponentRegistry::register('input', InputComponent::class);
        /**
         * Publish UI components into the host Laravel project
         * This is what mimics Laravel's pagination publishing.
         */
        if ($this->app->runningInConsole()) {

            $this->publishes([
                __DIR__ . '/../resources/ui' => resource_path('vendor/ui-scaffold'),
            ], 'ui-scaffold-ui');

            /**
             * Register artisan commands
             */
            $this->commands([
                PublishUiCommand::class,
                GenerateFromYamlCommand::class,
            ]);
        }

        /**
         * Load generated UI registry if present
         * This is where YAML → runtime binding happens.
         */
        $generatedRegistry = app_path('UiScaffold/registry.php');

        if (file_exists($generatedRegistry)) {
            require_once $generatedRegistry;
        }
    }
}
