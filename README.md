# properti/style-preview

A Statamic 6 fieldtype (`style_preview`) that shows an HTML preview styled with
the values of sibling fields, e.g. a colour theme preview next to its colour
pickers. Used by the Properti foundation's settings globals.

```yaml
handle: default_preview
field:
  type: style_preview
  source_fields: 'default_background,default_textcolor'
  template: '<div style="background: {{ default_background }}; color: {{ default_textcolor }}">Title</div>'
```

The preview stores nothing (`preview_only`, on by default).

## Development

The built CP script in `resources/dist` is committed, so sites need no build
step. After changing anything in `resources/js`:

```sh
composer install   # provides vendor/statamic/cms for the @statamic/cms imports
npm install
npm run build
```

Commit `resources/dist` with the change, then tag a release.
