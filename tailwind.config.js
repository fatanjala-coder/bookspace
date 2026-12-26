/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        './app/**/*.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['"DM Sans Variable"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['"Space Grotesk Variable"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            colors: {
                canvas: '#F7F6F2',
                ink: '#1F2421',
                brand: {
                    50: '#EEF6F3',
                    100: '#D6EAE3',
                    200: '#AED4C7',
                    300: '#7FB8A6',
                    400: '#579A85',
                    500: '#3B7E6A',
                    600: '#2F6B5F',
                    700: '#26564D',
                    800: '#1F453E',
                    900: '#173530',
                },
                warm: {
                    50: '#FDF7EE',
                    100: '#FAEBD2',
                    400: '#E8A45D',
                    500: '#D98A3E',
                    600: '#B86B27',
                },
            },
            boxShadow: {
                soft: '0 2px 14px -4px rgba(31, 36, 33, 0.07)',
                card: '0 8px 30px -12px rgba(31, 36, 33, 0.10)',
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
        },
    },
    plugins: [],
};
