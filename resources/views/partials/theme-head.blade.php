<script>
    (function () {
        try {
            var saved = localStorage.getItem('rg_theme');
            if (saved === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.documentElement.classList.add('dark');
                var meta = document.querySelector('meta[name="theme-color"]');
                if (meta) meta.setAttribute('content', '#05070c');
            }
        } catch (e) {}
    })();
</script>
<style>
    /* Site-wide True Dark Mode (activated via html[data-theme="dark"]) */
    html[data-theme="dark"] {
        --rg-bg: #05070c;
        --rg-fg: #f8fafc;
        --rg-fg-muted: rgba(248, 250, 252, 0.62);
        --rg-border: rgba(255, 255, 255, 0.09);
        --rg-border-strong: rgba(255, 255, 255, 0.16);
        color-scheme: dark;
    }

    html[data-theme="dark"] body,
    html[data-theme="dark"] .rg-dotfield {
        background-color: #05070c !important;
        background-image: radial-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px) !important;
        background-size: 24px 24px;
    }

    html[data-theme="dark"] .rg-header-pill {
        background: rgba(8, 11, 17, 0.90) !important;
        border-color: rgba(255, 255, 255, 0.11) !important;
        box-shadow: 0 14px 40px rgba(0, 0, 0, 0.65) !important;
    }

    html[data-theme="dark"] .rg-bento-card {
        background: linear-gradient(155deg, rgba(14, 19, 29, 0.95) 0%, rgba(5, 7, 12, 0.98) 100%) !important;
        border-color: rgba(255, 255, 255, 0.09) !important;
    }
    html[data-theme="dark"] .rg-bento-card:hover {
        border-color: rgba(14, 165, 233, 0.5) !important;
        box-shadow: 0 16px 36px rgba(14, 165, 233, 0.12) !important;
    }

    /* Override hardcoded navy surfaces uniformly across all pages & panels */
    html[data-theme="dark"] [class*="bg-[#0b1f3a]"] {
        background-color: #05070c !important;
    }
    html[data-theme="dark"] [class*="bg-[#0b1f3a]/"] {
        background-color: rgba(5, 7, 12, 0.90) !important;
    }

    html[data-theme="dark"] [class*="bg-[#102a43]"] {
        background-color: #0e131d !important;
    }
    html[data-theme="dark"] [class*="bg-[#102a43]/"] {
        background-color: rgba(14, 19, 29, 0.88) !important;
    }

    html[data-theme="dark"] [class*="bg-[#0e2540]"] {
        background-color: #0b0f17 !important;
    }
    html[data-theme="dark"] [class*="bg-[#0e2540]/"] {
        background-color: rgba(11, 15, 23, 0.95) !important;
    }

    html[data-theme="dark"] [class*="bg-[#08172b]"] {
        background-color: #030508 !important;
    }
    html[data-theme="dark"] [class*="bg-[#08172b]/"] {
        background-color: rgba(3, 5, 8, 0.72) !important;
    }

    html[data-theme="dark"] [class*="bg-[#12304d]"] {
        background-color: #131a27 !important;
    }
    html[data-theme="dark"] [class*="bg-[#12304d]/"] {
        background-color: rgba(19, 26, 39, 0.88) !important;
    }

    /* Keep Bharat map states crisp on dark background */
    html[data-theme="dark"] .rg-state-path {
        fill: rgba(30, 41, 59, 0.55);
        stroke: rgba(125, 211, 252, 0.35);
    }
    html[data-theme="dark"] .rg-state-path[data-featured="1"] {
        fill: rgba(14, 165, 233, 0.28);
    }

    /* Theme toggle active pill styling */
    html[data-theme="dark"] .rg-theme-toggle-btn {
        border-color: rgba(14, 165, 233, 0.55) !important;
        background-color: rgba(14, 165, 233, 0.14) !important;
        color: #7dd3fc !important;
    }
</style>
