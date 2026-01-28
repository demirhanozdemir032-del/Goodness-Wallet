/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./*.php",
        "./inc/**/*.php",
        "./template-parts/**/*.php",
        "./woocommerce/**/*.php",
        "./js/**/*.js"
    ],
    theme: {
        extend: {
            colors: {
                'gw': {
                    'sky': '#0EA5E9',
                    'sky-light': '#38BDF8',
                    'sky-dark': '#0284C7',
                    'ocean': '#0369A1',
                    'teal': '#14B8A6',
                    'teal-light': '#5EEAD4',
                    'sage': '#10B981',
                    'cloud': '#F0F9FF',
                    'mist': '#E0F2FE',
                    'frost': '#F8FAFC',
                    'slate': '#475569',
                    'slate-light': '#64748B',
                    'slate-dark': '#334155',
                    'gold': '#F59E0B',
                    'gold-light': '#FCD34D',
                    'gold-dark': '#D97706',
                    'gold-pale': '#FFFBEB',
                }
            },
            aspectRatio: {
                '3/4': '3 / 4',
                '4/5': '4 / 5',
            },
            transitionDuration: {
                '600': '600ms',
                '800': '800ms',
            },
            fontFamily: {
                'display': ['Outfit', 'sans-serif'],
                'body': ['DM Sans', 'sans-serif'],
                'sans': ['DM Sans', 'sans-serif'],
            },
            boxShadow: {
                'soft': '0 2px 15px -3px rgba(14, 165, 233, 0.08), 0 4px 6px -4px rgba(14, 165, 233, 0.04)',
                'soft-lg': '0 10px 40px -10px rgba(14, 165, 233, 0.15)',
                'card': '0 4px 20px -5px rgba(14, 165, 233, 0.1)',
                'card-hover': '0 20px 40px -15px rgba(14, 165, 233, 0.2)',
                'gold': '0 4px 15px -3px rgba(245, 158, 11, 0.3)',
                'glow': '0 0 30px -5px rgba(14, 165, 233, 0.25)',
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'pulse-soft': 'pulse-soft 3s ease-in-out infinite',
                'count-up': 'count-up 2s ease-out forwards',
                'slide-up': 'slide-up 0.6s ease-out forwards',
                'fade-in': 'fade-in 0.8s ease-out forwards',
                'pulse-slow': 'pulse 4s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
            },
            keyframes: {
                'float': {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                'pulse-soft': {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '0.7' },
                },
                'slide-up': {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                'fade-in': {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                'fadeInUp': {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                }
            }
        },
    },
    plugins: [],
}
