import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  server: {
    host: true,
    hmr: {
      host: '127.0.0.1', // what the browser connects to
      clientPort: 5173,
      protocol: 'ws'
    },
    cors: true,
    port: 5173,
    strictPort: true
  },
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true
    }),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false
        }
      }
    })
  ]
})
