<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>My Absence — HR Management</title>
 @vite(['resources/css/app.css', 'resources/js/app.js'])
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
<style>
  body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
  .no-scrollbar::-webkit-scrollbar { display: none; }
  .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</head>
<body class="bg-[#F4F5F7] text-slate-800">

  <div class="flex h-screen w-full overflow-hidden">

    <!-- ============ SIDEBAR ============ -->
    <aside class="w-16 shrink-0 bg-white border-r border-slate-100 flex flex-col items-center py-5">
      <!-- logo -->
      <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shrink-0">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4 15c3-6 6-9 8-9s5 3 8 9" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          <circle cx="12" cy="9" r="1.6" fill="white"/>
        </svg>
      </div>

      <!-- nav icons -->
      <nav class="relative mt-8 flex flex-col items-center gap-2">
        <!-- sliding active indicator -->
        <div id="navIndicator" class="absolute left-0 top-0 w-10 h-10 rounded-xl bg-blue-50 transition-transform duration-300 ease-[cubic-bezier(0.65,0,0.35,1)]" style="transform: translateY(48px)">
          <span class="absolute -right-[1px] top-1/2 -translate-y-1/2 w-1 h-4 rounded-l-full bg-blue-600"></span>
        </div>

        <div class="group relative">
          <button data-view="orgchart" data-index="0" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 transition-all duration-200 hover:scale-105 active:scale-90">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5 15.4 17.5"/><path d="M15.4 6.5 8.6 10.5"/></svg>
          </button>
          <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Organization chart</span>
        </div>

        <div class="group relative">
          <button data-view="absence" data-index="1" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-blue-600 transition-all duration-200 hover:scale-105 active:scale-90">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
          </button>
          <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Absence &amp; Leave</span>
        </div>

        <div class="group relative">
          <button data-view="documents" data-index="2" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 transition-all duration-200 hover:scale-105 active:scale-90">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
          </button>
          <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Documents</span>
        </div>

        <div class="group relative">
          <button data-view="reports" data-index="3" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 transition-all duration-200 hover:scale-105 active:scale-90">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
          </button>
          <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Reports</span>
        </div>

        <div class="group relative">
          <button data-view="people" data-index="4" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 transition-all duration-200 hover:scale-105 active:scale-90">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </button>
          <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Employees</span>
        </div>

        <div class="group relative">
          <button data-view="learning" data-index="5" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:text-slate-600 transition-all duration-200 hover:scale-105 active:scale-90">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1 3 2 6 2s6-1 6-2v-5"/></svg>
          </button>
          <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Learning</span>
        </div>
      </nav>

      <div class="group relative mt-auto">
        <button data-view="settings" class="nav-icon-btn relative z-10 w-10 h-10 rounded-xl flex items-center justify-center text-slate-400 hover:bg-slate-50 hover:text-slate-600 transition-all duration-200 hover:scale-105 active:scale-90">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        </button>
        <span class="nav-tooltip pointer-events-none absolute left-full top-1/2 ml-3 -translate-y-1/2 -translate-x-1 whitespace-nowrap rounded-md bg-slate-900 px-2.5 py-1.5 text-xs font-medium text-white opacity-0 shadow-lg transition-all duration-200 group-hover:translate-x-0 group-hover:opacity-100 z-30">Settings</span>
      </div>
    </aside>

    <!-- ============ MAIN COLUMN ============ -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- top bar -->
      <header class="bg-white border-b border-slate-100 px-6 py-3 flex items-center justify-between gap-4 shrink-0">
        <nav class="flex items-center gap-1 text-sm">
          <button data-view="orgchart" class="top-nav-btn flex items-center gap-2 px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-50 transition-colors duration-200">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5 15.4 17.5"/><path d="M15.4 6.5 8.6 10.5"/></svg>
            Organization chart
          </button>
          <button data-view="calendar" class="top-nav-btn flex items-center gap-2 px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-50 transition-colors duration-200">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
            Calendar
          </button>
          <button data-view="people" class="top-nav-btn flex items-center gap-2 px-3 py-2 rounded-lg text-slate-500 hover:bg-slate-50 transition-colors duration-200">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            Employees
          </button>
          <button data-view="absence" class="top-nav-btn flex items-center gap-2 px-3 py-2 rounded-lg bg-blue-600 text-white font-medium hover:bg-blue-700 transition-colors duration-200">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 2v4"/><path d="M16 2v4"/><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/></svg>
            Absence &amp; Leave
          </button>
        </nav>

        <div class="flex items-center gap-3 shrink-0">
          <div class="hidden sm:flex items-center gap-2 bg-slate-100 rounded-lg px-3 py-2 w-56">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="text-slate-400"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            <input type="text" placeholder="Search" class="bg-transparent text-sm outline-none placeholder:text-slate-400 flex-1 min-w-0" />
            <kbd class="text-[10px] text-slate-400 border border-slate-200 rounded px-1.5 py-0.5 bg-white">⌘ /</kbd>
          </div>
          <button class="relative w-9 h-9 rounded-lg flex items-center justify-center text-slate-500 hover:bg-slate-50">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full ring-2 ring-white"></span>
          </button>
          <img src="https://i.pravatar.cc/64?img=32" alt="User avatar" class="w-9 h-9 rounded-full object-cover" />
        </div>
      </header>

      <!-- sub tabs -->
      <div class="bg-white border-b border-slate-100 px-6 flex items-center gap-6 shrink-0">
        <button class="py-3 text-sm font-medium text-blue-600 border-b-2 border-blue-600">My Absence</button>
        <button class="py-3 text-sm font-medium text-slate-400 hover:text-slate-600">Absences Calendar</button>
      </div>

      <!-- scrollable content -->
      <main id="mainContent" class="flex-1 overflow-y-auto px-6 py-6 pb-20 transition-all duration-300 ease-out">

      <div id="view-absence" class="view-panel">
        <!-- page header -->
        <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
          <div>
            <h1 class="text-2xl font-semibold text-slate-900">My Absence</h1>
            <div class="flex items-center gap-1.5 text-xs text-slate-400 mt-1.5">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
              <span>Manage</span><span>/</span><span>Absence &amp; Leave</span><span>/</span><span class="text-slate-500 font-medium">My Absence</span>
            </div>
          </div>
          <button class="flex items-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2.5 rounded-lg shadow-sm shadow-blue-200 transition-colors">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
            Request Absence
          </button>
        </div>

        <!-- leave type cards -->
        <div class="relative mb-6">
          <div class="flex gap-4 overflow-x-auto no-scrollbar pr-14">

            <div class="min-w-[190px] rounded-2xl border border-amber-100 bg-amber-50/70 p-4 flex flex-col justify-between shrink-0">
              <div class="flex items-start justify-between mb-6">
                <span class="text-sm font-semibold text-amber-900">Sick Leave</span>
                <span class="w-8 h-8 rounded-full bg-white/70 flex items-center justify-center text-amber-500 shrink-0">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-2.5a2 2 0 0 0-2 1.5l-2 7a.5.5 0 0 1-1 0L10 4a.5.5 0 0 0-1 0l-2 7a2 2 0 0 1-2 1.5H2"/></svg>
                </span>
              </div>
              <p class="text-xs font-medium text-amber-700">1 / 10 Days Used</p>
            </div>

            <div class="min-w-[190px] rounded-2xl border border-blue-100 bg-blue-50/70 p-4 flex flex-col justify-between shrink-0">
              <div class="flex items-start justify-between mb-6">
                <span class="text-sm font-semibold text-blue-900">Vacation</span>
                <span class="w-8 h-8 rounded-full bg-white/70 flex items-center justify-center text-blue-500 shrink-0">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.9 4.9 1.4 1.4"/><path d="m17.7 17.7 1.4 1.4"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.3 17.7-1.4 1.4"/><path d="m19.1 4.9-1.4 1.4"/></svg>
                </span>
              </div>
              <p class="text-xs font-medium text-blue-700">19 / 25 Days Used</p>
            </div>

            <div class="min-w-[190px] rounded-2xl border border-orange-100 bg-orange-50/70 p-4 flex flex-col justify-between shrink-0">
              <div class="flex items-start justify-between mb-6">
                <span class="text-sm font-semibold text-orange-900">Education</span>
                <span class="w-8 h-8 rounded-full bg-white/70 flex items-center justify-center text-orange-500 shrink-0">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1 3 2 6 2s6-1 6-2v-5"/></svg>
                </span>
              </div>
              <p class="text-xs font-medium text-orange-700">0 / 2 Days Used</p>
            </div>

            <div class="min-w-[190px] rounded-2xl border border-slate-200 bg-slate-100/70 p-4 flex flex-col justify-between shrink-0">
              <div class="flex items-start justify-between mb-6">
                <span class="text-sm font-semibold text-slate-800">Relocation</span>
                <span class="w-8 h-8 rounded-full bg-white/70 flex items-center justify-center text-slate-500 shrink-0">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/></svg>
                </span>
              </div>
              <p class="text-xs font-medium text-slate-600">0 / 2 Days Used</p>
            </div>

            <div class="min-w-[190px] rounded-2xl border border-purple-100 bg-purple-50/70 p-4 flex flex-col justify-between shrink-0">
              <div class="flex items-start justify-between mb-6">
                <span class="text-sm font-semibold text-purple-900">Sabbatical</span>
                <span class="w-8 h-8 rounded-full bg-white/70 flex items-center justify-center text-purple-500 shrink-0">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.3c.4-.2.6-.6.5-1.1z"/></svg>
                </span>
              </div>
              <p class="text-xs font-medium text-purple-700">5 / 5 Days Used</p>
            </div>

            <div class="min-w-[190px] rounded-2xl border border-emerald-100 bg-emerald-50/70 p-4 flex flex-col justify-between shrink-0">
              <div class="flex items-start justify-between mb-6">
                <span class="text-sm font-semibold text-emerald-900">Bereavement</span>
                <span class="w-8 h-8 rounded-full bg-white/70 flex items-center justify-center text-emerald-500 shrink-0">
                  <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 14c1.5-1.5 3-3.2 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.8 0-3 .5-4.5 2-1.5-1.5-2.7-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4 3 5.5l7 7Z"/></svg>
                </span>
              </div>
              <p class="text-xs font-medium text-emerald-700">0 / 2 Days Used</p>
            </div>

          </div>

          <!-- scroll arrows -->
          <div class="hidden sm:flex items-center gap-2 absolute right-0 top-0">
            <button class="w-8 h-8 rounded-full border border-slate-200 bg-white flex items-center justify-center text-slate-400 hover:bg-slate-50">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15 18-6-6 6-6"/></svg>
            </button>
            <button class="w-8 h-8 rounded-full border border-slate-200 bg-white flex items-center justify-center text-slate-500 hover:bg-slate-50">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
            </button>
          </div>
        </div>

        <!-- table card -->
        <div class="bg-white rounded-2xl border border-slate-100 overflow-visible">
          <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-800">Upcoming Absence <span class="text-slate-400 font-normal">(8)</span></h2>
            <div class="flex items-center gap-2">
              <button class="flex items-center gap-1.5 text-sm text-slate-500 px-3 py-1.5 rounded-lg hover:bg-slate-50">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 3H2l8 9.46V19l4 2v-8.54L22 3z"/></svg>
                Add filter
              </button>
              <button class="flex items-center gap-1.5 text-sm text-slate-600 border border-slate-200 px-3 py-1.5 rounded-lg hover:bg-slate-50">
                Bulk Actions
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>
              </button>
            </div>
          </div>

          <div class="overflow-x-auto">
          <table class="w-full text-sm min-w-[720px]">
            <thead>
              <tr class="text-left text-xs text-slate-400 border-b border-slate-100">
                <th class="w-10 pl-5 py-3"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></th>
                <th class="py-3 font-medium">DURATION</th>
                <th class="py-3 font-medium">&#35; OF DAYS</th>
                <th class="py-3 font-medium">TYPE</th>
                <th class="py-3 font-medium">STATUS</th>
                <th class="py-3 font-medium">PAID</th>
                <th class="w-10 py-3"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Jun 8 — Jun 11, 2023</td>
                <td class="py-3.5 text-slate-500">4 Days</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-amber-50 text-amber-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-amber-400"></span>Sick Leave</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Pending</span></td>
                <td class="py-3.5 text-slate-500">60%</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Sep 12 — Jun 16, 2023</td>
                <td class="py-3.5 text-slate-500">5 Days</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>Vacation</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Approved</span></td>
                <td class="py-3.5 text-slate-500">Yes</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Oct 2 — Oct 3, 2023</td>
                <td class="py-3.5 text-slate-500">2 Days</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>Vacation</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-blue-400"></span>Requested</span></td>
                <td class="py-3.5 text-slate-500">Yes</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Nov 27, 2023</td>
                <td class="py-3.5 text-slate-500">1 Day</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>Education</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-amber-400"></span>Pending</span></td>
                <td class="py-3.5 text-slate-500">Yes</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

              <tr class="hover:bg-slate-50/60 relative">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Nov 28, 2023</td>
                <td class="py-3.5 text-slate-500">1 Day</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-orange-50 text-orange-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-orange-400"></span>Education</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-blue-400"></span>Requested</span></td>
                <td class="py-3.5 text-slate-500">
                  <button class="text-blue-600 font-medium hover:underline inline-flex items-center gap-1">See note
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m9 18 6-6-6-6"/></svg>
                  </button>
                </td>
                <td class="py-3.5 pr-4 relative">
                  <button class="w-7 h-7 rounded-md flex items-center justify-center text-slate-400 hover:bg-slate-100">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="12" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/></svg>
                  </button>

                  <!-- dropdown menu -->
                  <div class="absolute right-4 top-9 w-32 bg-white rounded-xl border border-slate-100 shadow-lg shadow-slate-200/60 py-1.5 z-20 text-left">
                    <button class="w-full flex items-center gap-2 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                      View
                    </button>
                    <button class="w-full flex items-center gap-2 px-3 py-2 text-sm text-slate-600 hover:bg-slate-50">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/></svg>
                      Edit
                    </button>
                    <button class="w-full flex items-center gap-2 px-3 py-2 text-sm text-rose-500 hover:bg-rose-50">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
                      Delete
                    </button>
                  </div>
                </td>
              </tr>

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Dec 21 — Dec 22, 2023</td>
                <td class="py-3.5 text-slate-500">2 Days</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>Vacation</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Approved</span></td>
                <td class="py-3.5 text-slate-500">Yes</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Dec 27 — Dec 30, 2023</td>
                <td class="py-3.5 text-slate-500">4 Days</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>Vacation</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-emerald-500"></span>Approved</span></td>
                <td class="py-3.5 text-slate-500">Yes</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

              <tr class="hover:bg-slate-50/60">
                <td class="pl-5 py-3.5"><input type="checkbox" class="rounded border-slate-300 text-blue-600" /></td>
                <td class="py-3.5 text-slate-700">Jan 2, 2024</td>
                <td class="py-3.5 text-slate-500">1 Day</td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 bg-blue-50 text-blue-700 text-xs font-medium px-2.5 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>Vacation</span></td>
                <td class="py-3.5"><span class="inline-flex items-center gap-1.5 text-slate-600"><span class="w-2 h-2 rounded-full bg-blue-400"></span>Requested</span></td>
                <td class="py-3.5 text-slate-500">Yes</td>
                <td class="py-3.5 pr-4"></td>
              </tr>

            </tbody>
          </table>
          </div>
        </div>
      </div>
      <!-- /view-absence -->

      <div id="view-orgchart" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5 15.4 17.5"/><path d="M15.4 6.5 8.6 10.5"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Organization Chart</h2>
          <p class="text-sm text-slate-400 max-w-xs">See how your teams connect, from leadership down to every department.</p>
        </div>
      </div>

      <div id="view-calendar" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Calendar</h2>
          <p class="text-sm text-slate-400 max-w-xs">Company events, holidays, and shared schedules in one place.</p>
        </div>
      </div>

      <div id="view-documents" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Documents</h2>
          <p class="text-sm text-slate-400 max-w-xs">Store, share, and sign HR documents in one place.</p>
        </div>
      </div>

      <div id="view-reports" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Reports</h2>
          <p class="text-sm text-slate-400 max-w-xs">Track headcount, attendance, and leave trends over time.</p>
        </div>
      </div>

      <div id="view-people" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Employees</h2>
          <p class="text-sm text-slate-400 max-w-xs">Browse the team directory and manage employee records.</p>
        </div>
      </div>

      <div id="view-learning" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10 12 5 2 10l10 5 10-5Z"/><path d="M6 12v5c0 1 3 2 6 2s6-1 6-2v-5"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Learning</h2>
          <p class="text-sm text-slate-400 max-w-xs">Assign courses and track your team's progress.</p>
        </div>
      </div>

      <div id="view-settings" class="view-panel hidden">
        <div class="flex flex-col items-center justify-center text-center py-24">
          <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-500 flex items-center justify-center mb-4">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          </div>
          <h2 class="text-lg font-semibold text-slate-800 mb-1">Settings</h2>
          <p class="text-sm text-slate-400 max-w-xs">Manage your workspace preferences and permissions.</p>
        </div>
      </div>

      </main>
    </div>
  </div>

  <!-- success toast -->
  <div class="fixed bottom-0 left-16 right-0 bg-white border-t border-slate-100 shadow-[0_-4px_16px_rgba(0,0,0,0.04)]">
    <div class="flex items-center justify-between px-6 py-3.5">
      <div class="flex items-center gap-2 text-sm text-slate-700">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-emerald-500"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
        <span class="font-medium">Success</span>
        <span class="text-slate-400">—</span>
        <span class="text-slate-500">Your absence has been requested.</span>
      </div>
      <div class="flex items-center gap-4 text-sm">
        <button class="text-blue-600 font-medium hover:underline flex items-center gap-1">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7v6h6"/><path d="M3 13a9 9 0 1 0 3-7.7L3 7"/></svg>
          Undo action
        </button>
        <button class="text-slate-400 hover:text-slate-600 flex items-center gap-1">
          Close
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>
      </div>
    </div>
    <div class="h-[3px] bg-emerald-500 w-1/3"></div>
  </div>

  <script>
  (function () {
    var ROW_HEIGHT = 48; // 40px icon + 8px gap
    var indicator = document.getElementById('navIndicator');
    var sidebarBtns = Array.prototype.slice.call(document.querySelectorAll('.nav-icon-btn'));
    var topBtns = Array.prototype.slice.call(document.querySelectorAll('.top-nav-btn'));
    var mainEl = document.getElementById('mainContent');
    var panels = Array.prototype.slice.call(document.querySelectorAll('.view-panel'));
    var current = 'absence';
    var switching = false;

    function highlightSidebar(view) {
      sidebarBtns.forEach(function (b) {
        var active = b.dataset.view === view;
        b.classList.toggle('text-blue-600', active);
        b.classList.toggle('text-slate-400', !active);
        if (active && b.dataset.index !== undefined) {
          indicator.style.transform = 'translateY(' + (Number(b.dataset.index) * ROW_HEIGHT) + 'px)';
          indicator.style.opacity = '1';
        }
      });
      // Settings sits outside the sliding group — hide the indicator when it's active
      var isKnownRow = sidebarBtns.some(function (b) { return b.dataset.view === view && b.dataset.index !== undefined; });
      indicator.style.opacity = isKnownRow ? '1' : '0';
    }

    function highlightTop(view) {
      topBtns.forEach(function (b) {
        var active = b.dataset.view === view;
        b.classList.toggle('bg-blue-600', active);
        b.classList.toggle('text-white', active);
        b.classList.toggle('font-medium', active);
        b.classList.toggle('hover:bg-blue-700', active);
        b.classList.toggle('text-slate-500', !active);
        b.classList.toggle('hover:bg-slate-50', !active);
      });
    }

    function switchView(view) {
      if (switching || view === current || !document.getElementById('view-' + view)) return;
      switching = true;
      highlightSidebar(view);
      highlightTop(view);
      mainEl.classList.add('opacity-0');
      mainEl.style.transform = 'translateY(6px)';
      window.setTimeout(function () {
        panels.forEach(function (p) { p.classList.toggle('hidden', p.id !== 'view-' + view); });
        mainEl.scrollTop = 0;
        requestAnimationFrame(function () {
          mainEl.classList.remove('opacity-0');
          mainEl.style.transform = 'translateY(0)';
        });
        current = view;
        switching = false;
      }, 200);
    }

    sidebarBtns.forEach(function (b) {
      b.addEventListener('click', function () { switchView(b.dataset.view); });
    });
    topBtns.forEach(function (b) {
      b.addEventListener('click', function () { switchView(b.dataset.view); });
    });
  })();
  </script>

</body>
</html>
