<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 leading-tight">Edit Video</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">

                <form method="POST" action="{{ route('admin.course_video.update', $video->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Nama Video --}}
                    <div class="mb-4">
                        <x-input-label for="name" value="Nama Video" />
                        <x-text-input id="name" name="name" type="text" class="block w-full mt-1"
                            value="{{ old('name', $video->name) }}" required />
                        @error('name')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- URL Video (YouTube, Vimeo, dll) --}}
                    <div class="mb-4">
                        <x-input-label for="video_url" value="URL Video (YouTube/Vimeo)" />
                        <x-text-input id="video_url" name="video_url" type="url" class="block w-full mt-1"
                            value="{{ old('video_url', $video->video_url) }}" required />
                        @error('video_url')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Manual Path Video --}}
                    <div class="mb-4">
                        <x-input-label for="manual_path_video" value="Atau Isi Path Video Secara Manual (opsional)" />
                        <x-text-input id="manual_path_video" name="manual_path_video" type="text"
                            class="block w-full mt-1" value="{{ old('manual_path_video', $video->path_video) }}" />
                        @error('manual_path_video')
                            <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Tombol Submit --}}
                    <div class="flex justify-end">
                        <x-primary-button class="ml-4">Update Video</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
