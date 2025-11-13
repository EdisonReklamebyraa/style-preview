<?php

namespace Edgebranding\StylePreview;

use Statamic\Providers\AddonServiceProvider;
use Edgebranding\StylePreview\Fieldtypes\StylePreviewFieldtype;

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
