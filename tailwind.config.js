/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  
  safelist: [
    'bg-green-500', 'bg-blue-500', 'bg-orange-500', 'bg-pink-500', 'bg-purple-500', 'bg-red-500',
    'peer-checked:ring-green-600', 'peer-checked:ring-blue-600', 'peer-checked:ring-orange-600',
    'peer-checked:ring-pink-600', 'peer-checked:ring-purple-600', 'peer-checked:ring-red-600',
  ],
  plugins: [],
}