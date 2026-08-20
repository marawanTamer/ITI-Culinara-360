<script id="tailwind-config">
tailwind.config = {
    darkMode: "class",
    theme: {
        extend: {
            colors: {
                "surface-container-high": "#ebe7e7",
                "tertiary": "#000000",
                "surface": "#fdf8f8",
                "outline": "#76777b",
                "surface-container": "#f1edec",
                "surface-variant": "#e5e2e1",
                "on-surface-variant": "#46474a",
                "secondary-container": "#d6e0f4",
                "on-surface": "#1c1b1b",
                "on-secondary-container": "#596374",
                "secondary": "#555f70",
                "background": "#fdf8f8",
                "error": "#ba1a1a",
                "primary": "#000000",
                "on-primary": "#ffffff",
                "surface-container-lowest": "#ffffff",
                "outline-variant": "#c7c6ca",
                "on-background": "#1c1b1b",
                "error-container": "#ffdad6",
            },
            borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
            spacing: {
                "stack-lg": "24px", "gutter": "24px", "container-padding-mobile": "16px", "container-padding-desktop": "32px",
                "stack-sm": "8px", "stack-md": "16px"
            },
            fontFamily: {
                "body-md": ["Inter"], "headline-xl": ["Inter"], "headline-md": ["Inter"],
                "body-lg": ["Inter"], "data-mono": ["Inter"], "label-md": ["Inter"]
            },
            fontSize: {
                "body-md": ["14px", { lineHeight: "20px", fontWeight: "400" }],
                "headline-xl": ["36px", { lineHeight: "44px", letterSpacing: "-0.02em", fontWeight: "700" }],
                "headline-md": ["20px", { lineHeight: "28px", fontWeight: "600" }],
                "body-lg": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                "data-mono": ["14px", { lineHeight: "20px", fontWeight: "500" }],
                "label-md": ["12px", { lineHeight: "16px", letterSpacing: "0.05em", fontWeight: "600" }]
            }
        },
    },
}
</script>
