import defaultTheme from "tailwindcss/defaultTheme";
import preset from "./vendor/filament/support/tailwind.config.preset";

import aspectRatio from "@tailwindcss/aspect-ratio";
import forms from "@tailwindcss/forms";
import typography from "@tailwindcss/typography";

/** @type {import('tailwindcss').Config} */
export default {
    presets: [preset],
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./app/Filament/**/*.php",
        "./resources/views/filament/**/*.blade.php",
        "./vendor/filament/**/*.blade.php",
    ],
    future: {
        hoverOnlyWhenSupported: true,
    },
    theme: {
        extend: {
            fontFamily: {
                sans: ["Geist", "Geist Fallback", ...defaultTheme.fontFamily.sans],
                mono: ["Geist Mono", ...defaultTheme.fontFamily.mono],
            },
            // Base md em --radius (app.css); os outros tamanhos derivam dela.
            borderRadius: {
                sm: "calc(var(--radius) - 0.25rem)",
                DEFAULT: "calc(var(--radius) - 0.125rem)",
                md: "var(--radius)",
                lg: "calc(var(--radius) + 0.125rem)",
                xl: "calc(var(--radius) + 0.375rem)",
                "2xl": "calc(var(--radius) + 0.625rem)",
            },
            transitionDuration: {
                quick: "150ms",
                fast: "250ms",
                slow: "400ms",
            },
            transitionTimingFunction: {
                "smooth-out": "cubic-bezier(0.22, 1, 0.36, 1)",
            },
        },
    },
    plugins: [aspectRatio, forms, typography],
};
