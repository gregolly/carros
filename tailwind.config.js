/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './*.php',
        './template-parts/**/*.php',
        './src/js/dev/**/*.js',
        './src/scss/**/*.scss',
        '../../plugins/horsens-eventos/**/*.php',
    ],
    theme: {
        extend: {
            colors: {
                primary: '#10b981',
                'primary-dark': ' #15803d',
                secondary: '#1A1A1A',
            },
            animation: {
                'pulse-slow': 'pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'fade-in': 'fadeIn 0.4s ease-in-out',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0', transform: 'translateY(10px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                }
            },
            fontFamily: {

            }
        }
    },
    plugins: [
        require('@tailwindcss/typography'),
    ],
}