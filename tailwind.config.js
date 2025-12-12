import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'
import lineClamp from '@tailwindcss/line-clamp' // 👈 اینو اضافه کن

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [
        forms,
        lineClamp, // 👈 و اینجا هم اضافه کن
    ],
}
