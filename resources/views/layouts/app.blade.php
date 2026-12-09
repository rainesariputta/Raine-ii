<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Doll House</title>
    <link href="https://fonts.googleapis.com/css2?family=Shippori+Mincho:wght@400;600;800&display=swap" rel="stylesheet">
    <script>try { if (sessionStorage.getItem('zip')) document.documentElement.classList.add('zipped'); } catch (e) {}</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-neutral-950 font-mincho text-neutral-200">
    <header class="border-b-4 border-red-700 bg-black">
        <nav class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-4">
            <a href="/" class="text-xl font-bold tracking-widest text-white">人形 <span class="text-red-600">Doll House</span></a>
            <form action="/" method="GET" class="order-last flex w-full md:order-none md:w-auto md:flex-1">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search dolls" class="w-full bg-white px-3 py-2 text-black">
                <button type="submit" class="bg-red-700 px-4 text-white">Search</button>
            </form>
            <div class="flex gap-6 font-medium">
                <a href="/" class="hover:text-red-500">Home</a>
                <a href="/about" class="hover:text-red-500">About</a>
                <a href="/contact" class="hover:text-red-500">Contact</a>
                <a href="/cart" class="hover:text-red-500">🛒 Cart ({{ array_sum(session('cart', [])) }})</a>
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-5xl flex-1 px-4 py-10">
        @yield('content')
    </main>

    <footer class="border-t border-neutral-800 bg-black py-6 text-center text-sm text-neutral-400">
        &copy; 2026 Doll House. Made with Laravel and Tailwind CSS.
    </footer>

    <div class="zipper" aria-hidden="true">
        <div class="zip-half zip-left"></div>
        <div class="zip-half zip-right"></div>
        <div class="zip-pull">🧸</div>
    </div>
</body>
</html>
