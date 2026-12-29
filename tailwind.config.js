import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/js/**/*.js',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        brand: {
          primary: 'rgb(var(--c-primary) / <alpha-value>)',
          glow: 'rgb(var(--c-accent) / <alpha-value>)',
          dark: 'rgb(var(--c-bg) / <alpha-value>)',
          card: 'rgb(var(--c-card) / <alpha-value>)',
          muted: '#A9BDB2',
          white: '#F4F7F5',
          border: 'rgb(var(--c-primary) / 0.16)',
        },
      },
      fontFamily: {
        sans: ['IBM Plex Sans Arabic', 'Tahoma', 'sans-serif'],
        brand: ['Montserrat', 'Arial', 'sans-serif'],
      },
    },
  },
  plugins: [
    forms,
    typography,
  ],
}

