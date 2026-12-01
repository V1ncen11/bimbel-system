import tailwindcss from '@tailwindcss/vite'

// https://nuxt.com/docs/api/configuration/nuxt-config
export default defineNuxtConfig({
  compatibilityDate: '2025-07-15',
  devtools: { enabled: true },
  css: ['~/assets/css/main.css'],
  runtimeConfig: {
    public: {
      apiBaseUrl: 'http://localhost:8001',
      reverbAppKey: '',
      reverbHost: 'localhost',
      reverbPort: 8080,
      reverbScheme: 'http'
    }
  },
  vite: {
    plugins: [tailwindcss()]
  }
})
