<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin') - {{ config('app.name') }}</title>

    @include('partials.tailwind')

    <link href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css" rel="stylesheet">

    <style>
        .dataTables_wrapper {
            font-size: .875rem;
            color: #0f2a43;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            border: 1px solid #bae6fd;
            border-radius: .5rem;
            padding: .35rem .6rem;
            background: #fff;
        }

        .dataTables_wrapper .dataTables_filter input:focus,
        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #0ea5e9;
            box-shadow: 0 0 0 3px rgba(14,165,233,.2);
        }

        table.dataTable thead th {
            background: #e0f2fe;
            color: #03396c;
            border-bottom: 0 !important;
            padding: .6rem .75rem;
        }

        table.dataTable tbody td {
            padding: .6rem .75rem;
            vertical-align: middle;
        }

        table.dataTable.no-footer {
            border-bottom: 1px solid #e0f2fe;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #0369a1 !important;
            color: #fff !important;
            border: 1px solid #0369a1 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #e0f2fe !important;
            color: #03396c !important;
            border: 1px solid #bae6fd !important;
        }
    </style>
</head>

<body class="bg-laut-50">

    @php
        $bg = \App\Models\Pengaturan::url('bg_backend');
    @endphp

    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-laut-900 text-laut-200 transition-transform lg:translate-x-0">
        <div class="flex items-center gap-2 px-6 py-5 text-lg font-extrabold text-white">
            <i class="bi bi-water"></i>
            {{ config('app.name') }}
        </div>

        @php
            $menu = 'flex items-center gap-3 border-l-4 px-6 py-3 text-sm transition hover:bg-white/10 hover:text-white ';
            $aktif = 'border-laut-500 bg-white/10 text-white';
            $biasa = 'border-transparent';
        @endphp


        <div class="px-6 pb-1 pt-3 text-[11px] font-semibold uppercase tracking-wider opacity-60">
            Menu
        </div>
        <a href="{{ route('admin.dashboard') }}"
            class="{{ $menu }}{{ request()->routeIs('admin.dashboard') ? $aktif : $biasa }}">

            <i class="bi bi-speedometer2"></i>

            Dashboard

        </a>


        <a href="{{ route('admin.wisata.index') }}"
            class="{{ $menu }}{{ request()->routeIs('admin.wisata.*') ? $aktif : $biasa }}">

            <i class="bi bi-geo-alt"></i>

            Data Wisata

        </a>


        <div class="px-6 pb-1 pt-5 text-[11px] font-semibold uppercase tracking-wider opacity-60">
            Lainnya
        </div>


        <a href="{{ route('home') }}"
        target="_blank"
        rel="noopener noreferrer"
        class="{{ $menu }}{{ $biasa }}">

            <i class="bi bi-box-arrow-up-right"></i>

            Lihat Situs

        </a>

    </aside>

    <div class="flex min-h-screen flex-col lg:ml-64">
        <header class="flex items-center justify-between border-b border-laut-100 bg-white px-5 py-3">

            <button id="toggle"
                    type="button"
                    class="btn btn-outline btn-sm lg:hidden"
                    aria-label="Menu">

                <i class="bi bi-list text-base"></i>

            </button>

            <span class="meta hidden lg:block">

                @yield('title', 'Admin')

            </span>

            <form action="{{ route('admin.logout') }}"
                method="POST"
                class="ml-auto flex items-center">

                @csrf

                <button type="submit"
                        class="btn btn-outline btn-sm">

                    Keluar

                </button>

            </form>

        </header>

        <div class="bg-gambar px-6 pb-16 pt-8 text-white"
            @if($bg)
                style="--bg: url('{{ $bg }}')"
            @endif>

            <h1 class="text-2xl font-extrabold">

                @yield('judul')

            </h1>

        </div>

        <main class="-mt-9 flex-1 px-6 pb-8">
            @if(session('success'))

                <div class="mb-4 flex items-start justify-between gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">

                    <span>
                        {{ session('success') }}
                    </span>

                    <button type="button"
                            onclick="this.parentElement.remove()"
                            class="text-emerald-700"
                            aria-label="Tutup">

                        &times;

                    </button>

                </div>
            @endif
            @yield('content')

        </main>
        <footer class="bg-laut-900 py-4 text-sm text-laut-200">
            <div class="px-6">

                <span>
                    &copy; {{ date('Y') }} {{ config('app.name') }}
                </span>

            </div>

        </footer>

    </div>

    <!-- JAVASCRIPT -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script>
        document.getElementById('toggle')?.addEventListener('click', () => {
            document.getElementById('sidebar')
                .classList.toggle('-translate-x-full');
        });
    </script>

    @stack('scripts')

</body>
</html>