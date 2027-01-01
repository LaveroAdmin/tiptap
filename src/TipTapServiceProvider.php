<?php

namespace LaveroAdmin\Admin\TipTap;

use Illuminate\Support\ServiceProvider;
use LaveroAdmin\Admin\Admin;
use LaveroAdmin\Admin\Form;

/**
 * Service provider registering views, translations, publishing, and the TipTap form field.
 */
class TipTapServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the TipTap extension services.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'lavero-admin-tiptap');
        $this->loadTranslationsFrom(__DIR__ . '/../resources/lang', 'lavero-admin-tiptap');

        $this->registerPublishing();

        if (!TipTap::boot()) {
            return;
        }

        Admin::booting(function () {
            Form::extend('tiptap', Editor::class);
        });
    }

    /**
     * Register publishable resources for safe customization.
     *
     * @return void
     */
    protected function registerPublishing(): void
    {
        $langPath = function_exists('lang_path')
            ? lang_path('vendor/lavero-admin-tiptap')
            : resource_path('lang/vendor/lavero-admin-tiptap');

        $this->publishes([
            __DIR__ . '/../resources/views' => resource_path('views/vendor/lavero-admin-tiptap'),
        ], 'lavero-admin-tiptap-views');

        $this->publishes([
            __DIR__ . '/../resources/lang' => $langPath,
        ], 'lavero-admin-tiptap-lang');
    }
}
