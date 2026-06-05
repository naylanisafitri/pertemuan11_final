<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800">
            Dashboard Profile
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- PROFILE CARD --}}
            <div class="bg-white rounded-3xl shadow-xl overflow-hidden">

                {{-- Banner --}}
                <div class="h-40 bg-gradient-to-r from-slate-500 via-slate-400 to-blue-300"></div>

                <div class="px-8 pb-8">

                    {{-- Avatar --}}
                    <div class="flex justify-center">
                        <img
                            src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&size=250&background=ffffff&color=64748b"
                            class="w-36 h-36 rounded-full border-4 border-white shadow-lg -mt-16">
                    </div>

                    {{-- User Info --}}
                    <div class="text-center mt-4">

                        <h1 class="text-3xl font-bold text-gray-800">
                            {{ Auth::user()->name }}
                        </h1>

                        <p class="text-gray-500 mt-2 text-lg">
                            {{ Auth::user()->email }}
                        </p>

                        <p class="text-gray-400 text-sm mt-1">
                            Bergabung sejak
                            {{ Auth::user()->created_at->format('d F Y') }}
                        </p>

                        <a href="{{ route('profile.edit') }}"
                           class="inline-block mt-5 px-6 py-2 bg-slate-600 text-white rounded-xl shadow hover:bg-slate-700 transition">
                            Edit Profile
                        </a>

                    </div>

                </div>
            </div>

            {{-- STATISTIK --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-8">

                {{-- Total Product --}}
                <div class="rounded-2xl p-6 shadow-lg bg-gradient-to-br from-slate-100 to-blue-100">
                    <p class="text-slate-600 text-sm font-medium">
                        TOTAL PRODUCT
                    </p>

                    <h2 class="text-4xl font-bold text-slate-800 mt-3">
                        {{ \App\Models\Product::count() }}
                    </h2>
                </div>

                {{-- Product Available --}}
                <div class="rounded-2xl p-6 shadow-lg bg-gradient-to-br from-blue-100 to-slate-100">
                    <p class="text-slate-600 text-sm font-medium">
                        PRODUCT AVAILABLE
                    </p>

                    <h2 class="text-4xl font-bold text-blue-700 mt-3">
                        {{ \App\Models\Product::where('stock','>',0)->count() }}
                    </h2>
                </div>

                {{-- Total Stock --}}
                <div class="rounded-2xl p-6 shadow-lg bg-gradient-to-br from-slate-100 to-cyan-100">
                    <p class="text-slate-600 text-sm font-medium">
                        TOTAL STOCK
                    </p>

                    <h2 class="text-4xl font-bold text-cyan-700 mt-3">
                        {{ \App\Models\Product::sum('stock') }}
                    </h2>
                </div>

                {{-- Total Value --}}
                <div class="rounded-2xl p-6 shadow-lg bg-gradient-to-br from-blue-100 to-slate-100">
                    <p class="text-slate-600 text-sm font-medium">
                        TOTAL VALUE
                    </p>

                    <h2 class="text-xl font-bold text-slate-800 mt-3">
                        Rp {{ number_format(\App\Models\Product::sum('price'),0,',','.') }}
                    </h2>
                </div>

            </div>

            {{-- INFORMATION --}}
            <div class="bg-white rounded-3xl shadow-lg p-8 mt-8">

                <h2 class="text-2xl font-bold text-slate-800 mb-4">
                    Product Management System
                </h2>

                <p class="text-gray-600 leading-relaxed">
                    Sistem ini dibangun menggunakan Laravel Framework dan Laravel Breeze
                    untuk autentikasi pengguna. Aplikasi mendukung pengelolaan data produk,
                    upload gambar, pencetakan laporan PDF, REST API, serta integrasi
                    database MySQL.
                </p>

                <div class="mt-6 grid md:grid-cols-2 gap-4">

                    <div class="bg-slate-50 rounded-xl p-4">
                        <h3 class="font-semibold text-slate-700">
                            Fitur Utama
                        </h3>

                        <ul class="mt-2 text-gray-600 text-sm space-y-1">
                            <li>✓ Authentication Login & Register</li>
                            <li>✓ CRUD Product</li>
                            <li>✓ Upload Gambar Product</li>
                        </ul>
                    </div>

                    <div class="bg-blue-50 rounded-xl p-4">
                        <h3 class="font-semibold text-slate-700">
                            Integrasi Sistem
                        </h3>

                        <ul class="mt-2 text-gray-600 text-sm space-y-1">
                            <li>✓ Generate PDF</li>
                            <li>✓ REST API</li>
                            <li>✓ Database MySQL</li>
                        </ul>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>