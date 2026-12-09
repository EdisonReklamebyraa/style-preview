<template>
    <div class="style-preview">
        <div v-html="renderedHtml"></div>
    </div>
</template>

<script>
import { FieldtypeMixin as Fieldtype } from '@statamic/cms';

export default {
    mixins: [Fieldtype],

    computed: {
        formValues() {
            return this.publishContainer.values || {};
        },

        template() {
            return this.config.template || '';
        },

        sourceHandles() {
            const raw = this.config.source_fields || '';
            return raw.split(',').map((h) => h.trim()).filter(Boolean);
        },

        templateData() {
            const data = {};
            const form = this.formValues;

            this.sourceHandles.forEach((handle) => {
                data[handle] = form[handle];
            });

            // Example color mapping
            if (data.score !== undefined) {
                data.color_for_score = this.scoreToColor(data.score);
            }

            return data;
        },

        renderedHtml() {
            return this.interpolateTemplate(this.template, this.templateData);
        },
    },

    methods: {
        interpolateTemplate(template, data) {
            return template.replace(/{{\s*([\w.]+)\s*}}/g, (match, key) => {
                return key in data && data[key] != null ? data[key] : '';
            });
        },

        scoreToColor(score) {
            const s = Number(score);
            if (isNaN(s)) return '#ddd';

            const ratio = Math.max(0, Math.min(100, s)) / 100;
            const r = Math.round(255 * (1 - ratio));
            const g = Math.round(180 * ratio);
            return `rgb(${r}, ${g}, 90)`;
        },
    },
};
</script>

<style scoped>
.style-preview {
    padding: 0.5rem 0;
}
</style>
