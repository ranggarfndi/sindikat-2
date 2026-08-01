/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        darkbg: '#050511', // Latar belakang utama sangat gelap
        glass: 'rgba(255, 255, 255, 0.05)', // Warna dasar glassmorphism
        glassBorder: 'rgba(255, 255, 255, 0.1)', // Border transparan
        neon: {
          siber: '#00f3ff',       // Cyan terang untuk SIBER
          infohlata: '#b026ff',   // Ungu terang untuk INFOHLATA
          penerangan: '#39ff14',  // Hijau neon untuk PENERANGAN
        }
      }
    },
  },
  plugins: [],
}