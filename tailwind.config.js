/** @type {import('tailwindcss').Config} */
export default {
    content: ["./resources/views/**/*.blade.php", "./resources/js/**/*.js"],
    theme: {
        extend: {
            colors: {
                brand: {
                    50: "#f7f8ff",
                    100: "#e6e9ff",
                    200: "#c4ccff",
                    300: "#a2aeff",
                    400: "#7c8bff",
                    500: "#4a5cff",
                    600: "#3444e5",
                    700: "#2835b4",
                    800: "#1f2b8a",
                    900: "#1a246e",
                },
            },
            fontFamily: {
                heading: ['"Space Grotesk"', "ui-sans-serif", "system-ui"],
                body: ['"Plus Jakarta Sans"', "ui-sans-serif", "system-ui"],
            },
        },
    },
    plugins: [],
};
