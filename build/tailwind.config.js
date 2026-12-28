// Build: npx tailwindcss@3 -c build/tailwind.config.js -i build/in.css -o assets/tailwind.css --minify
module.exports = Object.assign({
                darkMode: 'class',
                theme: {
                    extend: {
                        fontSize: { xs: ['13px', '19px'] },
                        fontFamily: {
                            display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif'],
                            seriflux: ['Cormorant Garamond', 'Georgia', 'serif'],
                            sans: ['Inter', 'system-ui', '-apple-system', 'sans-serif'],
                            mono: ['JetBrains Mono', 'ui-monospace', 'SFMono-Regular', 'monospace'],
                            gu: ['Noto Sans Gujarati', 'Shruti', 'sans-serif'],
                        },
                        colors: {
                            olive: { 50: '#f4f4ee', 100: '#e8e9dd', 200: '#d3d6c3', 300: '#b4b99f', 400: '#8c9377', 500: '#65705a', 600: '#4f5a47', 700: '#3f463a', 800: '#31372d', 900: '#262b23', 950: '#191d17' },
                            sand: { 50: '#fdfbf7', 100: '#f6f1e9', 200: '#ede5da', 300: '#d9cbb6', 400: '#c5b295', 500: '#a89572', 600: '#8c7a58', 700: '#6c5e43' },
                            emerald: { 600: '#5f7a50', 700: '#4b6340', 800: '#3c5034' },
                            red: { 600: '#99503f', 700: '#85432f', 800: '#6f3727' },
                            terra: { 500: '#99503f', 600: '#7f4133' },
                            ochre: { 500: '#b08a46' }
                        }
                    }
                }
            }, { content: ['./frontend.php'] });
