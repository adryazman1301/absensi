<aside class="fixed top-0 left-0 z-40 h-screen w-72 bg-[#0f172a] border-r border-white/5 flex flex-col">

    <!-- Logo -->
    <div class="px-7 py-6 border-b border-white/5">
        <h1 class="text-[22px] font-semibold tracking-tight text-white">
            MyApp
        </h1>

        <p class="mt-1 text-sm text-slate-400">
            Dashboard Panel
        </p>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto px-4 py-6">

        <p class="px-3 mb-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-slate-500">
            Menu
        </p>

        <ul class="space-y-2">

            <!-- Dashboard -->
            <li>
                <a href="{{ route('dashboard') }}"
                    class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.7"
                        stroke="currentColor"
                        class="h-5 w-5 text-slate-500 transition group-hover:text-white">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="m2.25 12 8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" />
                    </svg>

                    Dashboard
                </a>
            </li>

            <!-- Data Siswa -->
            <li>
                <a href="{{ route('siswa.index') }}"
                    class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.7"
                        stroke="currentColor"
                        class="h-5 w-5 text-slate-500 transition group-hover:text-white">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M15 19.128a9.38 9.38 0 002.625.372A9.337 9.337 0 0021 18.872M15 19.128v-3.987m0 3.987A9.37 9.37 0 0112 19.5a9.37 9.37 0 01-3-.372m6 0a9.37 9.37 0 003-.372m-6 0v-3.987m0 3.987A9.37 9.37 0 019 18.756m3-13.506a9 9 0 110 18 9 9 0 010-18Z" />
                    </svg>

                    Data Siswa
                </a>
            </li>

            <!-- Absensi -->
            <li>
                <a href="{{ route('admin.absensi') }}"
                    class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.7"
                        stroke="currentColor"
                        class="h-5 w-5 text-slate-500 transition group-hover:text-white">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M8.25 6.75V4.5m7.5 2.25V4.5m-9 6.75h10.5M5.25 19.5h13.5A2.25 2.25 0 0021 17.25V6.75A2.25 2.25 0 0018.75 4.5H5.25A2.25 2.25 0 003 6.75v10.5A2.25 2.25 0 005.25 19.5Z" />
                    </svg>

                    Absensi
                </a>
            </li>

            <!-- Pengaturan -->
            <li>
                <a href="#"
                    class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white">

                    <svg xmlns="http://www.w3.org/2000/svg"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke-width="1.7"
                        stroke="currentColor"
                        class="h-5 w-5 text-slate-500 transition group-hover:text-white">
                        <path stroke-linecap="round"
                            stroke-linejoin="round"
                            d="M10.5 6h3m-7.5 6h11.25m-9 6h6.75" />
                    </svg>

                    Pengaturan
                </a>
            </li>

        </ul>
    </nav>

    <!-- Bottom -->
    <div class="border-t border-white/5 p-4">

        <!-- User -->
        <div class="mb-4 flex items-center gap-3 rounded-2xl bg-white/5 p-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-sm font-semibold text-slate-900">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

            <div class="min-w-0">
                <p class="truncate text-sm font-medium text-white">
                    {{ auth()->user()->name }}
                </p>

                <p class="truncate text-xs text-slate-400">
                    Administrator
                </p>
            </div>

        </div>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="group flex w-full items-center justify-center gap-2 rounded-2xl bg-red-500/10 px-4 py-3 text-sm font-medium text-red-400 transition hover:bg-red-500 hover:text-white">

                <svg xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke-width="1.8"
                    stroke="currentColor"
                    class="h-5 w-5">
                    <path stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m-3-3h9m0 0-3-3m3 3-3 3" />
                </svg>

                Logout
            </button>
        </form>

    </div>

</aside>