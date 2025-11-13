<?php

namespace Edgebranding\StylePreview\Fieldtypes;

use Statamic\Fields\Fieldtype;

class StylePreviewFieldtype extends Fieldtype
{
    protected $icon = 'palette';
    public $categories = ['display'];
    protected static $title = 'Style Preview';

    public function configFieldItems(): array
    {
        return [
            'template' => [
                'display' => 'HTML Template',
                'instructions' => 'Use {{ field }} and {{ color_for_field }} placeholders.',
                'type' => 'textarea',
                'default' => '<div style="background: {{ color_for_score }};">Score: {{ score }}</div>',
            ],
            'source_fields' => [
                'display' => 'Source fields (comma-separated)',
                'instructions' => 'Example: "score,label,price".',
                'type' => 'text',
            ],
            'preview_only' => [
                'display' => 'Preview Only',
                'instructions' => 'If enabled, no data is stored.',
                'type' => 'toggle',
                'default' => true,
                'width' => 50,
            ],
        ];
    }

    public function preload()
    {
        return [
            'config' => $this->config(),
        ];
    }

    public function preProcess($value)
    {
        return $value;
    }

    public function process($value)
    {
        return $this->config('preview_only', true)
            ? null
            : $value;
    }
}
