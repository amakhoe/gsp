<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | BillingFlow</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="flex min-h-screen">
        <aside class="hidden w-72 flex-col border-r border-white/10 bg-slate-900/80 px-6 py-8 lg:flex">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-400 to-emerald-400 text-sm font-bold text-slate-950">BF</div>
                <div>
                    <p class="text-lg font-semibold text-white">BillingFlow</p>
                    <p class="text-sm text-slate-400">Admin Dashboard</p>
                </div>
            </div>

            <nav class="mt-10 space-y-2">
                <a href="#" class="flex items-center gap-3 rounded-2xl bg-cyan-500/15 px-4 py-3 text-sm font-medium text-cyan-300">📊 Overview</a>
                <a href="#" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">🧾 Invoices</a>
                <a href="#" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">💳 Payments</a>
                <a href="#" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">👥 Clients</a>
                <a href="#" class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm text-slate-300 transition hover:bg-white/5 hover:text-white">⚙️ Settings</a>
            </nav>

            <div class="mt-auto rounded-3xl border border-cyan-400/20 bg-cyan-400/10 p-4">
                <p class="text-sm font-semibold text-cyan-300">Need a quick boost?</p>
                <p class="mt-1 text-sm text-slate-300">Upgrade your billing plan and unlock advanced automation.</p>
            </div>
        </aside>

        <div class="flex-1">
            <header class="border-b border-white/10 bg-slate-900/70 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div>
                        <p class="text-sm text-cyan-400">Monday, July 18</p>
                        <h1 class="text-2xl font-semibold text-white">Good morning, Alex</h1>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm text-slate-300">Search invoices</div>
                        <button class="rounded-full bg-cyan-500 px-4 py-2 text-sm font-semibold text-white">+ New invoice</button>
                    </div>
                </div>
            </header>

            <main class="space-y-6 px-4 py-6 sm:px-6 lg:px-8">
                <section class="grid gap-4 md:grid-cols-3">
                    <div class="rounded-3xl border border-white/10 bg-gradient-to-br from-cyan-500/20 to-slate-900 p-5">
                        <p class="text-sm text-cyan-300">Total revenue</p>
                        <p class="mt-3 text-3xl font-semibold text-white">$48.2k</p>
                        <p class="mt-2 text-sm text-slate-400">+12.4% from last month</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-sm text-slate-400">Outstanding invoices</p>
                        <p class="mt-3 text-3xl font-semibold text-white">24</p>
                        <p class="mt-2 text-sm text-slate-400">6 due this week</p>
                    </div>
                    <div class="rounded-3xl border border-white/10 bg-white/5 p-5">
                        <p class="text-sm text-slate-400">Paid this month</p>
                        <p class="mt-3 text-3xl font-semibold text-white">86%</p>
                        <p class="mt-2 text-sm text-slate-400">Steady growth trend</p>
                    </div>
                </section>

                <section class="grid gap-6 xl:grid-cols-[1.2fr_0.8fr]">
                    <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-cyan-400">Performance</p>
                                <h2 class="text-xl font-semibold text-white">Revenue overview</h2>
                            </div>
                            <div class="rounded-full bg-emerald-500/15 px-3 py-1 text-sm font-medium text-emerald-300">+8.2%</div>
                        </div>
                        <div class="mt-6 flex h-56 items-end gap-3 rounded-2xl bg-slate-950/70 p-4">
                            <div class="h-1/3 w-full rounded-t-2xl bg-cyan-500"></div>
                            <div class="h-2/3 w-full rounded-t-2xl bg-cyan-400"></div>
                            <div class="h-3/4 w-full rounded-t-2xl bg-emerald-400"></div>
                            <div class="h-1/2 w-full rounded-t-2xl bg-cyan-500"></div>
                            <div class="h-full w-full rounded-t-2xl bg-emerald-500"></div>
                        </div>
                    </div>

                    <div class="rounded-3xl border border-white/10 bg-slate-900/70 p-6">
                        <p class="text-sm text-cyan-400">Recent activity</p>
                        <div class="mt-4 space-y-4">
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="font-medium text-white">Invoice #4821 paid</p>
                                <p class="mt-1 text-sm text-slate-400">Northstar Labs • 2 mins ago</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="font-medium text-white">Subscription renewed</p>
                                <p class="mt-1 text-sm text-slate-400">BluePeak Studio • 15 mins ago</p>
                            </div>
                            <div class="rounded-2xl border border-white/10 bg-white/5 p-4">
                                <p class="font-medium text-white">Reminder sent</p>
                                <p class="mt-1 text-sm text-slate-400">Orbit Finance • 1 hour ago</p>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
