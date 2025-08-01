<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-row justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
                {{ __('Manage Categories') }}
            </h2>
            <a href="{{ route('admin.categories.create') }}"
                class="font-semibold py-3 px-5 bg-indigo-600 text-white rounded-xl shadow hover:bg-indigo-700 transition">
                + Add New Category
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($categories->count())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($categories as $category)
                        <div
                            class="bg-white rounded-xl shadow-md hover:shadow-lg transition p-5 flex flex-col justify-between">
                            {{-- Gambar --}}
                            <div class="flex items-center gap-4">
                                <img src="{{ Storage::url($category->icon) }}" alt="{{ $category->name }}"
                                    class="rounded-lg object-cover w-20 h-20 border border-gray-200">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900">{{ $category->name }}</h3>
                                    <span class="inline-block mt-1 text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                        {{ $category->created_at->format('d M Y') }}
                                    </span>
                                </div>
                            </div>

                            {{-- Tombol Aksi --}}
                            <div class="mt-5 flex justify-end gap-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                    class="px-4 py-2 text-sm bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
                                    Edit
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-10">
                    <p class="text-gray-500 italic">Tidak ada data kategori terbaru</p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
