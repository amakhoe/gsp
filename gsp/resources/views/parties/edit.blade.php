<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Form</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-slate-100">
    <div class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 lg:px-8">
        <div class="w-full max-w-xl rounded-[2rem] border border-white/10 bg-slate-900/80 p-8 shadow-[0_25px_100px_rgba(0,0,0,0.35)] backdrop-blur-xl">
            <div class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-cyan-400">Dashboard Form</p>
                <h1 class="mt-2 text-2xl font-semibold text-white">Add a party</h1>
                <p class="mt-2 text-sm text-slate-400">A simple form with one field to get started.</p>
            </div>

            <form class="space-y-5" action="{{ route('update_party', $getPartyById->id) }}" method="POST">
                @csrf
                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-200">Party name</label>
                    <input id="name" name="name" type="text" placeholder="Enter party name" value="{{$getPartyById->name}}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                </div>

                  <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-200">Party description</label>
                    <input id="description" name="description" type="text" placeholder="Enter party description"
                     value="{{$getPartyById->description}}"
                        class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-sm text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-500/20">
                </div>

                <button type="submit"
                    class="w-full rounded-2xl bg-cyan-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-cyan-400">
                    Save
                </button>
            </form>
        </div>
    </div>
</body>
</html>
