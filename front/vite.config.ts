import { fileURLToPath, URL } from 'node:url'

import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import vueDevTools from 'vite-plugin-vue-devtools'

// https://vite.dev/config/
export default defineConfig({
  plugins: [vue(), vueDevTools()],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./src', import.meta.url)),
    },
  },
  server: {
    // Reached through Caddy (php service), which also serves /api: same origin, no CORS
    host: '0.0.0.0',
    port: 5173,
    strictPort: true,
    hmr: {
      // HMR websocket goes through Caddy's public HTTPS port
      clientPort: Number(process.env.VITE_HMR_CLIENT_PORT) || undefined,
    },
  },
})
