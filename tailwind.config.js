/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./**/*.php"
  ],
  theme: {
    extend: {
      animation: {
      },
      colors: {
        'primary': '#66A8DC',
        'secondary': '#13213A',
        'red': '#ED3535',
        'gray': '#F3F3F3',
      },
      flex: {
        '0': '0 0 100%',
      },
      keyframes: {
      },
    },
    fontFamily: {
      sans: ['Barlow', 'sans-serif']
    },
    fontSize: {
      'xs': '0.75rem',
      'sm': '0.875em',
      'base': '1rem',
      'md': '1.25rem',
      'lg': '1.5rem',
      'xl': '1.875rem',
      '2xl': '2rem',
      '3xl': '2.5rem',
      '4xl': '3rem',
    },
    screens: {
      'sm': '640px',
      // => @media (min-width: 640px) { ... }

      'md': '768px',
      // => @media (min-width: 768px) { ... }

      'lg': '1024px',
      // => @media (min-width: 1024px) { ... }

      'xl': '1280px',
      // => @media (min-width: 1280px) { ... }

      '2xl': '1280px',
      // => @media (min-width: 1280px) { ... }
    },
  },
  plugins: [],
  safelist: [
    'text-primary',
    'text-secondary',
    'text-red',
    'text-gray',
    'wpcf7-response-output'
  ],
}