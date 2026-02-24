/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/masmerise/livewire-toaster/resources/views/*.blade.php',
        "./resources/views/layouts/web-pages/**/*.blade.php",
        "./resources/views/layouts/web-pages/*.blade.php",
        "./resources/views/layouts/panel/**/*.blade.php",
        "./resources/views/layouts/panel/*.blade.php",
        "./resources/views/livewire/**/**/**/*.blade.php",
        "./resources/views/livewire/**/**/*.blade.php",
        "./Modules/**/resources/views/**/*.blade.php",
        "./Modules/**/resources/views/*.blade.php",
        "./resources/views/web-pages/**/*.blade.php",
        "./resources/views/components/**/**/*.php",
        "./resources/views/components/**/*.php",
        "./resources/views/web-pages/**/*.js",
        "./resources/views/vendor/**/*.php",
        "./app/Livewire/**/**/*.php",
        "./app/Livewire/**/*.php",
    ],
    theme: {
        container: {
            center: true,
            screens: {
                DEFAULT: '1540px',
                xl: "100%"
            },
            padding: '20px',
        },
        fontFamily: {
            YekanBakh: 'YekanBakh',
            YekanBakhNum: 'YekanBakhNum',
            IranSans: 'IranSans',
            IranSansNum: 'IranSansNum',
        },
        extend: {
            screens: {
                print: { raw: 'print' },
                screen: { raw: 'screen' },
            },
            colors: {
                transparent: 'rgba(0,0,0,0)',
                black: '#000000',
                white: '#ffffff',
                gray: {
                  100: '#e5edf3',
                  200: '#dde5eb',
                  300: '#e6ecf1',
                  400: '#abbbc7',
                  500: '#9fb4c4',
                  600: '#91a8ba',
                  700: '#8095a6',
                  800: '#738fa4',
                  850: '#738899',
                  900: '#586b79',
                },
                blue: {
                    50: '#f3f7fa',
                    100: '#91a8ba',
                    300: '#46c9cc',
                    600: '#044e8b',
                    700: '#044a83',
                },
                green: {
                    200: '#00e360',
                    300: '#0bc75a',
                    400: '#04aa5e',
                    500: '#11a54f',
                    600: '#0d7e3c',
                },
                red: {
                    400: '#eb1b59',
                    500: '#b61818'
                },
                yellow:{
                    500: '#ffc232',
                    700: '#cba750',
                    800: '#e68e19'
                },
                'orange' : {
                    primary: '#fe5434'
                },
            }
        },
    },
    plugins: [
        // require('tailwindcss-animated')
    ],
}

