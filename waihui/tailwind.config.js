/** @type {import('tailwindcss').Config} */
export default {
  content: ['./index.html', './src/**/*.{vue,js,ts,jsx,tsx}'],
  theme: {
    extend: {
      colors: {
        transparent: 'transparent',
        current: 'currentColor',
        white: '#ffffff',
        purple: '#3f3cbb',
        midnight: '#121063',
        metal: '#565584',
        tahiti: '#3ab7bf',
        silver: '#ecebff',
        'bubble-gum': '#ff77e9',
        bermuda: '#78dcca',
        '104c52': '#104c52', //边框
        '009782': '#009782', //tabbar
        '00ffdb': '#00ffdb', //tabbarActive
        '21e57b': '#21e57b', //green
        ff4d00: '#ff4d00', //orange
        '2DBD85': '#2DBD85', //uigreen
        '091117': '#091117', //
        'ffc700': '#ffc700' //yellow
      }
    },
  },
  plugins: []
}
