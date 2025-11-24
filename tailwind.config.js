/** @type {import('tailwindcss').Config} */
module.exports = {
  // Asegura que las utilidades de Tailwind prevalezcan sobre Vuetify
  important: '#app',
  content: [
    './public/index.html',
    './resources/**/*.{vue,js,ts,jsx,tsx}',
  ],
  theme: {
    extend: {},
  },
  corePlugins: {
    preflight: false, // Evita que Tailwind sobreescriba estilos base de Vuetify
  },
  plugins: [],
};
