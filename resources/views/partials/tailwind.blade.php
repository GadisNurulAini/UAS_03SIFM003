<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

<style type="text/tailwindcss">
    @theme {
        --color-laut-50:  #f0f9ff;
        --color-laut-100: #e0f2fe;
        --color-laut-200: #bae6fd;
        --color-laut-500: #0ea5e9;
        --color-laut-700: #0369a1;
        --color-laut-900: #03396c;
        --color-laut-950: #02284d;
        --color-teks: #0f2a43;
        --color-abu:  #55708a;
        --font-sans: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif;
    }

    @layer base {
        body { @apply font-sans text-teks bg-white antialiased; }
    }

    @layer components {
        .bg-gambar {
            background-image:
                linear-gradient(rgba(2, 40, 77, .55), rgba(3, 105, 161, .5)),
                var(--bg, linear-gradient(135deg, #0369a1, #0ea5e9));
            background-size: cover;
            background-position: center;
        }

        .btn { @apply inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold transition; }
        .btn-primary { @apply border-laut-700 bg-laut-700 text-white hover:border-laut-900 hover:bg-laut-900; }
        .btn-outline { @apply border-laut-700 bg-white text-laut-700 hover:bg-laut-700 hover:text-white; }
        .btn-gray    { @apply border-slate-300 bg-white text-slate-600 hover:bg-slate-100; }
        .btn-danger  { @apply border-red-500 bg-white text-red-600 hover:bg-red-600 hover:text-white; }
        .btn-sm { @apply px-2.5 py-1.5 text-xs; }

        .label { @apply mb-1 block text-sm font-medium text-teks; }
        .input {
            @apply w-full rounded-lg border border-laut-200 bg-white px-3 py-2 text-sm text-teks;
        }
        .input:focus { outline: none; border-color: #0ea5e9; box-shadow: 0 0 0 3px rgba(14, 165, 233, .2); }
        .input.invalid { border-color: #dc2626; }
        .pesan-error { @apply mt-1 text-sm text-red-600; }

        .card { @apply rounded-xl border border-laut-100 bg-white; }
        .meta { @apply text-sm text-abu; }
        .harga { @apply font-bold text-laut-700; }
    }
</style>