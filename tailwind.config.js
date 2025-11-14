/** @type {import('tailwindcss').Config} */
const flowbitePlugin = require("flowbite/plugin");
const formsPlugin = require("@tailwindcss/forms");

export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
        "./node_modules/flowbite/**/*.js",
    ],
    theme: {
        extend: {
            fontFamily: {
                car: ["Rubik"],
            },
            colors: {
                pr: {
                    100: "#e6f4ea", // Lightest green
                    200: "#c3e0d3",
                    300: "#99ccb8",
                    400: "#eefeeeff", // Green
                    500: "#33997f", // Base green
                    600: "#2e8c74",
                    700: "#267f68",
                    800: "#1f705c",
                    900: "#166350", // Darkest green
                },
                sec: {
                    100: "#fafafa", // Light background
                    200: "#e6f4ea", // Lightest green for secondary
                    300: "#c3e0d3",
                    400: "#99ccb8",
                    500: "#66b299",
                    600: "#33997f",
                    700: "#2e8c74",
                    800: "#267f68",
                    900: "#1f705c", // Dark green for secondary
                },
            },
        },
    },
    plugins: [flowbitePlugin, formsPlugin],
};
