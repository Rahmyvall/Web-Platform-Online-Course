<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-white-900 leading-tight">
            </h2>
            <a href="{{ route('admin.courses.create') }}"
                class="py-2.5 px-5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-semibold shadow-md">
                ➕ Add New
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl p-8">

                @forelse ($courses as $course)
                    <div
                        class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 p-5 bg-slate-50 rounded-lg shadow-sm hover:shadow-md transition">

                        {{-- ✅ Thumbnail & Title --}}
                        <div class="flex items-center gap-4">
                            <img src="{{ Storage::url($course->thumbnail) }}" alt=""
                                class="rounded-lg object-cover w-[120px] h-[90px] shadow-sm">

                            <div>
                                <h3 class="text-indigo-900 text-lg font-bold">{{ $course->name }}</h3>
                                <span
                                    class="inline-block mt-1 bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ $course->category?->name ?? 'Uncategorized' }}
                                </span>
                            </div>
                        </div>

                        {{-- ✅ Course Stats --}}
                        <div class="grid grid-cols-3 gap-4 mt-4 md:mt-0 text-center">
                            <div>
                                <p class="text-slate-500 text-xs">Students</p>
                                <h4 class="text-indigo-900 text-lg font-bold">
                                    {{ $course->students->count() }}
                                </h4>
                            </div>
                            <div>
                                <p class="text-slate-500 text-xs">Videos</p>
                                <h4 class="text-indigo-900 text-lg font-bold">
                                    {{ $course->course_videos->count() }}
                                </h4>
                            </div>
                            <div>
                                <p class="text-slate-500 text-xs">Teacher</p>
                                <h4 class="text-indigo-900 text-sm font-semibold truncate w-28">
                                    {{ $course->teacher?->user?->name ?? '-' }}
                                </h4>
                            </div>
                        </div>

                        {{-- ✅ Actions --}}
                        <div class="flex gap-2 mt-4 md:mt-0">
                            <a href="{{ route('admin.courses.show', $course->id) }}"
                                class="py-2 px-4 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition text-sm font-semibold shadow-sm">
                                🔧 Manage
                            </a>
                            <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this course?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="py-2 px-4 bg-red-600 text-white rounded-md hover:bg-red-700 transition text-sm font-semibold shadow-sm">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 italic">
                        Belum ada course yang masuk ke database.
                    </p>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>
