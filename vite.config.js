import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 'resources/js/room.js'],
            assets: ['resources/images/**'],
            refresh: true,
            fonts: [
                bunny('Cherry Bomb One', {
                    weights: [400],
                    subsets: ['latin', 'latin-ext'],
                }),
                bunny('M PLUS Rounded 1c', {
                    weights: [700, 800],
                    subsets: ['latin', 'latin-ext'],
                }),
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
