import StylePreviewFieldtype from './components/fieldtypes/StylePreviewFieldtype.vue';

Statamic.booting(() => {
    Statamic.$components.register(
        'style_preview-fieldtype',
        StylePreviewFieldtype
    );
});
