import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                kebabta: {
                    DEFAULT: "#D94A00",
                    50: "#FFF6F2",
                    100: "#FFE8DB",
                    200: "#FFD0B3",
                    300: "#FFB384",
                    400: "#FF8A52",
                    500: "#D94A00",
                    600: "#B43D00",
                    700: "#8C2F00",
                    800: "#662400",
                    900: "#401600",
                },
            },

            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
