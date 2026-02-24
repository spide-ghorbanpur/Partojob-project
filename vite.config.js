import {defineConfig} from 'vite';
import laravel from 'laravel-vite-plugin';
import {VitePWA} from "vite-plugin-pwa"; // <-- import

export default defineConfig({
    base: '/',

    plugins: [
        VitePWA({
            registerType: 'autoUpdate',
            devOptions: {
                enabled: true
            },
            workbox: {
                clientsClaim: true,
                skipWaiting: true
            }
        }),
        laravel([
            'public/assets/styles/admin/admin.min.css'
        ]),
        // livewire({
        //     refresh css (tailwind ) as well
            // refresh: ['public/assets/styles/admin/admin.min.css'],
        // }),
        {
            name: 'blade',
            handleHotUpdate({ file, server }) {
                if (file.endsWith('.blade.php')) {
                    server.ws.send({
                        type: 'full-reload',
                        path: '*',
                    });
                }
            },
        }
    ],
});
