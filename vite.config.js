import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";
import forms from '@tailwindcss/forms'; // <-- 1. Import the plugin here

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        
        tailwindcss({
            config: {
                content: [
                    "./resources/**/*.blade.php",
                    "./resources/**/*.js",
                    "./app/Livewire/**/*.php",
                ],
                theme: {
                    extend: {
                        colors: {
                            "primary": "#3B82F6",
                            "background-light": "#F9FAFB",
                            "background-dark": "#101922",
                            "text-primary-light": "#1F2937",
                            "text-secondary-light": "#6B7280",
                            "border-light": "#E5E7EB",
                            "card-light": "#FFFFFF",
                            "accent-green": "#10B981",
                            "accent-purple": "#8B5CF6",
                            "accent-amber": "#F59E0B",
                            "accent-teal": "#14B8A6",
                            "accent-red": "#EF4444",
                            "accent-orange": "#F97316",
                            "accent-gray": "#6B7280"
                        },
                        fontFamily: {
                            "display": ["Public Sans", "sans-serif"]
                        },
                        borderRadius: {
                            "DEFAULT": "0.5rem",
                            "lg": "0.75rem",
                            "xl": "1rem",
                            "full": "9999px"
                        },
                        boxShadow: {
                            'soft': '0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05)',
                        }
                    },
                },
                plugins: [
                    forms // <-- 2. Use the imported variable here
                ],
            }
        }),
    ],
    server: {
        cors: true,
    },
});