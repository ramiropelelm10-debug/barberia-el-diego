import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'
import tailwindcss from '@tailwindcss/vite' // Configuración de Tailwind

export default defineConfig({
  plugins: [
    vue(),
    tailwindcss(), // Activa el plugin de Tailwind en el proyecto
  ],
})