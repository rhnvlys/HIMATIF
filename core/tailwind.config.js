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
                primary: '#10b981', // emerald-500
                dark: '#050505',
                glass: 'rgba(255, 255, 255, 0.05)',
            },
            fontFamily: {
                sans: ['var(--font-body)', 'sans-serif'],
                heading: ['var(--font-heading)', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
