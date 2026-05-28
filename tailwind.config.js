/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ["./src/**/*.{html,ts}"],
  theme: {
    extend: {
      colors: {
        codise: {
          blue: "#005bab",
          dark: "#153d7b",
          cyan: "#00a9e8",
          green: "#9acb24",
          yellow: "#f4d000"
        }
      },
      fontFamily: {
        sans: ["Inter", "Segoe UI", "Arial", "Helvetica", "sans-serif"]
      }
    }
  },
  plugins: []
};
