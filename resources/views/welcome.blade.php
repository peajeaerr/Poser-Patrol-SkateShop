<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Poser Patrol Skateshop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-950 text-zinc-100 font-sans min-h-screen flex flex-col justify-between selection:bg-red-600 selection:text-white">

    <!-- Navbar Utama -->
    <nav class="bg-zinc-900/90 backdrop-blur border-b border-zinc-800 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Logo Brand -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('products.index') }}" class="text-2xl font-black tracking-tighter uppercase text-red-600 hover:text-red-500 transition">
                        POSER<span class="text-white">PATROL</span>
                    </a>
                    
                    <div class="hidden md:flex items-center gap-4 text-xs font-bold uppercase tracking-wider">
                        <a href="{{ route('products.index') }}" class="text-zinc-300 hover:text-white transition">Katalog Skateboard</a>
                    </div>
                </div>

                <!-- Menu Kanan / Autentikasi -->
                <div class="flex items-center gap-4 text-xs font-bold uppercase tracking-wider">
                    @auth
                        <!-- Jika Role Admin -->
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-amber-600/20 text-amber-400 border border-amber-500/30 px-3 py-1.5 rounded hover:bg-amber-600 hover:text-white transition">
                                ⚙️ Panel Admin
                            </a>
                        @else
                            <!-- Menu Customer -->
                            <a href="{{ route('cart.index') }}" class="relative bg-zinc-800 hover:bg-zinc-700 px-3 py-1.5 rounded text-white transition flex items-center gap-2">
                                🛒 Keranjang
                                @php $cartCount = count(session('cart', [])); @endphp
                                @if($cartCount > 0)
                                    <span class="bg-red-600 text-white text-[10px] font-black px-1.5 py-0.5 rounded-full">{{ $cartCount }}</span>
                                @endif
                            </a>
                            <a href="{{ route('orders.index') }}" class="text-zinc-300 hover:text-white transition">
                                📦 Pesanan Saya
                            </a>
                        @endif

                        <!-- User Profile Info & Logout -->
                        <div class="flex items-center gap-3 border-l border-zinc-800 pl-4">
                            <span class="text-zinc-400 hidden sm:inline">{{ Auth::user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded transition">
                                    Logout
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- Pengunjung / Guest -->
                        <a href="{{ route('login') }}" class="text-zinc-300 hover:text-white transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-1.5 rounded transition">Register</a>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- Notifikasi Flash Message -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 w-full">
        @if(session('success'))
            <div class="bg-green-950/80 border border-green-600/50 text-green-300 px-4 py-3 rounded text-xs font-bold uppercase tracking-wider mb-4 flex justify-between items-center">
                <span>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-500 hover:text-white">✕</button>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-950/80 border border-red-600/50 text-red-300 px-4 py-3 rounded text-xs font-bold uppercase tracking-wider mb-4 flex justify-between items-center">
                <span>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-500 hover:text-white">✕</button>
            </div>
        @endif
    </div>

    <!-- Konten Utama Halaman -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full flex-grow">
        @yield('content')
    </main>

    <!-- Footer Resmi Toko -->
    <footer class="bg-zinc-900 border-t border-zinc-800 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-zinc-500">
            <div>
                <span class="font-black uppercase text-zinc-300">Poser Patrol Skateshop</span> &copy; {{ date('Y') }}. All rights reserved.
            </div>
            <div class="flex gap-6 uppercase font-bold text-[10px] tracking-widest text-zinc-400">
                <span>Authentic Skateboard Equipment</span>
                <span>•</span>
                <span>Official Apparel & Decks</span>
            </div>
        </div>
    </footer>

</body>
</html>