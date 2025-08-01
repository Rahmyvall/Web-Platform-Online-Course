<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Video to Course') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-10 shadow-sm sm:rounded-lg">

                {{-- Alert Error Messages --}}
                @if ($errors->any())
                    <div class="mb-4 space-y-2">
                        @foreach ($errors->all() as $error)
                            <div class="rounded-xl bg-red-100 text-red-800 px-4 py-2">
                                {{ $error }}
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- Course Info --}}
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-x-4">
                        @if ($course->thumbnail)
                            <img src="{{ Storage::url($course->thumbnail) }}" alt="Course Thumbnail"
                                class="rounded-xl object-cover w-[120px] h-[90px]">
                        @else
                            <div
                                class="w-[120px] h-[90px] bg-gray-200 rounded-xl flex items-center justify-center text-gray-500 text-sm">
                                No Image
                            </div>
                        @endif

                        <div>
                            <h3 class="text-indigo-950 text-lg font-bold">{{ $course->name }}</h3>
                            <p class="text-slate-500 text-sm">
                                {{ optional($course->category)->name ?? 'Uncategorized' }}
                            </p>
                        </div>
                    </div>

                    <div class="text-right">
                        <p class="text-slate-500 text-sm">Teacher</p>
                        <h3 class="text-indigo-950 text-lg font-bold">
                            {{ optional(optional($course->teacher)->user)->name ?? '-' }}
                        </h3>
                    </div>
                </div>

                <hr class="mb-6">

                {{-- Add Video Form --}}
                <form method="POST" action="{{ route('admin.course.add_video.save', $course->id) }}"
                    enctype="multipart/form-data">
                    @csrf

                    {{-- Video Name --}}
                    <div class="mb-4">
                        <x-input-label for="name" :value="__('Video Name')" />
                        <x-text-input id="name" name="name" type="text" class="block mt-1 w-full"
                            :value="old('name')" required autofocus />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Video URL --}}
                    <div class="mb-4">
                        <x-input-label for="video_url" :value="__('Video URL (YouTube or Direct Link)')" />
                        <x-text-input id="video_url" name="video_url" type="url" class="block mt-1 w-full"
                            :value="old('video_url')" required />
                        <x-input-error :messages="$errors->get('video_url')" class="mt-2" />
                    </div>


                    {{-- Manual Path Video (opsional) --}}
                    <div class="mb-4">
                        <x-input-label for="manual_path_video" :value="__('Path Video (optional)')" />
                        <x-text-input id="manual_path_video" type="text" name="manual_path_video"
                            class="block mt-1 w-full" :value="old('manual_path_video')" />
                        <x-input-error :messages="$errors->get('manual_path_video')" class="mt-2" />
                    </div>

                    {{-- Submit Button --}}
                    <div class="flex justify-end">
                        <button type="submit"
                            class="bg-indigo-700 hover:bg-indigo-800 text-white font-bold py-3 px-6 rounded-full transition">
                            {{ __('Add New Video') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
