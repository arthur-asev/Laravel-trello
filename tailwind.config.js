/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./app/View/Components/**/*.php", // se usar componentes Blade
    "./app/Livewire/**/*.php",         // se usar Livewire
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}