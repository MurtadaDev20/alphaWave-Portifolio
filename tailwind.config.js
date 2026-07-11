import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './app/Filament/**/*.php',
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
  ],
  darkMode: 'class',
  theme: {
    extend: {
      colors: {
        brand: {
          primary: '#55C878',
          glow: '#77E39A',
          dark: '#020D08',
          card: '#07150E',
          muted: '#D7DDD9',
          border: 'rgba(85, 200, 120, 0.20)',
        },
      },
      fontFamily: {
        arabic: ['IBM Plex Sans Arabic', 'Tajawal', 'sans-serif'],
      },
    },
  },
  plugins: [
    forms,
    typography,
  ],
}

