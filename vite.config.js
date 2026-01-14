import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js', 
                'resources/js/registro/estadisticas.js', 
                'resources/js/registro/registro.js', 'resources/js/layout.js', 
                'resources/css/registro/estadisticas.css', 'resources/css/registro/registro.css', 
                        'resources/css/layout.css'],
            refresh: true,
        }),
    ],
});
