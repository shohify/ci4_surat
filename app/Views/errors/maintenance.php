
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#080f20">

    <title>Maintenance</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" href="assets/images/mso.png" type="image/x-icon">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                        }
                    },
                    animation: {
                        'float': 'float 6s ease-in-out infinite',
                        'pulse-soft': 'pulseSoft 3s ease-in-out infinite',
                        'spin-slow': 'spin 12s linear infinite',
                        'fade-up': 'fadeUp .8s ease-out both',
                    },
                    keyframes: {
                        float: {
                            '0%, 100%': { transform: 'translateY(0)' },
                            '50%': { transform: 'translateY(-12px)' },
                        },
                        pulseSoft: {
                            '0%, 100%': { opacity: '.5' },
                            '50%': { opacity: '1' },
                        },
                        fadeUp: {
                            from: {
                                opacity: '0',
                                transform: 'translateY(24px)'
                            },
                            to: {
                                opacity: '1',
                                transform: 'translateY(0)'
                            },
                        }
                    }
                }
            }
        }
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: #080f20;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .grid-pattern {
            background-image:
                linear-gradient(rgba(148,163,184,.045) 1px, transparent 1px),
                linear-gradient(90deg, rgba(148,163,184,.045) 1px, transparent 1px);
            background-size: 48px 48px;
            mask-image: linear-gradient(to bottom, black, transparent 90%);
        }

        .glass {
            background: rgba(15, 29, 53, .72);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(148, 163, 184, .13);
        }

        .glow {
            box-shadow: 0 0 80px rgba(37, 99, 235, .15);
        }

        .orb {
            filter: blur(100px);
            pointer-events: none;
        }

        .progress-shine {
            background: linear-gradient(
                90deg,
                #2563eb,
                #60a5fa,
                #2563eb
            );
            background-size: 200% 100%;
            animation: progress 3s linear infinite;
        }

        @keyframes progress {
            to {
                background-position: 200% 0;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body class="min-h-screen overflow-x-hidden text-white antialiased">

    <!-- Background -->
    <div class="fixed inset-0 pointer-events-none overflow-hidden">

        <div class="absolute inset-0 grid-pattern"></div>

        <div class="orb absolute -top-40 -left-40 h-[450px] w-[450px] rounded-full bg-blue-700/30"></div>

        <div class="orb absolute top-1/3 -right-40 h-[450px] w-[450px] rounded-full bg-indigo-600/20"></div>

        <div class="orb absolute -bottom-40 left-1/3 h-[400px] w-[400px] rounded-full bg-cyan-600/10"></div>

    </div>

    <!-- Main -->
    <main class="relative z-10 min-h-screen flex flex-col">

        <!-- Header -->
        <header class="w-full border-b border-white/[0.06]">

            <div class="mx-auto max-w-7xl px-6 lg:px-10">

                <div class="flex h-20 items-center justify-between">

                    <!-- Brand -->
                    <a href="#" class="flex items-center gap-3">

                        <img
                            src="assets/images/mso.png"
                            alt="MSO Logo"
                            class="h-10 w-10 object-contain"
                        >

                        <div>
                            <div class="text-base font-extrabold tracking-wide">
                                MITRANET
                            </div>

                            <div class="text-[9px] font-semibold tracking-[.24em] text-slate-400">
                                SOFTWARE ONLINE
                            </div>
                        </div>

                    </a>

                    <!-- Status -->
                    <!-- <div class="hidden sm:flex items-center gap-2 rounded-full border border-blue-400/20 bg-blue-500/10 px-4 py-2">

                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-blue-400"></span>
                        </span>

                        <span class="text-xs font-semibold tracking-wide text-blue-300">
                            MAINTENANCE MODE
                        </span>

                    </div> -->

                    <div class="sm:hidden rounded-full border border-blue-400/20 bg-blue-500/10 px-3 py-2 text-[10px] font-bold text-blue-300">
                        SYSTEM UPDATE
                    </div>

                </div>

            </div>

        </header>


        <!-- Content -->
        <section class="flex flex-1 items-center">

            <div class="mx-auto grid w-full max-w-7xl items-center gap-16 px-6 py-16 lg:grid-cols-2 lg:px-10 lg:py-20">

                <!-- Left Content -->
                <div class="max-w-xl animate-fade-up">

                    <!-- Eyebrow -->
                    <div class="mb-8 inline-flex items-center gap-3">

                        <span class="h-px w-10 bg-blue-500"></span>

                        <span class="text-xs font-bold uppercase tracking-[.25em] text-blue-400">
                            We'll be back shortly
                        </span>

                    </div>


                    <!-- Heading -->
                    <h1 class="text-4xl font-extrabold leading-[1.2] tracking-tight sm:text-5xl lg:text-6xl">

                        We're Making

                        <span class="mt-2 block bg-gradient-to-r from-blue-400 via-cyan-300 to-blue-500 bg-clip-text text-transparent">
                            Things Better.
                        </span>

                    </h1>


                    <!-- Description -->
                    <p class="mt-7 max-w-lg text-sm leading-8 text-slate-400 sm:text-base">

                        Saat ini kami sedang melakukan pemeliharaan sistem. Mohon maaf atas ketidaknyamanan ini. Silakan coba lagi nanti.

                    </p>


                    <!-- Status Panel -->
                    <div class="glass glow mt-10 rounded-2xl p-6">

                        <div class="flex items-center justify-between gap-4">

                            <div class="flex items-center gap-3">

                                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-500/15 text-blue-400">

                                    <i data-lucide="settings" class="h-5 w-5 animate-spin-slow"></i>

                                </div>

                                <div>
                                    <h2 class="text-sm font-bold">
                                        System Maintenance
                                    </h2>

                                    <!-- <p class="mt-1 text-xs text-slate-500">
                                        Infrastructure optimization
                                    </p> -->
                                </div>

                            </div>

                            <span class="shrink-0 rounded-full border border-amber-400/20 bg-amber-400/10 px-3 py-1.5 text-[10px] font-bold uppercase tracking-wider text-amber-300">
                                In Progress
                            </span>

                        </div>


                        <!-- Progress -->
                        <div class="mt-6">

                            <div class="mb-3 flex items-center justify-between">

                                <span class="text-xs font-medium text-slate-400">
                                    Service status
                                </span>

                                <span class="text-xs font-semibold text-blue-400">
                                    Under Maintenance
                                </span>

                            </div>

                            <div class="h-1.5 overflow-hidden rounded-full bg-slate-700/70">

                                <div class="progress-shine h-full w-full rounded-full"></div>

                            </div>

                        </div>

                        <!-- <div class="mt-5 flex items-center gap-2 text-xs text-slate-500">

                            <i data-lucide="shield-check" class="h-4 w-4 text-emerald-400"></i>

                            <span>System maintenance</span>

                        </div> -->

                    </div>


                    <!-- Action -->
                    <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-center">

                        <button
                            id="refreshButton"
                            onclick="reloadPage()"
                            class="group inline-flex items-center justify-center gap-3 rounded-xl bg-blue-600 px-7 py-4 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition-all duration-300 hover:-translate-y-1 hover:bg-blue-500 hover:shadow-blue-500/30 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-2 focus:ring-offset-[#080f20]"
                        >

                            <i data-lucide="refresh-cw" class="h-4 w-4 transition-transform group-hover:rotate-180"></i>

                            <span>Muat Ulang Halaman</span>

                            <i data-lucide="arrow-right" class="h-4 w-4 transition-transform group-hover:translate-x-1"></i>

                        </button>

                        <span class="text-xs leading-6 text-slate-500">
                            Terima kasih atas kesabaran Anda.
                        </span>

                    </div>

                </div>


                <!-- Right Visual -->
                <div class="relative mx-auto flex w-full max-w-lg items-center justify-center lg:max-w-none">

                    <!-- Main visual -->
                    <div class="relative flex aspect-square w-full max-w-[440px] items-center justify-center">

                        <!-- Outer ring -->
                        <div class="absolute inset-[4%] rounded-full border border-blue-400/10"></div>

                        <div class="absolute inset-[12%] rounded-full border border-dashed border-blue-400/20 animate-spin-slow"></div>

                        <div class="absolute inset-[22%] rounded-full border border-blue-400/10"></div>

                        <!-- Glow -->
                        <div class="absolute h-[65%] w-[65%] rounded-full bg-blue-600/20 blur-[70px] animate-pulse-soft"></div>

                        <!-- Core -->
                        <div class="relative flex h-[48%] w-[48%] items-center justify-center rounded-[36px] border border-blue-300/20 bg-gradient-to-br from-blue-500/20 via-blue-900/30 to-indigo-900/50 shadow-[0_0_80px_rgba(37,99,235,.2)] backdrop-blur-xl animate-float">

                            <div class="absolute inset-3 rounded-[28px] border border-white/[0.06]"></div>

                            <div class="relative flex h-24 w-24 items-center justify-center rounded-3xl bg-blue-500/15 text-blue-300">

                                <i data-lucide="server-cog" class="h-16 w-16 stroke-[1.2]"></i>

                            </div>

                        </div>


                        <!-- Floating card 1 -->
                        <!-- <div class="glass absolute left-0 top-[22%] animate-float rounded-xl p-4 shadow-xl">

                            <div class="flex items-center gap-3">

                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-400/10 text-emerald-400">

                                    <i data-lucide="shield-check" class="h-5 w-5"></i>

                                </div>

                                <div>
                                    <p class="text-[10px] text-slate-400">
                                        Security
                                    </p>

                                    <p class="text-xs font-bold">
                                        Optimization
                                    </p>
                                </div>

                            </div>

                        </div> -->


                        <!-- Floating card 2 -->
                        <!-- <div class="glass absolute bottom-[20%] right-0 animate-float rounded-xl p-4 shadow-xl [animation-delay:1.5s]">

                            <div class="flex items-center gap-3">

                                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-400/10 text-blue-400">

                                    <i data-lucide="zap" class="h-5 w-5"></i>

                                </div>

                                <div>
                                    <p class="text-[10px] text-slate-400">
                                        Performance
                                    </p>

                                    <p class="text-xs font-bold">
                                        Improvements
                                    </p>
                                </div>

                            </div>

                        </div> -->


                        <!-- Decorative dots -->
                        <div class="absolute right-[18%] top-[10%] h-2 w-2 rounded-full bg-cyan-400 shadow-[0_0_15px_#22d3ee]"></div>

                        <div class="absolute bottom-[12%] left-[20%] h-2 w-2 rounded-full bg-blue-400 shadow-[0_0_15px_#3b82f6]"></div>

                        <div class="absolute left-[12%] top-[55%] h-1.5 w-1.5 rounded-full bg-indigo-400"></div>

                    </div>

                </div>

            </div>

        </section>


        <!-- Footer -->
        <footer class="relative border-t border-white/[0.06]">

            <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-6 py-6 text-center sm:flex-row sm:px-10 sm:text-left">

                <div class="text-xs text-slate-500">
                    © 2026 <span class="font-bold text-slate-300">Mitranet Software Online.</span> All rights reserved.
                </div>

                <div class="flex items-center gap-5">

                    <div class="flex items-center gap-2 text-[11px] font-medium text-slate-500">

                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>

                        Service Unavailable

                    </div>

                    <span class="hidden h-4 w-px bg-slate-700 sm:block"></span>

                    <span class="text-[11px] text-slate-500">
                        Powered by MSO
                    </span>

                </div>

            </div>

        </footer>

    </main>


    <!-- Scripts -->
    <script>
        lucide.createIcons();

        function reloadPage() {
            const button = document.getElementById('refreshButton');

            button.disabled = true;

            button.classList.add('opacity-70', 'cursor-wait');

            button.querySelector('span').textContent =
                'Memeriksa Koneksi...';

            button.querySelector('[data-lucide="refresh-cw"]')
                ?.classList.add('animate-spin');

            window.location.reload();
        }
    </script>

</body>
</html>