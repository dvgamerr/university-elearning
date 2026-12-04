import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';

const entry = 'resources/js/app.js';

export default defineConfig(({ command, mode }) => ({
    plugins: [
        vue(),
        command === 'serve' && laravel({ input: entry, refresh: true }),
    ],
    publicDir: false,
    define: {
        'process.env.NODE_ENV': JSON.stringify(mode === 'production' ? 'production' : 'development'),
    },
    build: {
        // The PHP image serves committed assets alongside public/index.php.
        outDir: 'public',
        emptyOutDir: false,
        lib: {
            entry,
            name: 'UniversityElearning',
            formats: ['iife'],
            fileName: () => 'js/app.js',
            cssFileName: 'css/app',
        },
        license: { fileName: 'js/app.js.LICENSE.txt' },
        minify: mode === 'production',
        watch: mode === 'polling' ? { watcher: { usePolling: true } } : null,
    },
}));
