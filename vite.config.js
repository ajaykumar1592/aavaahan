import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import iconifyPlugin from './vite.icons.plugin.js';

export default defineConfig({
  plugins: [
    laravel({
      input: [
        'resources/css/app.scss',
        'resources/js/app.js',
        'resources/assets/vendor/js/helpers.js',
        'resources/assets/js/config.js',
        'resources/assets/js/main.js',
        'resources/assets/vendor/libs/jquery/jquery.js',
        'resources/assets/vendor/libs/popper/popper.js',
        'resources/assets/vendor/js/bootstrap.js',
        'resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js',
        'resources/assets/vendor/js/menu.js',
        'resources/assets/vendor/fonts/iconify/iconify.css',
        'resources/assets/vendor/scss/core.scss',
        'resources/assets/css/demo.css',
        'resources/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.scss',
        'resources/assets/vendor/scss/pages/page-auth.scss',
        'resources/assets/vendor/scss/pages/page-icons.scss',
        'resources/assets/vendor/scss/pages/page-misc.scss'
      ],
      refresh: true
    }),
    iconifyPlugin()
  ]
});
