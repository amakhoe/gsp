<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="min-h-screen flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-5xl overflow-hidden rounded-3xl border border-white/10 bg-white/10 shadow-2xl backdrop-blur-xl">
            <div class="grid md:grid-cols-2">
                <div class="bg-gradient-to-br from-cyan-500 via-blue-600 to-indigo-700 p-8 sm:p-10 lg:p-12">
                    <div class="flex h-full flex-col justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-100">Welcome back</p>
                            <h1 class="mt-4 text-3xl font-semibold sm:text-4xl">Sign in to continue your journey.</h1>
                            <p class="mt-4 max-w-md text-sm leading-6 text-cyan-50/90">
                                Access your account, manage your dashboard, and stay connected with your team.
                            </p>
                        </div>
                        <div class="mt-8 rounded-2xl border border-white/20 bg-white/10 p-4 text-sm text-cyan-50">
                            <p class="font-medium">New here?</p>
                            <p class="mt-1">Create an account and get started in just a few clicks.</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 sm:p-10 lg:p-12">
                    <div class="mb-8">
                        <p class="text-sm font-medium text-cyan-400">Account access</p>
                        <h2 class="mt-2 text-2xl font-semibold text-white">Login to your account</h2>
                        <p class="mt-2 text-sm text-slate-400">Enter your email and password to continue.</p>
                    </div>

                    <form class="space-y-5" action="/login" method="POST">
                        @csrf

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email address</label>
                            <input id="email" name="email" type="email" required
                                class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/30"
                                placeholder="you@example.com">
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                            <input id="password" name="password" type="password" required
                                class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/30"
                                placeholder="Enter your password">
                        </div>

                        <div class="flex items-center justify-between text-sm">
                            <label class="flex items-center gap-2 text-slate-400">
                                <input type="checkbox" class="h-4 w-4 rounded border-slate-700 bg-slate-900 text-cyan-500 focus:ring-cyan-500">
                                Remember me
                            </label>
                            <a href="#" class="font-medium text-cyan-400 hover:text-cyan-300">Forgot password?</a>
                        </div>

                        <button type="submit"
                            class="w-full rounded-xl bg-cyan-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-400">
                            Sign in
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-slate-400">
                        Don’t have an account?
                        <a href="/register" class="font-semibold text-cyan-400 hover:text-cyan-300">Create one</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
