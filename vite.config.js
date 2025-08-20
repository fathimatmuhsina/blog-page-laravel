import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/js/post-create.js",
                "resources/js/post-edit.js",
                "resources/js/post-delete.js"
            ],
            refresh: true,
        }),
    ],
});
