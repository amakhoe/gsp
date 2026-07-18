<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BillingFlow — Smart Invoicing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="relative isolate overflow-hidden">
        <div class="absolute inset-0 -z-10 bg-[radial-gradient(circle_at_top_left,_rgba(34,211,238,0.18),_transparent_40%),radial-gradient(circle_at_bottom_right,_rgba(16,185,129,0.16),_transparent_35%)]"></div>

        <header class="mx-auto flex max-w-7xl items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
            <a href="/" class="flex items-center gap-3 text-lg font-semibold text-white">
                <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-emerald-400 text-sm font-bold text-slate-950">BF</span>
                BillingFlow
            </a>
            <nav class="hidden items-center gap-6 text-sm text-slate-300 md:flex">
                <a href="#features" class="transition hover:text-cyan-300">Features</a>
                <a href="#pricing" class="transition hover:text-cyan-300">Pricing</a>
                <a href="#about" class="transition hover:text-cyan-300">About</a>
            </nav>
            <div class="flex items-center gap-3">
                <a href="/login" class="rounded-full border border-white/15 px-4 py-2 text-sm font-medium text-slate-200 transition hover:border-cyan-400/40 hover:text-cyan-300">Login</a>
                <a href="/register" class="rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-cyan-400">Get started</a>
            </div>
        </header>

        <main>
            <section class="mx-auto grid max-w-7xl gap-10 px-4 py-12 sm:px-6 lg:grid-cols-[1.05fr_0.95fr] lg:px-8 lg:py-20">
                <div class="space-y-8">
                    <div class="inline-flex items-center gap-2 rounded-full border border-cyan-400/20 bg-cyan-400/10 px-3 py-1 text-sm font-medium text-cyan-300">
                        <span class="h-2.5 w-2.5 rounded-full bg-cyan-400"></span>
                        Smarter billing for modern teams
                    </div>

                    <div class="space-y-4">
                        <h1 class="max-w-2xl text-4xl font-semibold tracking-tight text-white sm:text-5xl lg:text-6xl">
                            Invoice faster and collect payments with confidence.
                        </h1>
                        <p class="max-w-2xl text-lg leading-8 text-slate-300">
                            BillingFlow helps startups and growing businesses automate invoicing, track revenue, and simplify customer payments from one elegant dashboard.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="/register" class="rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-400">Start free</a>
                        <a href="#features" class="rounded-full border border-white/15 px-5 py-3 text-sm font-semibold text-slate-200 transition hover:border-cyan-400/40 hover:text-cyan-300">Explore features</a>
                    </div>

                    <div class="grid gap-3 sm:grid-cols-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-2xl font-semibold text-white">24/7</p>
                            <p class="mt-1 text-sm text-slate-400">Revenue monitoring</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-2xl font-semibold text-white">98.7%</p>
                            <p class="mt-1 text-sm text-slate-400">On-time payments</p>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <p class="text-2xl font-semibold text-white">3x</p>
                            <p class="mt-1 text-sm text-slate-400">Faster invoicing</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[1.75rem] border border-white/10 bg-slate-900/70 p-6 shadow-[0_30px_120px_rgba(0,0,0,0.45)] backdrop-blur-xl">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-cyan-400">Live overview</p>
                            <h2 class="mt-1 text-xl font-semibold text-white">Payment pipeline</h2>
                        </div>
                        <div class="rounded-full bg-emerald-500/15 px-3 py-1 text-sm font-medium text-emerald-300">Synced</div>
                    </div>

                    <div class="mt-6 space-y-4">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-white">Invoice #4821</p>
                                    <p class="text-sm text-slate-400">Northstar Labs</p>
                                </div>
                                <span class="rounded-full bg-emerald-500/15 px-3 py-1 text-sm font-medium text-emerald-300">Paid</span>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-white">Invoice #4822</p>
                                    <p class="text-sm text-slate-400">BluePeak Studio</p>
                                </div>
                                <span class="rounded-full bg-amber-500/15 px-3 py-1 text-sm font-medium text-amber-300">Pending</span>
                            </div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="font-medium text-white">Invoice #4823</p>
                                    <p class="text-sm text-slate-400">Orbit Finance</p>
                                </div>
                                <span class="rounded-full bg-cyan-500/15 px-3 py-1 text-sm font-medium text-cyan-300">Processing</span>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 rounded-2xl border border-cyan-400/20 bg-cyan-400/10 p-4">
                        <div class="flex items-center justify-between text-sm text-slate-300">
                            <span>Loading latest billing insights</span>
                            <span class="font-medium text-cyan-300">92%</span>
                        </div>
                        <div class="mt-3 h-2 rounded-full bg-slate-800">
                            <div class="h-2 w-[92%] rounded-full bg-gradient-to-r from-cyan-400 to-emerald-400"></div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="features" class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
                <div class="max-w-2xl">
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-400">Features</p>
                    <h2 class="mt-3 text-3xl font-semibold text-white sm:text-4xl">Everything you need to run billing without friction.</h2>
                </div>
                <div class="mt-8 grid gap-6 md:grid-cols-3">
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-500/15 text-cyan-300">⚡</div>
                        <h3 class="text-lg font-semibold text-white">Instant invoicing</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Create polished invoices in seconds with reusable templates and smart automation.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-300">✓</div>
                        <h3 class="text-lg font-semibold text-white">Secure payments</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Accept online payments with built-in tracking, reminders, and transparent status updates.</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-6">
                        <div class="mb-4 flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-500/15 text-violet-300">◔</div>
                        <h3 class="text-lg font-semibold text-white">Real-time insights</h3>
                        <p class="mt-2 text-sm leading-6 text-slate-400">Monitor revenue health and cash flow with live analytics that keep your team aligned.</p>
                    </div>
                </div>
            </section>

            <section id="pricing" class="mx-auto max-w-7xl px-4 py-4 sm:px-6 lg:px-8">
                <div class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-8 shadow-[0_20px_80px_rgba(0,0,0,0.35)] lg:p-10">
                    <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                        <div class="max-w-2xl">
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-400">Pricing</p>
                            <h2 class="mt-3 text-3xl font-semibold text-white sm:text-4xl">Simple pricing that scales with your business.</h2>
                        </div>
                        <a href="/register" class="rounded-full bg-cyan-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-cyan-400">Try it free</a>
                    </div>
                </div>
            </section>
        </main>

        <footer id="about" class="mx-auto mt-14 flex max-w-7xl flex-col gap-4 border-t border-white/10 px-4 py-8 text-sm text-slate-400 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <p>© 2026 BillingFlow. All rights reserved.</p>
            <div class="flex gap-5">
                <a href="#features" class="transition hover:text-cyan-300">Features</a>
                <a href="#pricing" class="transition hover:text-cyan-300">Pricing</a>
                <a href="/login" class="transition hover:text-cyan-300">Login</a>
            </div>
        </footer>
    </div>
</body>
</html>
