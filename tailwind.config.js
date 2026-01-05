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
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                sawit: {
                    50: "#f0fdfa",
                    100: "#ccfbf1",
                    200: "#99f6e4",
                    300: "#5eead4",
                    400: "#2dd4bf",
                    500: "#14b8a6", // Warna Utama
                    600: "#0d9488",
                    700: "#0f766e",
                    800: "#115e59",
                    900: "#134e4a",
                    DEFAULT: "#14b8a6",
                },
                // Menambahkan warna kustom RAM Sawit
                ram: {
                    50: "#f0fdfc",
                    100: "#ccfbf8",
                    200: "#99f6f2",
                    300: "#5eebe7",
                    400: "#2dd4d8",
                    500: "#14a7a0", // <--- WARNA UTAMA KAMU
                    600: "#0f8a86",
                    700: "#116f6d",
                    800: "#135958",
                    900: "#154949",
                },
            },
        },
    },

    plugins: [forms],
};
