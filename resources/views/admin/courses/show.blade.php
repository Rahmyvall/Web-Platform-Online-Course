<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-indigo-900 leading-tight">
            </h2>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-xl p-8 space-y-8">

                {{-- ✅ Course Main Info --}}
                <div class="grid md:grid-cols-3 gap-6 items-center">
                    {{-- Thumbnail & Basic Info --}}
                    <div class="flex gap-4 items-center md:col-span-2">
                        <img src="{{ Storage::url($course->thumbnail) }}" alt="{{ $course->name }}"
                            class="rounded-xl object-cover w-[200px] h-[150px] shadow-sm">

                        <div class="space-y-2">
                            <h3 class="text-indigo-900 text-2xl font-bold">
                                {{ $course->name }}
                            </h3>
                            <span
                                class="inline-block bg-indigo-100 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $course->category?->name ?? 'Uncategorized' }}
                            </span>
                            <p class="text-slate-500 text-sm mt-1">
                                👩‍🏫 Teacher:
                                <span class="font-semibold">
                                    {{ $course->teacher?->user?->name ?? '-' }}
                                </span>
                            </p>
                        </div>
                    </div>

                    {{-- Students Count & Actions --}}
                    <div class="flex flex-col items-center gap-4">
                        <div class="text-center">
                            <p class="text-slate-500 text-sm">Total Students</p>
                            <h3 class="text-indigo-900 text-3xl font-bold">
                                {{ $course->students->count() }}
                            </h3>
                        </div>

                        <div class="flex gap-2">
                            <a href="{{ route('admin.courses.edit', $course->id) }}"
                                class="py-2 px-4 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-semibold">
                                ✏️ Edit
                            </a>

                            <form action="{{ route('admin.courses.destroy', $course->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus course ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="py-2 px-4 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-semibold">
                                    🗑️ Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <hr class="my-6">

                {{-- ✅ Course Videos Header --}}
                <div class="flex justify-between items-center">
                    <div>
                        <h3 class="text-indigo-900 text-xl font-bold">🎥 Course Videos</h3>
                        <p class="text-slate-500 text-sm">
                            {{ $course->course_videos->count() }} Total Videos
                        </p>
                    </div>
                    <a href="{{ route('admin.course.add_video', $course->id) }}"
                        class="py-2 px-5 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition text-sm font-semibold">
                        ➕ Add New Video
                    </a>
                </div>

                {{-- ✅ Course Videos List --}}
                <div class="space-y-4">
                    @forelse($course->course_videos as $video)
                        <div
                            class="flex flex-col md:flex-row justify-between items-start md:items-center p-4 bg-slate-50 rounded-lg shadow-sm hover:shadow-md transition">

                            {{-- Video Preview & Info --}}
                            <div class="flex gap-4 items-center">
                                <div class="rounded-md overflow-hidden w-[120px] h-[90px] shadow-sm">
                                    <iframe class="w-full h-full"
                                        src="https://www.youtube-nocookie.com/embed/{{ $video->youtube_id }}"
                                        title="{{ $video->name }}" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen></iframe>
                                </div>
                                <div>
                                    <h4 class="text-indigo-900 text-lg font-semibold">
                                        {{ $video->name }}
                                    </h4>
                                    <p class="text-slate-500 text-sm">
                                        {{ $video->course->name }}
                                    </p>
                                </div>
                            </div>

                            {{-- Video Actions --}}
                            <div class="flex gap-2 mt-3 md:mt-0">
                                <a href="{{ route('admin.course_video.edit', $video->id) }}"
                                    class="py-1.5 px-3 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700 transition">
                                    Edit
                                </a>

                                <form action="{{ route('admin.course_video.destroy', $video->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus video ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="py-1.5 px-3 bg-red-600 text-white rounded-md text-sm hover:bg-red-700 transition">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="text-slate-500 text-center italic">
                            Belum ada video untuk course ini. Tambahkan video dengan klik tombol "Add New Video".
                        </p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
