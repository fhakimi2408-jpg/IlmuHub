<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>MetaHub — UPSI META Academic & Social Learning Platform</title>
    <meta name="description" content="MetaHub is the premier social learning platform for Faculty of Computing and Meta-Technology (META) UPSI students. Access syllabus-mapped lecture notes, past exam papers, and peer mentorship across Software Engineering (AC10), IT (AT20), and Multimedia (AT46).">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            background-color: #060a16;
            color: #f1f5f9;
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }

        /* OpenLearning-Style High-Contrast Theme */
        .ol-gradient-text {
            background: linear-gradient(135deg, #ff7a18 0%, #ff5200 45%, #ffd200 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .ol-blue-gradient-text {
            background: linear-gradient(135deg, #38bdf8 0%, #0284c7 60%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-mesh {
            background:
                radial-gradient(ellipse 70% 50% at 50% -10%, rgba(249, 115, 22, 0.22) 0%, transparent 65%),
                radial-gradient(ellipse 50% 40% at 85% 25%, rgba(14, 165, 233, 0.16) 0%, transparent 55%),
                radial-gradient(ellipse 60% 45% at 10% 40%, rgba(168, 85, 247, 0.12) 0%, transparent 50%),
                #060a16;
        }

        .nav-blur {
            background: rgba(6, 10, 22, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        .ol-card {
            background: linear-gradient(145deg, rgba(15, 23, 42, 0.85) 0%, rgba(10, 16, 31, 0.95) 100%);
            border: 1px solid rgba(148, 163, 184, 0.14);
            border-radius: 20px;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .ol-card:hover {
            transform: translateY(-5px);
            border-color: rgba(249, 115, 22, 0.45);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.7), 0 0 30px rgba(249, 115, 22, 0.15);
        }

        .ol-course-card {
            background: #0b1120;
            border: 1px solid rgba(148, 163, 184, 0.15);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.28s ease;
            display: flex;
            flex-direction: column;
        }
        .ol-course-card:hover {
            transform: translateY(-6px);
            border-color: rgba(249, 115, 22, 0.5);
            box-shadow: 0 20px 45px -10px rgba(0, 0, 0, 0.8), 0 0 25px rgba(249, 115, 22, 0.18);
        }

        .gradient-orange-btn {
            background: linear-gradient(135deg, #f97316 0%, #ea580c 100%);
            box-shadow: 0 4px 18px rgba(234, 88, 12, 0.35);
            transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
        }
        .gradient-orange-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(234, 88, 12, 0.5);
            background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
        }

        /* Pulse glow animation */
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 25px rgba(249, 115, 22, 0.2); }
            50% { box-shadow: 0 0 50px rgba(249, 115, 22, 0.55); }
        }
        .pulse-glow { animation: pulseGlow 3s ease-in-out infinite; }

        @keyframes floatAnim {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .float-slow { animation: floatAnim 4.5s ease-in-out infinite; }
        .float-delayed { animation: floatAnim 4.5s ease-in-out infinite 2s; }

        /* Scroll reveal */
        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.7s cubic-bezier(0.16, 1, 0.3, 1), transform 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Tab Pill Active */
        .tab-pill.active {
            background: #f97316;
            color: #ffffff;
            box-shadow: 0 4px 14px rgba(249, 115, 22, 0.4);
        }

        /* Accordion transition */
        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out, opacity 0.3s ease-out;
            opacity: 0;
        }
        .faq-item.open .faq-answer {
            max-height: 250px;
            opacity: 1;
        }
        .faq-item.open .faq-icon {
            transform: rotate(180deg);
            color: #f97316;
        }
    </style>
</head>
<body class="selection:bg-orange-500 selection:text-white overflow-x-hidden">

    <!-- ═══ STICKY NAVBAR ═══ -->
    <nav class="nav-blur sticky top-0 left-0 right-0 z-40 px-6 py-3.5 transition-all duration-300">
        <div class="max-w-7xl mx-auto flex items-center justify-between gap-4">
            <!-- Brand Logo -->
            <a href="{{ route('welcome') }}" class="flex items-center gap-3 group shrink-0">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 border border-slate-700/80 p-1 flex items-center justify-center shadow-lg shadow-orange-500/10 group-hover:scale-105 group-hover:border-orange-500/40 transition duration-200">
                    <img src="{{ asset('images/logo-icon.png') }}" alt="MetaHub Logo" class="w-full h-full object-contain">
                </div>
                <div class="text-2xl font-black tracking-tight leading-none">
                    <span class="text-sky-400">Meta</span><span class="text-orange-500">Hub</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden lg:flex items-center gap-7 text-sm font-semibold text-slate-300">
                <a href="#marketplace" class="hover:text-orange-400 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-graduation-cap text-xs text-orange-400"></i>
                    <span>Courses & Notes</span>
                </a>
                <a href="#programs" class="hover:text-orange-400 transition">
                    <span>Programs</span>
                </a>
                <a href="#social-learning" class="hover:text-orange-400 transition">
                    <span>Social Learning</span>
                </a>
                <a href="#how-it-works" class="hover:text-orange-400 transition">
                    <span>How It Works</span>
                </a>
                <a href="#pulse" class="hover:text-orange-400 transition flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Live Pulse</span>
                </a>
                <a href="#faq" class="hover:text-orange-400 transition">
                    <span>FAQ</span>
                </a>
            </div>

            <!-- Header Actions & Quick Demo -->
            <div class="flex items-center gap-3 shrink-0">
                <!-- 1-Click Demo Quick Trigger -->
                <a href="#demo-section" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-orange-500/10 hover:bg-orange-500/20 border border-orange-500/30 text-orange-400 text-xs font-bold transition">
                    <i class="fa-solid fa-bolt text-xs"></i>
                    <span>1-Click Demo</span>
                </a>

                <a href="{{ route('login') }}" class="text-sm font-bold text-slate-300 hover:text-white px-4 py-2 rounded-xl border border-slate-700/80 hover:border-slate-500 bg-slate-900/60 transition">
                    Sign In
                </a>
                <a href="{{ route('register') }}" class="text-sm font-bold text-white px-5 py-2.5 rounded-xl gradient-orange-btn flex items-center gap-1.5">
                    <span>Join Platform</span>
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
            </div>
        </div>
    </nav>

    <!-- ═══ HERO SECTION (OpenLearning Flagship Layout) ═══ -->
    <header class="relative min-h-[92vh] flex items-center hero-mesh pt-12 pb-20 overflow-hidden">
        <!-- Background decorative ambient orbs -->
        <div class="absolute top-1/4 -left-32 w-96 h-96 bg-orange-600/15 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute bottom-1/4 -right-32 w-96 h-96 bg-sky-600/15 rounded-full blur-3xl pointer-events-none"></div>

        <div class="max-w-7xl mx-auto px-6 w-full relative z-10">
            <div class="grid lg:grid-cols-12 gap-12 items-center">

                <!-- Left Column: OpenLearning Headline & Search Finder -->
                <div class="lg:col-span-7 text-left space-y-6">

                    <!-- Platform Pill -->
                    <div class="inline-flex items-center gap-2.5 px-4 py-1.5 rounded-full border border-orange-500/30 bg-orange-500/10 text-orange-300 text-xs font-bold uppercase tracking-wider shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-orange-400 animate-ping"></span>
                        <i class="fa-solid fa-microchip"></i>
                        <span>AI-Ready Social Learning Platform</span>
                    </div>

                    <!-- Bold Headline -->
                    <h1 class="text-4xl sm:text-6xl xl:text-7xl font-black tracking-tight leading-[1.08] text-white">
                        Learn Together.<br>
                        <span class="ol-gradient-text">Master Your Degree.</span><br>
                        <span class="text-slate-200">Share What You Know.</span>
                    </h1>

                    <!-- Narrative Subtitle -->
                    <p class="text-base sm:text-lg text-slate-300 max-w-2xl leading-relaxed font-light">
                        The dedicated collaborative learning ecosystem for <strong class="text-white font-semibold">Faculty of Computing and Meta-Technology (META)</strong>, UPSI. Access verified lecture slides, past exam questions, and connect directly with senior peer tutors.
                    </p>

                    <!-- ═══ OPENLEARNING EMBEDDED COURSE FINDER & SEARCH BAR ═══ -->
                    <div class="bg-slate-900/90 border border-slate-700/80 rounded-3xl p-3 sm:p-4 shadow-2xl backdrop-blur-xl max-w-2xl">
                        <form action="{{ route('materials.search') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5">
                            <div class="relative flex-1">
                                <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-orange-400 pointer-events-none">
                                    <i class="fa-solid fa-magnifying-glass text-sm"></i>
                                </span>
                                <input type="text" name="query" placeholder="Enter course code (e.g. DTN3023, DTS3012)..."
                                       class="w-full pl-11 pr-4 py-3.5 bg-slate-950/80 border border-slate-700/60 rounded-2xl text-sm text-white placeholder-slate-400 focus:outline-none focus:border-orange-500 focus:ring-2 focus:ring-orange-500/25 transition">
                            </div>
                            <button type="submit" class="px-6 py-3.5 rounded-2xl font-bold text-sm text-white gradient-orange-btn whitespace-nowrap flex items-center justify-center gap-2 cursor-pointer">
                                <span>Find Notes</span>
                                <i class="fa-solid fa-arrow-right text-xs"></i>
                            </button>
                        </form>

                        <!-- Course Code Quick Badges -->
                        <div class="flex items-center gap-2 flex-wrap pt-3 mt-2 border-t border-slate-800/80 text-xs text-slate-400">
                            <span class="font-bold text-slate-400">Popular:</span>
                            <a href="{{ route('materials.search', ['query' => 'DTN3023']) }}" class="px-2.5 py-1 rounded-lg bg-slate-800/90 hover:bg-orange-500/20 hover:text-orange-300 transition text-[11px] font-semibold text-slate-300 border border-slate-700/50">
                                DTN3023 (Networks)
                            </a>
                            <a href="{{ route('materials.search', ['query' => 'DTS3012']) }}" class="px-2.5 py-1 rounded-lg bg-slate-800/90 hover:bg-orange-500/20 hover:text-orange-300 transition text-[11px] font-semibold text-slate-300 border border-slate-700/50">
                                DTS3012 (Programming)
                            </a>
                            <a href="{{ route('materials.search', ['query' => 'DES3023']) }}" class="px-2.5 py-1 rounded-lg bg-slate-800/90 hover:bg-orange-500/20 hover:text-orange-300 transition text-[11px] font-semibold text-slate-300 border border-slate-700/50">
                                DES3023 (OS)
                            </a>
                        </div>
                    </div>

                    <!-- Trust Metrics Strip -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-4 max-w-2xl text-left">
                        <div class="border-l-2 border-orange-500 pl-3">
                            <div class="text-xl font-black text-white">100% Free</div>
                            <div class="text-xs text-slate-400">For META Students</div>
                        </div>
                        <div class="border-l-2 border-sky-500 pl-3">
                            <div class="text-xl font-black text-white">3 Programs</div>
                            <div class="text-xs text-slate-400">AC10 · AT20 · AT46</div>
                        </div>
                        <div class="border-l-2 border-emerald-500 pl-3">
                            <div class="text-xl font-black text-white">4.8 / 5.0</div>
                            <div class="text-xs text-slate-400">Peer Star Ratings</div>
                        </div>
                        <div class="border-l-2 border-purple-500 pl-3">
                            <div class="text-xl font-black text-white">Instant</div>
                            <div class="text-xs text-slate-400">PDF In-App Viewer</div>
                        </div>
                    </div>

                </div>

                <!-- Right Column: OpenLearning Interactive Course & Social Showcase -->
                <div class="lg:col-span-5 relative">
                    <!-- Main Course Card Showcase -->
                    <div class="ol-card p-6 relative border-orange-500/40 shadow-2xl" style="box-shadow: 0 0 50px rgba(249, 115, 22, 0.18);">

                        <!-- Course Thumbnail / Banner Area -->
                        <div class="relative h-44 rounded-2xl overflow-hidden bg-gradient-to-tr from-slate-900 via-orange-950/60 to-slate-900 border border-slate-700/70 p-5 flex flex-col justify-between mb-5">
                            <div class="flex items-center justify-between z-10">
                                <span class="px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider bg-orange-500 text-white shadow-md">
                                    DTN3023 · Core
                                </span>
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-900/80 text-emerald-400 border border-emerald-500/30 backdrop-blur-md flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                    24 Active Downloads
                                </span>
                            </div>

                            <div class="z-10">
                                <div class="text-xs text-orange-300 font-bold uppercase tracking-wider mb-1">
                                    Computer Systems & Networks
                                </div>
                                <h3 class="text-xl font-black text-white leading-tight">
                                    4 Essential Elements of Computer Systems
                                </h3>
                            </div>

                            <!-- Decorative background icon -->
                            <i class="fa-solid fa-microchip absolute -bottom-4 -right-4 text-7xl text-white/5 pointer-events-none"></i>
                        </div>

                        <!-- Course Metadata Row -->
                        <div class="space-y-4">
                            <!-- Instructor / Senior Profile -->
                            <div class="flex items-center justify-between pb-4 border-b border-slate-800">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-orange-500/20 border border-orange-500/30 flex items-center justify-center font-bold text-orange-400">
                                        <i class="fa-solid fa-crown text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white flex items-center gap-1.5">
                                            <span>Firdaus Hakimi</span>
                                            <i class="fa-solid fa-circle-check text-sky-400 text-xs" title="Senior Verified"></i>
                                        </div>
                                        <div class="text-xs text-slate-400">Senior Student · Software Engineering (AC10)</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="flex items-center gap-1 text-amber-400 text-xs font-bold justify-end">
                                        <i class="fa-solid fa-star"></i>
                                        <span class="text-white font-extrabold text-sm">4.8</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400">24 reviews</div>
                                </div>
                            </div>

                            <!-- Course Outcomes List -->
                            <div class="space-y-2 text-xs text-slate-300">
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-check text-emerald-400"></i>
                                    <span>Hardware, Software, Peopleware & Dataware notes</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-check text-emerald-400"></i>
                                    <span>Midterm & Final Exam revision questions included</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <i class="fa-solid fa-check text-emerald-400"></i>
                                    <span>Peer discussion available via in-app chatbox</span>
                                </div>
                            </div>

                            <!-- Course Action CTA -->
                            <div class="pt-2 flex items-center gap-2.5">
                                <a href="{{ route('login') }}" class="flex-1 py-3 text-center text-xs font-bold text-white rounded-xl gradient-orange-btn">
                                    <i class="fa-solid fa-eye mr-1.5"></i> Preview Course Notes
                                </a>
                                <a href="{{ route('login') }}" class="px-4 py-3 text-center text-xs font-bold text-slate-300 bg-slate-800/80 hover:bg-slate-800 border border-slate-700/80 rounded-xl transition">
                                    <i class="fa-solid fa-comments mr-1"></i> Ask Senior
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Floating Floating Social Badge 1 (Top Right) -->
                    <div class="hidden sm:flex items-center gap-3 p-3.5 rounded-2xl bg-slate-900/90 border border-slate-700/80 shadow-2xl backdrop-blur-xl absolute -top-6 -right-6 float-slow">
                        <div class="w-9 h-9 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-comment-dots text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Nurin (Junior · IT)</div>
                            <div class="text-[11px] text-emerald-400">"This note saved my test 1!"</div>
                        </div>
                    </div>

                    <!-- Floating Floating Social Badge 2 (Bottom Left) -->
                    <div class="hidden sm:flex items-center gap-3 p-3.5 rounded-2xl bg-slate-900/90 border border-slate-700/80 shadow-2xl backdrop-blur-xl absolute -bottom-6 -left-6 float-delayed">
                        <div class="w-9 h-9 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-user-tie text-sm"></i>
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Amirul (Alumni · SE)</div>
                            <div class="text-[11px] text-slate-400">Uploaded 3 Industry Blueprints</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- ═══ INSTITUTIONAL ACCREDITATION & PROGRAM STRIP (OpenLearning Partner Bar) ═══ -->
    <section id="programs" class="py-12 border-y border-slate-800/80 bg-slate-950/60 relative">
        <div class="max-w-7xl mx-auto px-6">
            <p class="text-xs text-slate-400 uppercase tracking-widest font-bold text-center mb-6">
                Official Academic Repository For The 3 Programs of Fakulti Komputeran & Meta-Teknologi (META), UPSI
            </p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- Program 1: SE -->
                <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-orange-500/40 transition flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-orange-500/15 border border-orange-500/30 flex items-center justify-center text-orange-400 shrink-0">
                        <i class="fa-solid fa-code text-lg"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-black text-orange-400 uppercase tracking-wider block">Program Code AC10</span>
                        <h4 class="text-sm font-bold text-white">Software Engineering</h4>
                        <p class="text-xs text-slate-400">Algorithms, Architecture & Web Development</p>
                    </div>
                </div>

                <!-- Program 2: IT -->
                <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-sky-500/40 transition flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-sky-400 shrink-0">
                        <i class="fa-solid fa-network-wired text-lg"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-black text-sky-400 uppercase tracking-wider block">Program Code AT20</span>
                        <h4 class="text-sm font-bold text-white">Information Technology</h4>
                        <p class="text-xs text-slate-400">Networking, Cybersecurity & Database Systems</p>
                    </div>
                </div>

                <!-- Program 3: Multimedia -->
                <div class="p-4 rounded-2xl bg-slate-900/70 border border-slate-800 hover:border-purple-500/40 transition flex items-center gap-4">
                    <div class="w-12 h-12 rounded-xl bg-purple-500/15 border border-purple-500/30 flex items-center justify-center text-purple-400 shrink-0">
                        <i class="fa-solid fa-wand-magic-sparkles text-lg"></i>
                    </div>
                    <div>
                        <span class="text-[11px] font-black text-purple-400 uppercase tracking-wider block">Program Code AT46</span>
                        <h4 class="text-sm font-bold text-white">Multimedia Computing</h4>
                        <p class="text-xs text-slate-400">UI/UX, 3D Graphics, Game Tech & Animation</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ COURSE & MATERIAL MARKETPLACE (OpenLearning Course Catalog) ═══ -->
    <section id="marketplace" class="py-24 relative">
        <div class="max-w-7xl mx-auto px-6 reveal">
            <!-- Section Header -->
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                <div>
                    <span class="text-xs font-black uppercase tracking-widest text-orange-400 mb-2 block">
                        Verified Academic Catalog
                    </span>
                    <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white">
                        Explore <span class="ol-gradient-text">Courses & Study Materials</span>
                    </h2>
                    <p class="text-slate-400 text-sm md:text-base mt-2 max-w-xl">
                        Browse top-rated lecture notes, lab sheets, and past-year exam answers created and vetted by META UPSI seniors and alumni.
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a href="{{ route('materials.search') }}" class="px-5 py-2.5 rounded-xl text-xs font-bold text-white gradient-orange-btn flex items-center gap-2">
                        <span>Browse All Materials</span>
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>

            <!-- Program Filter Tabs -->
            <div class="flex items-center gap-2 overflow-x-auto pb-4 mb-8 scrollbar-none text-xs font-bold" id="program-tabs">
                <button class="tab-pill active px-4 py-2.5 rounded-xl border border-orange-500/40 bg-orange-500 text-white transition cursor-pointer" data-filter="all">
                    All Courses
                </button>
                <button class="tab-pill px-4 py-2.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white transition cursor-pointer" data-filter="se">
                    Software Engineering (AC10)
                </button>
                <button class="tab-pill px-4 py-2.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white transition cursor-pointer" data-filter="it">
                    Information Technology (AT20)
                </button>
                <button class="tab-pill px-4 py-2.5 rounded-xl border border-slate-700 bg-slate-900/60 text-slate-300 hover:text-white transition cursor-pointer" data-filter="mm">
                    Multimedia (AT46)
                </button>
            </div>

            <!-- OpenLearning Style Course Grid -->
            @php
                $popularMaterials = rescue(fn() => \App\Models\LearningMaterial::withAvg('ratings', 'rating')
                    ->with('user')
                    ->orderByDesc('ratings_avg_rating')
                    ->take(6)
                    ->get(), collect());
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="course-grid">
                @forelse($popularMaterials as $material)
                    <div class="ol-course-card group">
                        <!-- Card Banner -->
                        <div class="h-40 bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 p-5 flex flex-col justify-between relative overflow-hidden border-b border-slate-800">
                            <div class="flex items-center justify-between z-10">
                                <span class="px-2.5 py-1 rounded-md text-[11px] font-black uppercase tracking-wider bg-orange-500 text-white shadow-sm">
                                    {{ $material->course_code }}
                                </span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-900/80 text-sky-400 border border-sky-500/30">
                                    {{ strtoupper($material->file_type ?? 'PDF') }}
                                </span>
                            </div>

                            <div class="z-10">
                                <span class="text-[11px] text-slate-400 font-semibold block truncate">
                                    {{ $material->subject ?? 'Computer Networks & Systems' }}
                                </span>
                                <h3 class="text-base font-bold text-white group-hover:text-orange-400 transition leading-snug line-clamp-1">
                                    {{ $material->title }}
                                </h3>
                            </div>

                            <!-- Decorative background icon -->
                            <i class="fa-solid fa-file-pdf absolute -bottom-2 -right-2 text-6xl text-white/5 pointer-events-none group-hover:scale-110 transition duration-300"></i>
                        </div>

                        <!-- Card Content -->
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <p class="text-xs text-slate-400 line-clamp-2 leading-relaxed">
                                {{ $material->description ?? 'Comprehensive lecture notes and exam revision resources vetted by META seniors.' }}
                            </p>

                            <!-- Author & Ratings -->
                            <div class="pt-3 border-t border-slate-800/80 flex items-center justify-between">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <div class="w-8 h-8 rounded-lg bg-slate-800 text-orange-400 flex items-center justify-center font-bold text-xs shrink-0 border border-slate-700">
                                        {{ substr($material->user->name ?? 'User', 0, 1) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-xs font-bold text-white truncate">
                                            {{ $material->user->name ?? 'Senior Mentor' }}
                                        </div>
                                        <div class="text-[10px] text-orange-400 font-semibold capitalize">
                                            {{ $material->user->role ?? 'Senior' }}
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1.5 text-xs text-amber-400 font-extrabold shrink-0">
                                    <i class="fa-solid fa-star"></i>
                                    <span class="text-white">{{ number_format($material->ratings_avg_rating ?? 4.8, 1) }}</span>
                                </div>
                            </div>

                            <!-- Card Action Button -->
                            <a href="{{ route('login') }}" class="w-full py-2.5 text-center text-xs font-bold rounded-xl bg-slate-800/80 hover:bg-orange-500 hover:text-white text-slate-300 border border-slate-700/80 hover:border-orange-500 transition duration-200 flex items-center justify-center gap-1.5">
                                <i class="fa-solid fa-book-open-reader text-xs"></i>
                                <span>Access Material</span>
                            </a>
                        </div>
                    </div>
                @empty
                    <!-- Fallback Mock Cards if Database has no materials -->
                    <div class="ol-course-card group">
                        <div class="h-40 bg-gradient-to-tr from-slate-900 to-orange-950/40 p-5 flex flex-col justify-between border-b border-slate-800">
                            <span class="px-2.5 py-1 rounded-md text-[11px] font-black bg-orange-500 text-white w-max">DTN3023</span>
                            <h3 class="text-base font-bold text-white">Computer Systems Elements & Architecture</h3>
                        </div>
                        <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                            <p class="text-xs text-slate-400">Hardware, software, peopleware, dataware and connectivity introduction notes.</p>
                            <a href="{{ route('login') }}" class="w-full py-2.5 text-center text-xs font-bold rounded-xl bg-slate-800 text-slate-300 hover:bg-orange-500 hover:text-white transition">
                                Access Material
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ═══ THE OPENLEARNING SOCIAL LEARNING MODEL (3 Core Pillars) ═══ -->
    <section id="social-learning" class="py-24 bg-slate-950/70 border-y border-slate-800/80 relative">
        <div class="max-w-7xl mx-auto px-6 reveal">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-xs font-black uppercase tracking-widest text-sky-400 mb-2 block">
                    The OpenLearning Model
                </span>
                <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white">
                    Education Built on <span class="ol-blue-gradient-text">Social Collaboration</span>
                </h2>
                <p class="text-slate-400 text-sm md:text-base mt-3">
                    Rather than studying in isolation, MetaHub connects juniors, seniors, and alumni across META UPSI so everyone grows together through constructive peer engagement.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Pillar 1 -->
                <div class="ol-card p-8 flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-orange-500/15 border border-orange-500/30 flex items-center justify-center text-orange-400 mb-6">
                            <i class="fa-solid fa-bullseye text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">1. Outcome-Based Content</h3>
                        <p class="text-sm text-slate-400 leading-relaxed mb-4">
                            Every piece of study material is tagged with specific course codes, weekly syllabus topics, and exam learning outcomes (CLO) so you never waste time studying irrelevant topics.
                        </p>
                    </div>
                    <ul class="space-y-2.5 text-xs text-slate-300 pt-4 border-t border-slate-800">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-orange-400"></i>
                            <span>Past-year midterm & final question sets</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-orange-400"></i>
                            <span>In-app PDF viewer without mandatory download</span>
                        </li>
                    </ul>
                </div>

                <!-- Pillar 2 -->
                <div class="ol-card p-8 flex flex-col justify-between border-sky-500/40" style="box-shadow: 0 0 40px rgba(14, 165, 233, 0.1);">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-sky-400 mb-6">
                            <i class="fa-solid fa-comments text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">2. Direct Peer Mentorship</h3>
                        <p class="text-sm text-slate-400 leading-relaxed mb-4">
                            Connect with senior students who took the exact course before. Send questions, clarify assignment guidelines, and receive actionable tips inside the dedicated peer chatbox.
                        </p>
                    </div>
                    <ul class="space-y-2.5 text-xs text-slate-300 pt-4 border-t border-slate-800">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-sky-400"></i>
                            <span>One-on-one direct message channel</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-sky-400"></i>
                            <span>Share study materials directly into chat</span>
                        </li>
                    </ul>
                </div>

                <!-- Pillar 3 -->
                <div class="ol-card p-8 flex flex-col justify-between">
                    <div>
                        <div class="w-14 h-14 rounded-2xl bg-purple-500/15 border border-purple-500/30 flex items-center justify-center text-purple-400 mb-6">
                            <i class="fa-solid fa-medal text-2xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">3. Reputation & Verification</h3>
                        <p class="text-sm text-slate-400 leading-relaxed mb-4">
                            Seniors and alumni gain recognized contribution badges, download counters, and peer reviews that validate their academic knowledge and leadership within the faculty.
                        </p>
                    </div>
                    <ul class="space-y-2.5 text-xs text-slate-300 pt-4 border-t border-slate-800">
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-purple-400"></i>
                            <span>Vetted institutional role assignment</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-purple-400"></i>
                            <span>Constructive ratings & review feedback</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ LIVE COMMUNITY ACTIVITY PULSE STREAM ═══ -->
    <section id="pulse" class="py-20 relative">
        <div class="max-w-7xl mx-auto px-6 reveal">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-bold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30 mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                    COMMUNITY PULSE
                </span>
                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-white">
                    What's Happening on <span class="ol-gradient-text">MetaHub Right Now</span>
                </h2>
                <p class="text-slate-400 text-sm mt-2">
                    Real-time academic collaboration happening across META UPSI.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Pulse Item 1 -->
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-orange-500/15 text-orange-400 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-cloud-arrow-up text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">New Note Uploaded</p>
                        <p class="text-[11px] text-slate-400 truncate">DTN3023 Chapter 4 Slides</p>
                        <span class="text-[10px] text-orange-400 font-semibold">Firdaus (Senior) · 8m ago</span>
                    </div>
                </div>

                <!-- Pulse Item 2 -->
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-amber-500/15 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-star text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">New 5.0 Star Review</p>
                        <p class="text-[11px] text-slate-400 truncate">"Clear explanation of OOP"</p>
                        <span class="text-[10px] text-amber-400 font-semibold">Nurin (Junior) · 18m ago</span>
                    </div>
                </div>

                <!-- Pulse Item 3 -->
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-sky-500/15 text-sky-400 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-cloud-arrow-down text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">Note Downloaded</p>
                        <p class="text-[11px] text-slate-400 truncate">Operating System Revision</p>
                        <span class="text-[10px] text-sky-400 font-semibold">Balqis (Junior) · 32m ago</span>
                    </div>
                </div>

                <!-- Pulse Item 4 -->
                <div class="p-4 rounded-2xl bg-slate-900/80 border border-slate-800 flex items-start gap-3">
                    <div class="w-9 h-9 rounded-xl bg-purple-500/15 text-purple-400 flex items-center justify-center shrink-0 mt-0.5">
                        <i class="fa-solid fa-comments text-xs"></i>
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-white truncate">Peer Chat Discussion</p>
                        <p class="text-[11px] text-slate-400 truncate">FYP Title Consultation</p>
                        <span class="text-[10px] text-purple-400 font-semibold">Amirul (Alumni) · 1h ago</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ AUDIENCE PATHWAYS (Junior vs Senior vs Alumni) ═══ -->
    <section id="pathways" class="py-24 bg-slate-950/60 border-t border-slate-800/80">
        <div class="max-w-7xl mx-auto px-6 reveal">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-black uppercase tracking-widest text-orange-400 mb-2 block">
                    Tailored Pathways
                </span>
                <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white">
                    Designed for <span class="ol-gradient-text">Every Academic Stage</span>
                </h2>
                <p class="text-slate-400 text-sm md:text-base mt-2">
                    Whether you are just beginning in Semester 1 or graduating into the software industry, MetaHub has specific tools for you.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Pathway 1: Junior -->
                <div class="ol-card p-8 border-sky-500/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-sky-500/15 text-sky-400 border border-sky-500/30">
                                Semester 1 – 4
                            </span>
                            <i class="fa-solid fa-user-graduate text-2xl text-sky-400"></i>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-2">Junior Student</h3>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">
                            Access top-tier lecture summaries and avoid starting from scratch. Get mentored directly by seniors who excelled before you.
                        </p>
                        <ul class="space-y-3 text-xs text-slate-300">
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-sky-400"></i>
                                <span>Search & download materials across AC10, AT20, AT46</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-sky-400"></i>
                                <span>Preview PDF notes in-browser</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-sky-400"></i>
                                <span>Direct message seniors for study tips</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-sky-400"></i>
                                <span>Rate materials & write helpful peer reviews</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pt-8 mt-6 border-t border-slate-800">
                        <a href="{{ route('register') }}" class="w-full block py-3 text-center text-xs font-bold rounded-xl bg-sky-600 hover:bg-sky-500 text-white transition">
                            Join as Junior Student
                        </a>
                    </div>
                </div>

                <!-- Pathway 2: Senior -->
                <div class="ol-card p-8 border-orange-500/50 flex flex-col justify-between relative overflow-hidden" style="box-shadow: 0 0 50px rgba(249, 115, 22, 0.15);">
                    <div class="absolute top-0 right-0 bg-gradient-to-l from-orange-500 to-amber-500 text-white font-black text-[10px] uppercase tracking-wider px-4 py-1 rounded-bl-xl">
                        Lead Contributor
                    </div>
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-orange-500/15 text-orange-400 border border-orange-500/30">
                                Semester 5+
                            </span>
                            <i class="fa-solid fa-crown text-2xl text-orange-400"></i>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-2">Senior Student</h3>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">
                            Publish high-value study materials, build your academic profile, and mentor the next cohort of computing students.
                        </p>
                        <ul class="space-y-3 text-xs text-slate-300">
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-orange-400"></i>
                                <span>Upload learning materials (PDF, DOCX, ZIP)</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-orange-400"></i>
                                <span>Manage & delete own uploaded materials</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-orange-400"></i>
                                <span>Share study materials directly into chatbox</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-orange-400"></i>
                                <span>Earn verified Senior Contributor badges</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pt-8 mt-6 border-t border-slate-800">
                        <a href="{{ route('register') }}" class="w-full block py-3 text-center text-xs font-bold rounded-xl gradient-orange-btn text-white">
                            Join as Senior Contributor
                        </a>
                    </div>
                </div>

                <!-- Pathway 3: Alumni -->
                <div class="ol-card p-8 border-purple-500/30 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-6">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-purple-500/15 text-purple-400 border border-purple-500/30">
                                @alumni.upsi.edu.my
                            </span>
                            <i class="fa-solid fa-user-tie text-2xl text-purple-400"></i>
                        </div>
                        <h3 class="text-2xl font-black text-white mb-2">Alumni & Industry</h3>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">
                            Give back to FKMT. Share real-world software blueprints, FYP architectural frameworks, and career guidance.
                        </p>
                        <ul class="space-y-3 text-xs text-slate-300">
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-purple-400"></i>
                                <span>Share industry references & blueprints</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-purple-400"></i>
                                <span>Offer FYP advice & tech stack guidance</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="fa-solid fa-check text-purple-400"></i>
                                <span>Maintain lifelong connection with META faculty</span>
                            </li>
                        </ul>
                    </div>

                    <div class="pt-8 mt-6 border-t border-slate-800">
                        <a href="{{ route('register') }}" class="w-full block py-3 text-center text-xs font-bold rounded-xl bg-purple-600 hover:bg-purple-500 text-white transition">
                            Join as Alumni Member
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ STUDENT TESTIMONIALS (OpenLearning Learner Stories) ═══ -->
    <section class="py-24 relative">
        <div class="max-w-7xl mx-auto px-6 reveal">
            <div class="text-center max-w-2xl mx-auto mb-16">
                <span class="text-xs font-black uppercase tracking-widest text-emerald-400 mb-2 block">
                    Learner Stories
                </span>
                <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white">
                    Loved by <span class="ol-gradient-text">UPSI Computing Students</span>
                </h2>
                <p class="text-slate-400 text-sm md:text-base mt-2">
                    Here is what students and mentors across META FKMT have to say.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Testimonial 1 -->
                <div class="ol-card p-7 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center gap-1 text-amber-400 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed italic">
                            "Finding past-year exam guides for DTN3023 used to take days of asking around WhatsApp groups. On MetaHub, I found the exact slides and could ask the senior author directly."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-800 mt-6">
                        <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 font-bold flex items-center justify-center text-sm border border-sky-500/30">
                            NS
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Nurin Syazliyana</div>
                            <div class="text-[10px] text-slate-400">Junior (Sem 2) · Information Technology (AT20)</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 2 -->
                <div class="ol-card p-7 flex flex-col justify-between border-orange-500/40">
                    <div class="space-y-4">
                        <div class="flex items-center gap-1 text-amber-400 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed italic">
                            "Uploading my Structured Programming summaries helped over 50 juniors pass their midterm. It feels amazing to leave an academic legacy before graduating from META."
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-800 mt-6">
                        <div class="w-10 h-10 rounded-xl bg-orange-500/20 text-orange-400 font-bold flex items-center justify-center text-sm border border-orange-500/30">
                            FH
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Muhammad Firdaus Hakimi</div>
                            <div class="text-[10px] text-orange-400 font-semibold">Senior (Sem 5) · Software Engineering (AC10)</div>
                        </div>
                    </div>
                </div>

                <!-- Testimonial 3 -->
                <div class="ol-card p-7 flex flex-col justify-between">
                    <div class="space-y-4">
                        <div class="flex items-center gap-1 text-amber-400 text-xs">
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                        </div>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed italic">
                            "The in-app PDF preview is fantastic. You do not need to fill your laptop drive with random files just to see if a lecture note is useful. Clean and fast!"
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-6 border-t border-slate-800 mt-6">
                        <div class="w-10 h-10 rounded-xl bg-purple-500/20 text-purple-400 font-bold flex items-center justify-center text-sm border border-purple-500/30">
                            WB
                        </div>
                        <div>
                            <div class="text-xs font-bold text-white">Wan Nur Balqis</div>
                            <div class="text-[10px] text-slate-400">Junior (Sem 3) · Multimedia (AT46)</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ INTERACTIVE FAQ ACCORDION (OpenLearning Style) ═══ -->
    <section id="faq" class="py-24 bg-slate-950/70 border-y border-slate-800/80">
        <div class="max-w-4xl mx-auto px-6 reveal">
            <div class="text-center mb-16">
                <span class="text-xs font-black uppercase tracking-widest text-orange-400 mb-2 block">
                    Got Questions?
                </span>
                <h2 class="text-3xl md:text-5xl font-black tracking-tight text-white">
                    Frequently Asked <span class="ol-gradient-text">Questions</span>
                </h2>
                <p class="text-slate-400 text-sm md:text-base mt-2">
                    Everything you need to know about using MetaHub at META UPSI.
                </p>
            </div>

            <div class="space-y-4" id="faq-accordion">
                <!-- FAQ Item 1 -->
                <div class="faq-item rounded-2xl bg-slate-900/80 border border-slate-800 p-5 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-4 font-bold text-sm text-white">
                        <span>Who can register and use MetaHub?</span>
                        <i class="fa-solid fa-chevron-down faq-icon transition text-slate-400 text-xs"></i>
                    </div>
                    <div class="faq-answer mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                        MetaHub is exclusively restricted to students and alumni of the <strong class="text-slate-200">Faculty of Computing and Meta-Technology (META / FKMT)</strong> at Universiti Pendidikan Sultan Idris (UPSI). You must register with an official institutional email (@siswa.upsi.edu.my or @alumni.upsi.edu.my).
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="faq-item rounded-2xl bg-slate-900/80 border border-slate-800 p-5 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-4 font-bold text-sm text-white">
                        <span>How is my Semester and Role determined?</span>
                        <i class="fa-solid fa-chevron-down faq-icon transition text-slate-400 text-xs"></i>
                    </div>
                    <div class="faq-answer mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                        Your semester and role are calculated automatically from your UPSI matric number during registration. For example, D2024 matriculates are enrolled in Semester 5 (Senior), D2025 matriculates in Semester 2 (Junior), and D2022 or earlier are classified as Alumni. The semester field is locked to prevent tampering.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="faq-item rounded-2xl bg-slate-900/80 border border-slate-800 p-5 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-4 font-bold text-sm text-white">
                        <span>What are the three official META programs supported?</span>
                        <i class="fa-solid fa-chevron-down faq-icon transition text-slate-400 text-xs"></i>
                    </div>
                    <div class="faq-answer mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                        MetaHub precisely supports the 3 official undergraduate programs under FKMT: <strong class="text-slate-200">Software Engineering (AC10)</strong>, <strong class="text-slate-200">Information Technology (AT20)</strong>, and <strong class="text-slate-200">Multimedia (AT46)</strong>.
                    </div>
                </div>

                <!-- FAQ Item 4 -->
                <div class="faq-item rounded-2xl bg-slate-900/80 border border-slate-800 p-5 transition cursor-pointer">
                    <div class="flex items-center justify-between gap-4 font-bold text-sm text-white">
                        <span>Who has permission to upload study materials?</span>
                        <i class="fa-solid fa-chevron-down faq-icon transition text-slate-400 text-xs"></i>
                    </div>
                    <div class="faq-answer mt-3 text-xs sm:text-sm text-slate-400 leading-relaxed">
                        To maintain top academic quality and avoid junk files, only <strong class="text-slate-200">Senior Students (Semester 5+)</strong> and <strong class="text-slate-200">Alumni</strong> can upload materials. Juniors can search, preview, download, rate, and chat with seniors.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ HIGH-CONVERTING FINAL CTA WITH 1-CLICK DEMO (OpenLearning Style) ═══ -->
    <section id="demo-section" class="py-24 relative overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-600/20 via-slate-950 to-sky-600/15 pointer-events-none"></div>
        <div class="absolute top-0 left-1/2 -translate-x-1/2 w-full max-w-4xl h-px bg-gradient-to-r from-transparent via-orange-500/60 to-transparent"></div>

        <div class="max-w-4xl mx-auto px-6 text-center relative z-10 reveal">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-orange-600 via-orange-500 to-amber-400 flex items-center justify-center mx-auto mb-6 shadow-2xl shadow-orange-500/40">
                <i class="fa-solid fa-graduation-cap text-white text-3xl"></i>
            </div>

            <h2 class="text-4xl md:text-6xl font-black tracking-tight mb-5 leading-tight text-white">
                Ready to Experience <span class="ol-gradient-text">MetaHub?</span>
            </h2>

            <p class="text-slate-300 text-sm md:text-lg mb-10 max-w-xl mx-auto leading-relaxed">
                Join your fellow UPSI computing peers today. Register with your student email or try our instant 1-Click Demo accounts below.
            </p>

            <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mb-14">
                <a href="{{ route('register') }}" class="w-full sm:w-auto px-10 py-4 text-base font-bold text-white rounded-2xl gradient-orange-btn flex items-center justify-center gap-2">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Create Free Account</span>
                </a>
                <a href="{{ route('login') }}" class="w-full sm:w-auto px-10 py-4 text-base font-bold text-slate-300 hover:text-white rounded-2xl border border-slate-700 hover:border-slate-500 bg-slate-900/80 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-arrow-right-to-bracket"></i>
                    <span>Sign In With Credentials</span>
                </a>
            </div>

            <!-- ═══ 1-CLICK DEMO ACCOUNTS STRIP ═══ -->
            <div class="p-6 rounded-3xl bg-slate-900/90 border border-slate-800/90 max-w-2xl mx-auto text-center shadow-xl">
                <div class="flex items-center justify-center gap-2 mb-2 text-xs font-black uppercase tracking-widest text-orange-400">
                    <i class="fa-solid fa-bolt"></i>
                    <span>1-Click Evaluator & Demo Accounts</span>
                </div>
                <p class="text-xs text-slate-400 mb-5">
                    Click any role below to sign in instantly without typing credentials:
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <!-- Senior Demo -->
                    <form action="{{ route('demo.login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" value="senior">
                        <button type="submit" class="w-full py-3 px-3 text-xs font-bold rounded-xl bg-amber-950/70 hover:bg-amber-900/80 border border-amber-800/60 text-amber-300 transition shadow-sm cursor-pointer flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-crown"></i>
                            <span>Senior (Firdaus)</span>
                        </button>
                    </form>

                    <!-- Junior Demo -->
                    <form action="{{ route('demo.login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" value="junior">
                        <button type="submit" class="w-full py-3 px-3 text-xs font-bold rounded-xl bg-sky-950/70 hover:bg-sky-900/80 border border-sky-800/60 text-sky-300 transition shadow-sm cursor-pointer flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-user-graduate"></i>
                            <span>Junior (Nurin)</span>
                        </button>
                    </form>

                    <!-- Alumni Demo -->
                    <form action="{{ route('demo.login') }}" method="POST">
                        @csrf
                        <input type="hidden" name="role" value="alumni">
                        <button type="submit" class="w-full py-3 px-3 text-xs font-bold rounded-xl bg-purple-950/70 hover:bg-purple-900/80 border border-purple-800/60 text-purple-300 transition shadow-sm cursor-pointer flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-user-tie"></i>
                            <span>Alumni (Amirul)</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- ═══ OPENLEARNING-STYLE MULTI-COLUMN FOOTER ═══ -->
    <footer class="border-t border-slate-800/80 bg-slate-950 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-10 mb-12">
                <!-- Col 1: Brand & Faculty Note -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-slate-900 via-slate-800 to-slate-900 border border-slate-800 p-1 flex items-center justify-center shadow">
                            <img src="{{ asset('images/logo-icon.png') }}" alt="MetaHub Logo" class="w-full h-full object-contain">
                        </div>
                        <span class="text-xl font-black tracking-tight">
                            <span class="text-sky-400">Meta</span><span class="text-orange-500">Hub</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-400 leading-relaxed max-w-sm">
                        The exclusive academic knowledge-sharing and peer collaboration platform for the Faculty of Computing and Meta-Technology (META / FKMT), Universiti Pendidikan Sultan Idris (UPSI).
                    </p>
                    <div class="text-[11px] text-slate-500 flex items-center gap-2">
                        <i class="fa-solid fa-location-dot text-orange-400"></i>
                        <span>Tanjong Malim, Perak, Malaysia</span>
                    </div>
                </div>

                <!-- Col 2: Academic Programs -->
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-200 mb-4">META Programs</h5>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li>
                            <a href="{{ route('materials.search', ['query' => 'Software Engineering']) }}" class="hover:text-orange-400 transition">
                                Software Engineering (AC10)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('materials.search', ['query' => 'Information Technology']) }}" class="hover:text-orange-400 transition">
                                Information Technology (AT20)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('materials.search', ['query' => 'Multimedia']) }}" class="hover:text-orange-400 transition">
                                Multimedia Computing (AT46)
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('materials.search') }}" class="hover:text-orange-400 transition">
                                Past Year Exam Papers
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Student Hub -->
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-200 mb-4">Student Hub</h5>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li><a href="{{ route('login') }}" class="hover:text-orange-400 transition">Student Sign In</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-orange-400 transition">Create Account</a></li>
                        <li><a href="#pathways" class="hover:text-orange-400 transition">Role Pathways</a></li>
                        <li><a href="#faq" class="hover:text-orange-400 transition">FAQ & Help</a></li>
                    </ul>
                </div>

                <!-- Col 4: Platform Security & Tech -->
                <div>
                    <h5 class="text-xs font-black uppercase tracking-wider text-slate-200 mb-4">Security & Auth</h5>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li class="flex items-center gap-1.5">
                            <i class="fa-solid fa-lock text-[10px] text-emerald-400"></i>
                            <span>Institutional Email Domain</span>
                        </li>
                        <li class="flex items-center gap-1.5">
                            <i class="fa-solid fa-shield-halved text-[10px] text-sky-400"></i>
                            <span>Auto-Calculated Semester</span>
                        </li>
                        <li class="flex items-center gap-1.5">
                            <i class="fa-solid fa-user-shield text-[10px] text-orange-400"></i>
                            <span>Vetted Contributor System</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Disclaimer -->
            <div class="pt-8 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
                <p>© {{ date('Y') }} MetaHub · Fakulti Komputeran dan Meta-Teknologi (FKMT), UPSI.</p>
                <p>Designed with OpenLearning social constructivist architecture.</p>
            </div>
        </div>
    </footer>

    <!-- ═══ INTERACTIVE SCRIPTS ═══ -->
    <script>
        // Smooth scroll for anchor navigation
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#') return;
                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });

        // Intersection Observer for scroll animations
        const revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

        // Interactive FAQ Accordion
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', () => {
                const isOpen = item.classList.contains('open');
                // Close other items
                document.querySelectorAll('.faq-item').forEach(other => other.classList.remove('open'));
                if (!isOpen) {
                    item.classList.add('open');
                }
            });
        });

        // Filter Tabs for Courses
        document.querySelectorAll('#program-tabs .tab-pill').forEach(pill => {
            pill.addEventListener('click', function() {
                document.querySelectorAll('#program-tabs .tab-pill').forEach(p => p.classList.remove('active'));
                this.classList.add('active');

                // Visual filter effect on course cards
                const filter = this.dataset.filter;
                const cards = document.querySelectorAll('#course-grid .ol-course-card');
                cards.forEach(card => {
                    card.style.opacity = '0.5';
                    setTimeout(() => {
                        card.style.opacity = '1';
                    }, 180);
                });
            });
        });
    </script>
</body>
</html>
