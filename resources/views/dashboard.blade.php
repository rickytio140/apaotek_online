<x-app-layout>
    <div class="py-10 bg-slate-50 min-h-screen font-sans antialiased">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl flex items-center gap-3 shadow-sm">
                    <span class="text-xl">✅</span>
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                </div>
            @endif

            <div class="bg-gradient-to-br from-emerald-600 to-teal-700 p-8 sm:p-10 rounded-3xl relative mb-10 shadow-md overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-white/10 rounded-full blur-2xl"></div>
                <div class="absolute left-1/3 top-2 w-32 h-32 bg-emerald-500/10 rounded-full blur-xl"></div>
                
                <div class="relative z-10 max-w-2xl">
                    <span class="bg-emerald-500/30 text-emerald-100 text-xs font-bold uppercase tracking-widest px-3 py-1 rounded-full backdrop-blur-sm">
                        🛡️ Panel Kendali Admin
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-white mt-4 mb-2 tracking-tight">
                        Apotek Online Modern
                    </h1>
                    <p class="text-emerald-100 text-sm sm:text-base leading-relaxed opacity-90">
                        Kelola persediaan obat-obatan, perbarui kategori medis, dan pantau transaksi masuk dengan sistem manajemen yang terintegrasi secara real-time.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                
                <div class="space-y-6">
                    <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100">
                        <div class="flex justify-between items-center mb-5">
                            <h2 class="font-extrabold text-slate-800 text-base tracking-tight">Kategori Medis</h2>
                            <span class="bg-slate-100 text-slate-600 text-xs px-2 py-0.5 rounded-full font-bold">{{ isset($categories) ? count($categories) : 0 }}</span>
                        </div>
                        <div class="space-y-1.5">
                            @foreach($categories as $category)
                                <a href="#" class="flex items-center justify-between p-2.5 rounded-xl hover:bg-emerald-50 text-slate-700 hover:text-emerald-800 transition group">
                                    <div class="flex items-center gap-3">
                                        <span class="text-base p-1.5 bg-slate-50 group-hover:bg-white rounded-lg transition-colors">💊</span>
                                        <span class="text-sm font-semibold tracking-tight">{{ $category->name }}</span>
                                    </div>
                                    <span class="text-slate-400 text-xs group-hover:translate-x-0.5 transition-transform">❯</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-3xl shadow-sm border border-slate-100">
                        <div class="space-y-1">
                            <a href="#" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                                <span class="text-base">🕒</span>
                                <span>Riwayat Transaksi</span>
                            </a>
                            <a href="#" class="flex items-center gap-3 p-2.5 rounded-xl hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                                <span class="text-base">📊</span>
                                <span>Laporan Stok Obat</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-3">
                    
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight">Katalog Produk Terdaftar</h2>
                            <p class="text-xs text-slate-400 mt-0.5">Daftar seluruh pasokan obat aktif di dalam sistem</p>
                        </div>
                        <a href="{{ route('products.create') }}" class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:shadow transition-all duration-200 active:scale-95 whitespace-nowrap self-start sm:self-center">
                            <span>➕</span> Tambah Obat Baru
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @forelse($products as $product)
                            <div class="bg-white rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between overflow-hidden hover:shadow-md transition-all duration-200 group">
                                <div class="p-5">
                                    
                                    @if($product->image)
                                        <div class="w-full h-44 mb-4 rounded-2xl overflow-hidden shadow-inner relative bg-slate-50">
                                            <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                        </div>
                                    @endif
                                    
                                    <span class="text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2.5 py-0.5 rounded-full uppercase tracking-wider block w-max mb-3">
                                        {{ $product->category->name ?? 'Umum' }}
                                    </span>

                                    <h3 class="font-bold text-slate-800 text-base mb-1.5 group-hover:text-emerald-700 transition-colors line-clamp-1">
                                        {{ $product->name }}
                                    </h3>

                                    <p class="text-slate-400 text-xs leading-relaxed line-clamp-2">
                                        {{ $product->description ?? 'Tidak ada deskripsi medis yang dicantumkan untuk obat ini.' }}
                                    </p>
                                </div>
                                
                                <div class="p-5 pt-0 mt-2">
                                    <div class="flex items-baseline gap-0.5 text-emerald-600 mb-4">
                                        <span class="text-xs font-bold">Rp</span>
                                        <span class="text-xl font-black tracking-tight">{{ number_format($product->price, 0, ',', '.') }}</span>
                                    </div>
                                    <div class="grid grid-cols-5 gap-2">
                                        <button class="col-span-4 bg-slate-900 hover:bg-slate-800 text-white font-bold py-2.5 px-4 rounded-xl text-xs transition active:scale-[0.97]">
                                            Kelola Obat
                                        </button>
                                        <button class="col-span-1 bg-red-50 hover:bg-red-100 text-red-600 font-bold p-2.5 rounded-xl text-xs transition flex items-center justify-center active:scale-[0.97]" title="Hapus">
                                            🗑️
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-span-3 bg-white py-14 px-4 rounded-3xl text-center border border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center gap-3">
                                 <span class="text-3xl">📦</span>
                                 <div class="max-w-xs">
                                     <p class="font-bold text-slate-700 text-sm">Gudang Obat Masih Kosong</p>
                                     <p class="text-xs text-slate-400 mt-1">Silakan tambahkan produk obat baru ke dalam sistem.</p>
                                 </div>
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>