/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/masmerise/livewire-toaster/resources/views/*.blade.php',
        "./resources/views/layouts/admin/**/*.blade.php",
        "./resources/views/layouts/admin/*.blade.php",
        "./Modules/**/resources/views/**/*.blade.php",
        "./Modules/**/resources/views/*.blade.php",
        "./resources/views/admin/**/*.blade.php",
        "./resources/views/vendor/**/*.php",
        "./resources/views/admin/**/*.js",
        "./resources/views/components/**/**/*.php",
        "./resources/views/components/**/*.php",
        "./app/Livewire/**/**/*.php",
        "./app/Livewire/**/*.php",
    ],
    theme: {
        container: {
            center: true,
            screens: {
                DEFAULT: '1224px'
            },
        },
        fontFamily: {
            IranSans: 'IranSans',
            IranSansNumFa: 'IranSansNum',
        },
        extend: {
            colors: {
                'blue' : {
                    'primary': '#4680ff',
                    'bg': '#edf2ff',
                },
                'gray' : {
                    'heading-text': '#1d2630',
                    'text': '#131920',
                    'bg' : '#F8F9FA',
                    'stroke' : '#5b6b79',
                    'stroke-darken' : '#e7eaee',
                    'stroke-light' : '#EAECEE',
                    'normal': '#A1AFC1',
                },
                'yellow' : {
                    'primary' : '#e58a00'
                },
                'red' : {
                    'primary' : '#dc2626'
                },
                'orange' : {
                    primary: '#fe5434'
                },
                'green' : {
                    'primary' : '#2ca87f'
                },
            }
        },
    },
    plugins: [],
}

