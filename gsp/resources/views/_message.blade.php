@if(!empty(session('success')))
    <div class="mb-4 rounded-lg bg-emerald-500/20 p-4 text-sm text-emerald-800" role="alert">
        {{ session('success') }}
    </div>
@endif

@if(!empty(session('error')))
    <div class="mb-4 rounded-lg bg-rose-500/20 p-4 text-sm text-rose-800" role="alert">
        {{ session('error') }}
    </div>
@endif
