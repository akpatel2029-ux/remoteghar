<?php
    $siteName = 'REMOTE GHAR AI LLP';
    $whatsappNum = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '8228847398');
    $waPrefix = strlen($whatsappNum) === 10 ? '91' . $whatsappNum : $whatsappNum;
    $instagramHandle = ltrim($settings['instagram_handle'] ?? 'remotegharai', '@');
    $supportEmail = $settings['support_email'] ?? 'mdsarfraz@remoteghar.com';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#0f0f24">
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'REMOTE GHAR AI LLP — AI Data Collection, Data Annotation, RLHF, AI Model Training & Evaluation across 22+ Indian languages.'); ?>">
    <title><?php echo $__env->yieldContent('title', 'REMOTE GHAR AI LLP — The Human Layer Behind AI'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&family=JetBrains+Mono:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        rg: {
                            bg: '#0f0f24',
                            surface: '#141430',
                            card: '#13132b',
                            ink: '#f5f3ef',
                            accent: '#fe5015',
                            accentSoft: '#ff8a5f',
                            navy: '#1a1a5e',
                            gold: '#f5b90a',
                        }
                    },
                    fontFamily: {
                        mono: ['"JetBrains Mono"', 'monospace'],
                        sans: ['"Instrument Sans"', '"Noto Sans Devanagari"', 'sans-serif'],
                        serif: ['"Instrument Serif"', 'serif'],
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --rg-bg: #0f0f24;
            --rg-fg: #f5f3ef;
            --rg-fg-muted: rgba(245, 243, 239, 0.58);
            --rg-accent: #fe5015;
            --rg-accent-soft: #ff8a5f;
            --rg-gold: #f5b90a;
            --rg-border: rgba(255, 255, 255, 0.10);
            --rg-border-strong: rgba(255, 255, 255, 0.18);
        }

        html, body {
            background-color: var(--rg-bg);
            color: var(--rg-fg);
            font-family: 'Instrument Sans', 'Noto Sans Devanagari', -apple-system, BlinkMacSystemFont, sans-serif;
            overflow-x: clip;
            max-width: 100%;
        }

        .rg-dotfield {
            background-color: #0f0f24;
            background-image: radial-gradient(rgba(255, 255, 255, 0.08) 1px, transparent 1px);
            background-size: 24px 24px;
        }

        .rg-display-xl {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(2.35rem, 6.2vw, 5.25rem);
            line-height: 1.02;
            letter-spacing: -0.04em;
            font-weight: 800;
        }

        .rg-display-l {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(2rem, 5.2vw, 4.4rem);
            line-height: 1.05;
            letter-spacing: -0.035em;
            font-weight: 800;
        }

        .rg-display-m {
            font-family: 'JetBrains Mono', monospace;
            font-size: clamp(1.6rem, 3.3vw, 2.5rem);
            line-height: 1.12;
            letter-spacing: -0.025em;
            font-weight: 700;
        }

        .rg-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 11px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(245, 243, 239, 0.6);
        }

        .rg-pill-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 9999px;
            font-family: 'JetBrains Mono', monospace;
            font-weight: 600;
            transition: all 0.22s ease;
        }

        @keyframes rg-marquee-left {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }
        .rg-marquee-track {
            display: flex;
            width: max-content;
            animation: rg-marquee-left 38s linear infinite;
        }
        .rg-marquee-wrap:hover .rg-marquee-track {
            animation-play-state: paused;
        }

        @keyframes rg-pulse-dot {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.5; transform: scale(0.85); }
        }
        .rg-live-dot {
            animation: rg-pulse-dot 1.8s ease-in-out infinite;
        }

        .rg-header-pill {
            background: rgba(15, 15, 36, 0.88);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: 0 14px 40px rgba(0, 0, 0, 0.35);
        }

        @media (prefers-reduced-motion: reduce) {
            .rg-marquee-track { animation: none; }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="min-h-screen flex flex-col rg-dotfield text-[#f5f3ef] antialiased selection:bg-[#fe5015]/30 selection:text-white">

    
    <header class="fixed inset-x-0 top-0 z-50 px-2.5 pt-3 sm:px-5 sm:pt-4 pointer-events-none">
        <div class="max-w-[1280px] mx-auto pointer-events-auto">
            <div class="rg-header-pill rounded-full px-3 sm:px-5 h-[62px] sm:h-[68px] flex items-center justify-between gap-2">
                
                <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 shrink-0 group">
                    <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-lg bg-[#fe5015] flex items-center justify-center shadow-md shadow-[#fe5015]/25 shrink-0">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3L4 9v11h5v-6h6v6h5V9l-8-6z"/>
                            <circle cx="12" cy="9.5" r="1.5" fill="currentColor" stroke="none"/>
                        </svg>
                    </span>
                    <div class="leading-none">
                        <div class="font-mono font-bold text-sm sm:text-base tracking-tight">
                            <span class="text-[#f5f3ef]">Remote</span><span class="text-[#fe5015]">Ghar</span>
                        </div>
                        <div class="flex items-center gap-1 mt-1" aria-hidden="true">
                            <span class="w-1 h-1 rounded-full bg-[#f5f3ef]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#f5f3ef]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#f5f3ef]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#f5f3ef]/80"></span>
                            <span class="w-1 h-1 rounded-full bg-[#fe5015]"></span>
                        </div>
                    </div>
                </a>

                
                <nav class="hidden lg:flex items-center gap-5 xl:gap-7 font-mono text-[11px] tracking-[0.12em] uppercase" aria-label="Main Navigation">
                    
                    <div class="relative group">
                        <a href="<?php echo e(route('services.index')); ?>" class="inline-flex items-center gap-1 py-2 text-[#f5f3ef]/85 hover:text-white transition-colors <?php echo e(request()->routeIs('services.*') ? 'text-[#fe5015]' : ''); ?>">
                            <span>SERVICES</span>
                            <span class="text-[9px] opacity-60">▾</span>
                        </a>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 absolute left-1/2 -translate-x-1/2 top-full pt-4 w-[680px]">
                            <div class="rounded-2xl bg-[#111129]/98 backdrop-blur-xl border border-white/15 p-5 shadow-2xl">
                                <div class="grid grid-cols-3 gap-4 text-left normal-case tracking-normal font-sans">
                                    <div>
                                        <p class="font-mono text-[10px] tracking-[0.14em] uppercase text-[#fe5015] mb-2.5">Collection &amp; Labeling</p>
                                        <a href="<?php echo e(route('services.detail', 'ai-data-collection')); ?>" class="block p-2 rounded-lg hover:bg-white/5">
                                            <div class="text-xs font-semibold text-white">AI Data Collection</div>
                                            <div class="text-[11px] text-[#f5f3ef]/55">Audio, Speech, Image &amp; Video</div>
                                        </a>
                                        <a href="<?php echo e(route('services.detail', 'data-annotation')); ?>" class="block p-2 rounded-lg hover:bg-white/5 mt-1">
                                            <div class="text-xs font-semibold text-white">Data Annotation</div>
                                            <div class="text-[11px] text-[#f5f3ef]/55">NLP, CV, Bounding Box &amp; NER</div>
                                        </a>
                                    </div>
                                    <div>
                                        <p class="font-mono text-[10px] tracking-[0.14em] uppercase text-[#fe5015] mb-2.5">Training &amp; QA</p>
                                        <a href="<?php echo e(route('services.detail', 'ai-model-training')); ?>" class="block p-2 rounded-lg hover:bg-white/5">
                                            <div class="text-xs font-semibold text-white">AI Model Training &amp; RLHF</div>
                                            <div class="text-[11px] text-[#f5f3ef]/55">Preference ranking &amp; SFT</div>
                                        </a>
                                        <a href="<?php echo e(route('services.detail', 'ai-evaluation')); ?>" class="block p-2 rounded-lg hover:bg-white/5 mt-1">
                                            <div class="text-xs font-semibold text-white">AI Evaluation</div>
                                            <div class="text-[11px] text-[#f5f3ef]/55">Red-teaming &amp; safety audits</div>
                                        </a>
                                    </div>
                                    <div class="rounded-xl bg-white/[0.04] border border-white/10 p-3 flex flex-col justify-between">
                                        <div>
                                            <p class="font-mono text-[10px] uppercase tracking-wider text-[#f5f3ef]/50">For AI Trainers</p>
                                            <p class="text-xs font-semibold text-white mt-1">Earn in 22+ Indian Languages</p>
                                            <p class="text-[11px] text-[#f5f3ef]/60 mt-1">Verified payouts via UPI, IMPS &amp; NEFT.</p>
                                        </div>
                                        <a href="<?php echo e(route('ai-trainers')); ?>" class="mt-3 inline-flex items-center text-[11px] font-mono font-semibold text-[#fe5015] hover:underline">Become a Trainer →</a>
                                    </div>
                                </div>
                                <div class="mt-4 pt-3 border-t border-white/10 flex items-center justify-between text-[11px] font-mono text-[#f5f3ef]/60">
                                    <span>4-LAYER QA · 95%+ ACCURACY · 0.80+ KAPPA</span>
                                    <a href="<?php echo e(route('services.index')); ?>" class="text-white hover:text-[#fe5015]">All services →</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo e(route('methodology')); ?>" class="py-2 text-[#f5f3ef]/85 hover:text-white transition-colors <?php echo e(request()->routeIs('methodology') ? 'text-[#fe5015]' : ''); ?>">METHOD</a>
                    <a href="<?php echo e(route('case-studies')); ?>" class="py-2 text-[#f5f3ef]/85 hover:text-white transition-colors <?php echo e(request()->routeIs('case-studies') ? 'text-[#fe5015]' : ''); ?>">CASE STUDIES</a>
                    <a href="<?php echo e(route('ai-trainers')); ?>" class="py-2 text-[#f5f3ef]/85 hover:text-white transition-colors inline-flex items-start gap-1 <?php echo e(request()->routeIs('ai-trainers') ? 'text-[#fe5015]' : ''); ?>">
                        <span>AI TRAINERS</span>
                        <span class="text-[8px] font-bold text-[#fe5015] -mt-0.5">EARN</span>
                    </a>

                    
                    <div class="relative group">
                        <button type="button" class="inline-flex items-center gap-1 py-2 text-[#f5f3ef]/85 hover:text-white transition-colors">
                            <span>MORE</span>
                            <span class="text-[9px] opacity-60">▾</span>
                        </button>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-200 absolute left-0 top-full pt-4 w-52">
                            <div class="rounded-xl bg-[#111129]/98 backdrop-blur-xl border border-white/15 p-2 shadow-2xl normal-case tracking-normal font-sans text-xs">
                                <a href="<?php echo e(route('about')); ?>" class="block px-3 py-2 rounded-lg text-[#f5f3ef]/85 hover:bg-white/5 hover:text-white">About Us</a>
                                <a href="<?php echo e(route('projects.index')); ?>" class="block px-3 py-2 rounded-lg text-[#f5f3ef]/85 hover:bg-white/5 hover:text-white">Active Projects</a>
                                <a href="<?php echo e(route('certification')); ?>" class="block px-3 py-2 rounded-lg text-[#f5f3ef]/85 hover:bg-white/5 hover:text-white">Certification</a>
                                <a href="<?php echo e(route('blog.index')); ?>" class="block px-3 py-2 rounded-lg text-[#f5f3ef]/85 hover:bg-white/5 hover:text-white">Blog &amp; Research</a>
                                <?php if(Auth::check() && Auth::user()->is_admin): ?>
                                    <a href="<?php echo e(route('admin.index')); ?>" class="block px-3 py-2 rounded-lg text-[#fe5015] hover:bg-white/5 font-semibold">Admin Console</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <a href="<?php echo e(route('contact')); ?>" class="py-2 text-[#f5f3ef]/85 hover:text-white transition-colors <?php echo e(request()->routeIs('contact') ? 'text-[#fe5015]' : ''); ?>">CONTACT</a>
                </nav>

                
                <div class="flex items-center gap-2 shrink-0">
                    <button type="button" onclick="openRgSearch()" aria-label="Search site"
                            class="hidden sm:inline-flex items-center justify-center w-9 h-9 rounded-full text-[#f5f3ef]/75 hover:text-white hover:bg-white/10 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    </button>

                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(Auth::user()->is_admin ? route('admin.index') : route('trainer.dashboard')); ?>"
                           class="rg-pill-btn px-3.5 sm:px-4 h-9 text-xs border border-[#fe5015]/60 bg-[#fe5015]/15 text-white hover:bg-[#fe5015]">
                            Dashboard
                        </a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                           class="rg-pill-btn px-3.5 sm:px-5 h-9 text-xs border border-white/25 text-[#f5f3ef] hover:border-white/50 hover:bg-white/5">
                            Login
                        </a>
                    <?php endif; ?>

                    <button id="rgMobileToggle" type="button" aria-label="Toggle Menu" aria-expanded="false"
                            class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-full border border-white/20 text-[#f5f3ef] hover:bg-white/10">
                        <svg id="rgIconOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                        <svg id="rgIconClose" class="w-4 h-4 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            
            <div id="rgMobileDrawer" class="hidden lg:hidden mt-2 rounded-3xl bg-[#111129]/95 backdrop-blur-xl border border-white/15 p-4 shadow-2xl max-h-[80vh] overflow-y-auto">
                <div class="grid grid-cols-1 gap-1 font-mono text-xs uppercase tracking-wider">
                    <a href="<?php echo e(route('services.index')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Services</a>
                    <a href="<?php echo e(route('methodology')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Our Methodology</a>
                    <a href="<?php echo e(route('case-studies')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Case Studies</a>
                    <a href="<?php echo e(route('ai-trainers')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#fe5015] font-semibold">Become an AI Trainer</a>
                    <a href="<?php echo e(route('projects.index')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Projects</a>
                    <a href="<?php echo e(route('certification')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Certification</a>
                    <a href="<?php echo e(route('about')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">About Us</a>
                    <a href="<?php echo e(route('blog.index')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Blog</a>
                    <a href="<?php echo e(route('contact')); ?>" class="px-3.5 py-3 rounded-xl hover:bg-white/5 text-[#f5f3ef]">Contact Us</a>
                </div>
                <div class="mt-3 pt-3 border-t border-white/10 flex flex-wrap gap-2">
                    <?php if(auth()->guard()->check()): ?>
                        <a href="<?php echo e(Auth::user()->is_admin ? route('admin.index') : route('trainer.dashboard')); ?>" class="flex-1 text-center py-2.5 rounded-full bg-[#fe5015] text-white font-mono text-xs font-semibold">Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="flex-1 text-center py-2.5 rounded-full border border-white/20 text-white font-mono text-xs">Trainer Login</a>
                        <a href="<?php echo e(route('register')); ?>" class="flex-1 text-center py-2.5 rounded-full bg-[#fe5015] text-white font-mono text-xs font-semibold">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    
    <div id="rgSearchModal" class="hidden fixed inset-0 z-[70] bg-black/70 backdrop-blur-sm px-4 pt-24">
        <div class="max-w-lg mx-auto rounded-2xl bg-[#13132b] border border-white/15 p-4 shadow-2xl">
            <div class="flex items-center gap-2 border-b border-white/10 pb-3">
                <svg class="w-4 h-4 text-[#fe5015] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input id="rgSearchInput" type="text" placeholder="Search services, RLHF, trainers, projects..." class="w-full bg-transparent text-sm text-white placeholder-[#f5f3ef]/45 focus:outline-none">
                <button type="button" onclick="closeRgSearch()" class="font-mono text-xs text-[#f5f3ef]/60 hover:text-white px-2 py-1">ESC</button>
            </div>
            <div id="rgSearchResults" class="mt-3 space-y-1 max-h-64 overflow-y-auto text-xs"></div>
        </div>
    </div>

    
    <?php if(session('success') || session('error') || $errors->any()): ?>
        <div class="fixed bottom-4 right-4 z-[60] max-w-sm w-[calc(100%-2rem)]">
            <?php if(session('success')): ?>
                <div class="rounded-2xl bg-[#13132b] border border-emerald-500/40 px-4 py-3 text-xs text-emerald-200 shadow-2xl">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="rounded-2xl bg-[#13132b] border border-[#fe5015]/60 px-4 py-3 text-xs text-[#ff8a5f] shadow-2xl">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="rounded-2xl bg-[#13132b] border border-[#fe5015]/60 px-4 py-3 text-xs text-[#ff8a5f] shadow-2xl">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <main id="main-content" class="flex-1">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <footer class="bg-[#0f0f24] rg-dotfield border-t border-white/10 pt-20 pb-10 relative overflow-hidden">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 relative z-10">
            
            <div class="relative py-10 sm:py-16 border-b border-white/10">
                <canvas id="footerSphereCanvas" class="hidden sm:block absolute right-0 top-1/2 -translate-y-1/2 w-[360px] h-[360px] opacity-65 pointer-events-none"></canvas>
                <div class="max-w-3xl relative z-10">
                    <p class="rg-eyebrow mb-4">[ The cure ]</p>
                    <h2 class="rg-display-l text-[#f5f3ef]">
                        And every model deserves a <span class="text-[#fe5015]">human layer.</span>
                    </h2>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="<?php echo e(route('contact')); ?>" class="rg-pill-btn px-6 py-3 text-xs bg-[#fe5015] hover:bg-[#e5450e] text-[#f5f3ef]">
                            Start a pilot →
                        </a>
                        <a href="<?php echo e(route('register')); ?>" class="rg-pill-btn px-6 py-3 text-xs border border-white/25 text-[#f5f3ef] hover:bg-white/5">
                            Join as AI Trainer
                        </a>
                    </div>
                </div>
            </div>

            
            <div class="py-8 border-b border-white/10">
                <p class="rg-eyebrow mb-4">[ FOLLOW ]</p>
                <div class="flex flex-wrap gap-2.5 font-mono text-xs">
                    <a href="https://wa.me/<?php echo e($waPrefix); ?>" target="_blank" rel="noopener" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015]/60 text-[#f5f3ef]/85 hover:text-white transition-colors">whatsapp</a>
                    <a href="https://www.instagram.com/<?php echo e($instagramHandle); ?>/" target="_blank" rel="noopener" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015]/60 text-[#f5f3ef]/85 hover:text-white transition-colors">instagram</a>
                    <a href="mailto:<?php echo e($supportEmail); ?>" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015]/60 text-[#f5f3ef]/85 hover:text-white transition-colors">email</a>
                    <a href="<?php echo e(route('blog.index')); ?>" class="px-4 py-2 rounded-full border border-white/15 hover:border-[#fe5015]/60 text-[#f5f3ef]/85 hover:text-white transition-colors">research</a>
                </div>
            </div>

            
            <div class="py-10 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 border-b border-white/10 text-xs">
                <div>
                    <p class="font-mono text-[11px] tracking-[0.12em] uppercase text-[#f5f3ef]/50 mb-4">POPULAR SERVICES</p>
                    <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-[#f5f3ef]/85">
                        <a href="<?php echo e(route('services.detail', 'ai-data-collection')); ?>" class="hover:text-[#fe5015]">AI Data Collection</a>
                        <a href="<?php echo e(route('services.detail', 'data-annotation')); ?>" class="hover:text-[#fe5015]">Data Annotation</a>
                        <a href="<?php echo e(route('services.detail', 'ai-model-training')); ?>" class="hover:text-[#fe5015]">AI Model Training</a>
                        <a href="<?php echo e(route('services.detail', 'ai-evaluation')); ?>" class="hover:text-[#fe5015]">AI Evaluation</a>
                        <a href="<?php echo e(route('services.detail', 'ai-model-training')); ?>" class="hover:text-[#fe5015]">RLHF Services</a>
                        <a href="<?php echo e(route('services.index')); ?>" class="text-[#fe5015] font-mono">All services →</a>
                    </div>
                </div>
                <div>
                    <p class="font-mono text-[11px] tracking-[0.12em] uppercase text-[#f5f3ef]/50 mb-4">COMPANY</p>
                    <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-[#f5f3ef]/85">
                        <a href="<?php echo e(route('about')); ?>" class="hover:text-[#fe5015]">About Us</a>
                        <a href="<?php echo e(route('case-studies')); ?>" class="hover:text-[#fe5015]">Case Studies</a>
                        <a href="<?php echo e(route('methodology')); ?>" class="hover:text-[#fe5015]">Our Methodology</a>
                        <a href="<?php echo e(route('blog.index')); ?>" class="hover:text-[#fe5015]">Blog</a>
                        <a href="<?php echo e(route('projects.index')); ?>" class="hover:text-[#fe5015]">Projects</a>
                        <a href="<?php echo e(route('contact')); ?>" class="hover:text-[#fe5015]">Contact Us</a>
                    </div>
                </div>
                <div>
                    <p class="font-mono text-[11px] tracking-[0.12em] uppercase text-[#f5f3ef]/50 mb-4">QUICK LINKS</p>
                    <div class="grid grid-cols-2 gap-y-2.5 gap-x-4 text-[#f5f3ef]/85">
                        <a href="<?php echo e(route('ai-trainers')); ?>" class="hover:text-[#fe5015]">Become an AI Trainer</a>
                        <a href="<?php echo e(route('register')); ?>" class="hover:text-[#fe5015]">Trainer Registration</a>
                        <a href="<?php echo e(route('login')); ?>" class="hover:text-[#fe5015]">Trainer Login</a>
                        <a href="<?php echo e(route('trainer.dashboard')); ?>" class="hover:text-[#fe5015]">Trainer Dashboard</a>
                        <a href="<?php echo e(route('certification')); ?>" class="hover:text-[#fe5015]">Certification</a>
                        <a href="<?php echo e(route('admin.index')); ?>" class="hover:text-[#fe5015]">Admin Portal</a>
                    </div>
                </div>
            </div>

            
            <div class="pt-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 text-[11px] font-mono text-[#f5f3ef]/60">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-white/15 bg-white/[0.03]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#fe5015] rg-live-dot"></span>
                        <span>INDIA · HQ · <span id="rgLiveClock">--:--</span> IST</span>
                    </span>
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full border border-white/15 bg-white/[0.03]">
                        22+ LANGUAGES · 4-LAYER QA · 95%+ ACCURACY
                    </span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="uppercase tracking-wider mr-1">PAYOUT RAILS</span>
                    <span class="px-2 py-0.5 rounded border border-white/15 text-white/80">UPI</span>
                    <span class="px-2 py-0.5 rounded border border-white/15 text-white/80">IMPS</span>
                    <span class="px-2 py-0.5 rounded border border-white/15 text-white/80">NEFT</span>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 text-[11px] font-mono text-[#f5f3ef]/45">
                <div>© <?php echo e(date('Y')); ?> REMOTE GHAR AI LLP · INDIA</div>
                <div class="flex flex-wrap gap-5">
                    <a href="<?php echo e(route('privacy')); ?>" class="hover:text-white">PRIVACY POLICY</a>
                    <a href="<?php echo e(route('terms')); ?>" class="hover:text-white">TERMS AND CONDITIONS</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Mobile Drawer Toggle
        const mobileBtn = document.getElementById('rgMobileToggle');
        const mobileDrawer = document.getElementById('rgMobileDrawer');
        const iconOpen = document.getElementById('rgIconOpen');
        const iconClose = document.getElementById('rgIconClose');
        if (mobileBtn && mobileDrawer) {
            mobileBtn.addEventListener('click', () => {
                const isHidden = mobileDrawer.classList.toggle('hidden');
                mobileBtn.setAttribute('aria-expanded', String(!isHidden));
                iconOpen.classList.toggle('hidden', !isHidden);
                iconClose.classList.toggle('hidden', isHidden);
            });
        }

        // Live IST Clock
        function updateIstClock() {
            const el = document.getElementById('rgLiveClock');
            if (!el) return;
            const now = new Date();
            el.textContent = now.toLocaleTimeString('en-IN', {
                timeZone: 'Asia/Kolkata',
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });
        }
        updateIstClock();
        setInterval(updateIstClock, 30000);

        // Quick Search Modal
        const searchModal = document.getElementById('rgSearchModal');
        const searchInput = document.getElementById('rgSearchInput');
        const searchResults = document.getElementById('rgSearchResults');

        function openRgSearch() {
            searchModal.classList.remove('hidden');
            searchInput.focus();
            runRgSearch('');
        }
        function closeRgSearch() {
            searchModal.classList.add('hidden');
        }
        async function runRgSearch(q) {
            try {
                const res = await fetch(`<?php echo e(route('api.search')); ?>?q=${encodeURIComponent(q)}`);
                const data = await res.json();
                searchResults.innerHTML = (data.results || []).map(r => `
                    <a href="${r.url}" class="flex items-center justify-between px-3 py-2.5 rounded-xl hover:bg-white/5 text-white">
                        <span>${r.title}</span>
                        <span class="font-mono text-[10px] text-[#fe5015]">${r.tag}</span>
                    </a>
                `).join('') || '<div class="px-3 py-4 text-center text-[#f5f3ef]/50">No matching pages found.</div>';
            } catch (e) {}
        }
        if (searchInput) {
            searchInput.addEventListener('input', (e) => runRgSearch(e.target.value));
        }
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && searchModal && !searchModal.classList.contains('hidden')) closeRgSearch();
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                openRgSearch();
            }
        });
        if (searchModal) {
            searchModal.addEventListener('click', (e) => {
                if (e.target === searchModal) closeRgSearch();
            });
        }

        // Footer 3D Dot Sphere
        (function initFooterSphere() {
            const canvas = document.getElementById('footerSphereCanvas');
            if (!canvas) return;
            const ctx = canvas.getContext('2d');
            const w = canvas.width = 360;
            const h = canvas.height = 360;
            const pts = [];
            for (let i = 0; i < 240; i++) {
                const phi = Math.acos(1 - 2 * (i + 0.5) / 240);
                const theta = Math.PI * (1 + Math.sqrt(5)) * i;
                pts.push({
                    x: Math.sin(phi) * Math.cos(theta),
                    y: Math.sin(phi) * Math.sin(theta),
                    z: Math.cos(phi),
                    accent: i % 9 === 0
                });
            }
            let angle = 0;
            function draw() {
                ctx.clearRect(0, 0, w, h);
                angle += 0.004;
                const cos = Math.cos(angle), sin = Math.sin(angle);
                for (const p of pts) {
                    const rx = p.x * cos - p.z * sin;
                    const rz = p.x * sin + p.z * cos;
                    const scale = (rz + 1.8) / 2.8;
                    const sx = w / 2 + rx * 130;
                    const sy = h / 2 + p.y * 130;
                    ctx.beginPath();
                    ctx.arc(sx, sy, p.accent ? 2.1 * scale : 1.3 * scale, 0, Math.PI * 2);
                    ctx.fillStyle = p.accent ? `rgba(254, 80, 21, ${0.4 + scale * 0.5})` : `rgba(245, 243, 239, ${0.15 + scale * 0.45})`;
                    ctx.fill();
                }
                requestAnimationFrame(draw);
            }
            draw();
        })();
    </script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\remoteghar\resources\views/layouts/app.blade.php ENDPATH**/ ?>