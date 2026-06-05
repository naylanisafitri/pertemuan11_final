<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800">
                🏠 Data Product
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Alert Success --}}
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow-xl rounded-xl overflow-hidden">

                <div class="p-6">

                    {{-- Tombol --}}
                    <div class="flex justify-end gap-3 mb-5">

                        <a href="{{ route('product.create') }}"
                           style="background:#16a34a;color:white;"
                           class="px-5 py-2 rounded-lg font-semibold shadow hover:opacity-90">
                            ➕ Tambah Product
                        </a>

                        <a href="{{ route('product.cetakPdf') }}"
                           style="background:#2563eb;color:white;"
                           class="px-5 py-2 rounded-lg font-semibold shadow hover:opacity-90">
                            📄 Cetak PDF
                        </a>

                    </div>

                    {{-- Table --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full border border-gray-200">

                            <thead>
                                <tr class="bg-gray-800 text-white">
                                    <th class="px-4 py-3">No</th>
                                    <th class="px-4 py-3">Nama</th>
                                    <th class="px-4 py-3">Gambar</th>
                                    <th class="px-4 py-3">Deskripsi</th>
                                    <th class="px-4 py-3">Harga</th>
                                    <th class="px-4 py-3">Stock</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($product as $row)

                                    <tr class="hover:bg-gray-100">

                                        <td class="border px-4 py-3 text-center">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td class="border px-4 py-3">
                                            {{ $row->name }}
                                        </td>

                                        <td class="border px-4 py-3 text-center">

                                            @if($row->image)
                                                <img src="{{ asset('storage/'.$row->image) }}"
                                                     class="w-24 h-20 object-cover rounded-lg shadow mx-auto">
                                            @else
                                                <span class="text-gray-500">
                                                    Tidak ada gambar
                                                </span>
                                            @endif

                                        </td>

                                        <td class="border px-4 py-3">
                                            {{ $row->descriptions }}
                                        </td>

                                        <td class="border px-4 py-3">
                                            Rp {{ number_format($row->price,0,',','.') }}
                                        </td>

                                        <td class="border px-4 py-3 text-center">
                                            {{ $row->stock }}
                                        </td>

                                        <td class="border px-4 py-3 text-center">

                                            <a href="{{ route('product.show',$row->id) }}"
                                               style="background:#3b82f6;color:white;"
                                               class="inline-block px-3 py-2 rounded-lg text-sm font-medium shadow">
                                                Lihat
                                            </a>

                                            <a href="{{ route('product.edit',$row->id) }}"
                                               style="background:#f59e0b;color:white;"
                                               class="inline-block px-3 py-2 rounded-lg text-sm font-medium shadow">
                                                Edit
                                            </a>

                                            <form action="{{ route('product.destroy',$row->id) }}"
                                                  method="POST"
                                                  class="inline">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        onclick="return confirm('Yakin ingin menghapus data ini?')"
                                                        style="background:#ef4444;color:white;"
                                                        class="px-3 py-2 rounded-lg text-sm font-medium shadow">
                                                    Hapus
                                                </button>

                                            </form>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7"
                                            class="text-center py-5 text-gray-500">
                                            Belum ada data product.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>