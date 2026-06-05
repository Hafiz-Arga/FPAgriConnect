<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>AgriConnect</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-slate-100">

<div class="min-h-screen">

    <nav class="bg-emerald-600 text-white p-4">
        <div class="container mx-auto flex justify-between">

            <div>
                AgriConnect
            </div>

            <div class="flex gap-3">

                {{ auth()->user()->nama_lengkap }}

                <form action="/logout" method="POST">
                    @csrf
                    <button>
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </nav>

    <main class="container mx-auto p-6">
        @yield('content')
    </main>

</div>

</body>
</html>