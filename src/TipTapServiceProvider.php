<?php

namespace LaveroAdmin\Admin\TipTap;

use Illuminate\Support\ServiceProvider;
use LaveroAdmin\Admin\Admin;
use LaveroAdmin\Admin\Form;

class TipTapServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        if (!TipTap::boot()) {
            return;
        }

        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'lavero-admin-tiptap');

        Admin::booting(function () {
            Form::extend('tiptap', Editor::class);
        });
    }
}
