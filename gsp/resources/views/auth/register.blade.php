<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="min-h-screen flex items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-5xl overflow-hidden rounded-3xl border border-white/10 bg-white/10 shadow-2xl backdrop-blur-xl">
            <div class="grid md:grid-cols-2">
                <div class="bg-gradient-to-br from-emerald-500 via-teal-600 to-cyan-700 p-8 sm:p-10 lg:p-12">
                    <div class="flex h-full flex-col justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-emerald-100">Create account</p>
                            <h1 class="mt-4 text-3xl font-semibold sm:text-4xl">Start your free account today.</h1>
                            <p class="mt-4 max-w-md text-sm leading-6 text-emerald-50/90">
                                Join thousands of users and unlock a secure, modern experience from day one.
                            </p>
                        </div>
                        <div class="mt-8 rounded-2xl border border-white/20 bg-white/10 p-4 text-sm text-emerald-50">
                            <p class="font-medium">Already registered?</p>
                            <p class="mt-1">Sign in to access your account and continue where you left off.</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 sm:p-10 lg:p-12">
                    <div class="mb-8">
                        <p class="text-sm font-medium text-emerald-400">Registration</p>
                        <h2 class="mt-2 text-2xl font-semibold text-white">Create an account</h2>
                        <p class="mt-2 text-sm text-slate-400">Fill in your details to get started.</p>
                    </div>

                    <form class="space-y-5" action="{{ route('register') }}" method="POST">
                        @csrf

                        <div>
                            <label for="name" class="mb-2 block text-sm font-medium text-slate-200">Full name</label>
                            <input id="name" name="name" type="text" required
                                class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-4 py-3 text-sm text-white outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/30"
                                placeholder="John Doe">
                                <span class="text-xs text-slate-400">{{$errors->first('name')}}</span>
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-medium text-slate-200">Email address</label>
                            <input id="email" name="email" type="email" required
                                class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-4 py-3 text-sm text-white outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/30"
                                placeholder="you@example.com">
                                <span class="text-xs text-slate-400">{{$errors->first('email')}}</span>
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-medium text-slate-200">Password</label>
                            <input id="password" name="password" type="password" required
                                class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-4 py-3 text-sm text-white outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/30"
                                placeholder="Create a password">
                                <span class="text-xs text-slate-400">{{$errors->first('password')}}</span>
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-medium text-slate-200">Confirm password</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" required
                                class="w-full rounded-xl border border-slate-700 bg-slate-900/70 px-4 py-3 text-sm text-white outline-none transition focus:border-emerald-400 focus:ring-2 focus:ring-emerald-500/30"
                                placeholder="Re-enter your password">
                                <span class="text-xs text-slate-400">{{$errors->first('password_confirmation')}}</span>
                        </div>

                        <button type="submit"
                            class="w-full rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-400">
                            Create account
                        </button>
                    </form>

                    <p class="mt-6 text-center text-sm text-slate-400">
                        Already have an account?
                        <a href="/login" class="font-semibold text-emerald-400 hover:text-emerald-300">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
