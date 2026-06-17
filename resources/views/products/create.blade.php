<x-app-layout>
    <div class="py-10 bg-slate-50 min-h-screen font-sans antialiased">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="mb-6">
                <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-emerald-600 transition">
                    ❮ Kembali ke Dashboard
                </a>
            </div>

            <div class="bg-white p-8 sm:p-10 rounded-3xl shadow-sm border border-slate-100">
                <div class="mb-8">
                    <h1 class="text-2xl font-extrabold text-slate-800 tracking-tight">Tambah Obat Baru</h1>
                    <p class="text-xs text-slate-400 mt-1">Lengkapi informasi obat di bawah ini untuk didaftarkan ke dalam sistem apotek.</p>
                </div>

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl">
                        <p class="text-sm font-bold text-red-800 mb-1">⚠️ Gagal Menyimpan Data Obat:</p>
                        <ul class="list-disc list-inside text-xs text-red-600 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-bold text-slate-700 mb-2">Nama Obat / Produk</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm transition" 
                            placeholder="Contoh: Paracetamol 500mg" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="price" class="block text-sm font-bold text-slate-700 mb-2">Harga Jual (Rp)</label>
                            <input type="number" name="price" id="price" value="{{ old('price') }}" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm transition" 
                                placeholder="Contoh: 15000" required>
                        </div>

                        <div>
                            <label for="category_id" class="block text-sm font-bold text-slate-700 mb-2">Kategori</label>
                            <select name="category_id" id="category_id" 
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm transition bg-white" required>
                                <option value="" disabled selected>Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Medis / Detail Catatan</label>
                        <textarea name="description" id="description" rows="4" 
                            class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-emerald-500 focus:ring focus:ring-emerald-200 focus:ring-opacity-50 text-sm transition" 
                            placeholder="Tuliskan indikasi obat, efek samping, dosis, atau informasi penting lainnya...">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Foto Produk (Opsional)</label>
                        
                        <label for="image" class="mt-1 flex flex-col items-center justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl hover:border-emerald-500 transition bg-slate-50/50 cursor-pointer group">
                            <div class="space-y-1 text-center">
                                <span class="text-3xl block mb-1 group-hover:scale-110 transition duration-200">📸</span>
                                <div class="text-sm text-emerald-600 font-bold hover:text-emerald-700">
                                    Pilih berkas gambar
                                </div>
                                <p class="text-xs text-slate-400">PNG, JPG, JPEG, atau WEBP sampai dengan 10MB</p>
                            </div>
                            <input id="image" name="image" type="file" class="hidden" accept="image/*" onchange="previewImage(this)">
                        </label>

                        <div id="image-preview-container" class="hidden mt-4 p-2 bg-slate-50 border border-slate-100 rounded-2xl text-center">
                            <p class="text-xs text-slate-500 mb-2 font-semibold">Pratinjau Foto Obat:</p>
                            <img id="image-preview" src="#" alt="Pratinjau" class="mx-auto max-h-48 rounded-xl shadow-sm border border-slate-200">
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-xl text-sm font-bold text-slate-500 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-sm hover:shadow transition active:scale-95">
                            Simpan Obat Baru
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <script>
        function previewImage(input) {
            const container = document.getElementById('image-preview-container');
            const preview = document.getElementById('image-preview');
            
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.classList.remove('hidden');
                }
                
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = "#";
                container.classList.add('hidden');
            }
        }
    </script>
</x-app-layout>