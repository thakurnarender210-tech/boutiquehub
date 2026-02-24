/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
    "./storage/framework/views/*.php",
  ],
  theme: {
    extend: {
      colors: {
        primary: "#8b1c3a",
        gold: "#E9B949",
        cream: "#fff7ed",
        "primary-foreground": "#fff7ed",
      },
      fontFamily: {
        display: ["Playfair Display", "serif"],
        sans: ["Instrument Sans", "ui-sans-serif", "system-ui"],
      },
    },
  },
  plugins: [],
  theme: {
  extend: {
    colors: {
      maroon: '#800000',
    },
  },
},

};
