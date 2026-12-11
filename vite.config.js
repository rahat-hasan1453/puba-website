import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/home.js', 'resources/js/line-draw.js', 'resources/js/programmes.js'],
            refresh: true,
            // Fonts from the Figma text styles (EN/* = Belleza + Inter, BN/* = Noto Sans Bengali, eyebrows = Kaushan Script)
            fonts: [
                bunny('Belleza', { weights: [400] }),
                bunny('Inter', { weights: [400, 500, 600, 700] }),
                bunny('Noto Sans Bengali', { weights: [400, 500, 600] }),
                bunny('Kaushan Script', { weights: [400] }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
