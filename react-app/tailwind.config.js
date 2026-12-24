/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{ts,tsx}'],
  theme: {
    extend: {
      colors: {
        ink: '#17131C',
        charcoal: '#25252C',
        slateDark: '#34313B',
        plum: '#30213D',
        ivory: '#F6F2E9',
        champagne: '#C5A15A',
        bronze: '#7A5C22',
        lavender: '#B8A9C9',
        logoCopper: '#B8432E',
      },
      fontFamily: {
        display: ['Sora', 'system-ui', 'sans-serif'],
        sans: ['Inter', 'system-ui', 'sans-serif'],
        mono: ['IBM Plex Mono', 'monospace'],
      },
      borderRadius: {
        studio: '6px',
      },
    },
  },
  plugins: [],
};
