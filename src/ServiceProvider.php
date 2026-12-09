<?php

namespace Properti\StylePreview;

use Statamic\Providers\AddonServiceProvider;
use Properti\StylePreview\Fieldtypes\StylePreviewFieldtype;

class ServiceProvider extends AddonServiceProvider
{
    protected $vite = [
        'input' => [
            'resources/js/cp.js',
        ],
        'publicDirectory' => 'resources/dist',
    ];

    public function bootAddon()
    {
        StylePreviewFieldtype::register();
    }
}
