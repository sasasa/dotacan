import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.tsx",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: "#002045",
                "primary-container": "#1a365d",
                "on-surface": "#1a1c1e",
                "on-surface-variant": "#43474e",
                secondary: "#545f72",
                background: "#faf9fd",
                "surface-container-low": "#f4f3f7",
                "surface-container-lowest": "#ffffff",
                "surface-container": "#efedf1",
                "surface-container-high": "#e9e7eb",
                "surface-container-highest": "#e3e2e6",
                "surface-dim": "#dad9dd",
                "outline-variant": "#c4c6cf",
                "tertiary-fixed": "#ffddba",
                "on-tertiary-fixed-variant": "#633f0f",
                "error-zen": "#ba1a1a",
                "error-container": "#ffdad6",
                "on-error-container": "#93000a",
            },
        },
    },

    plugins: [forms],
};
