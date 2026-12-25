/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        night: '#0E0A12',
        cotton: '#F3EEE6',
        maroon: '#7A1F2B',
        build: '#E8701A',
        automate: '#D9A441',
        grow: '#C9576A',
      },
      fontFamily: {
        display: ['"Anybody"', 'sans-serif'],
        sans: ['"Instrument Sans"', 'sans-serif'],
      },
    },
  },
  plugins: [],
};
