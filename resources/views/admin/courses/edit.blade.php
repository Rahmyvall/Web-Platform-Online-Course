<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Course') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden p-10 shadow-sm sm:rounded-lg">

                {{-- ✅ Global Error --}}
                @if ($errors->any())
                    <div class="space-y-3 mb-5">
                        @foreach ($errors->all() as $error)
                            <div class="py-3 px-4 w-full rounded-lg bg-red-500 text-white text-center text-sm">
                                {{ $error }}
                            </div>
                        @endforeach
                    </div>
                @endif

                {{-- ✅ Form Edit Course --}}
                <form method="POST" action="{{ route('admin.courses.update', $course->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div>
                        <x-input-label for="name" :value="__('Name')" />
                        <x-text-input id="name" type="text" name="name" class="block mt-1 w-full"
                            :value="old('name', $course->name)" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    {{-- Thumbnail (Preview) --}}
                    <div class="mt-4">
                        <x-input-label for="thumbnail" :value="__('Thumbnail')" />

                        <div class="mb-2">
                            <img src="{{ $course->thumbnail ? asset('storage/' . $course->thumbnail) : 'https://via.placeholder.com/200' }}"
                                alt="Thumbnail" class="rounded-lg w-[150px] h-[100px] object-cover">
                        </div>

                        <input id="thumbnail" type="file" name="thumbnail"
                            class="block mt-1 w-full border rounded-lg px-3 py-2" />
                        <small class="text-slate-500 text-xs">
                            Kosongkan jika tidak ingin mengganti thumbnail.
                        </small>
                        <x-input-error :messages="$errors->get('thumbnail')" class="mt-2" />
                    </div>

                    {{-- Teacher --}}
                    <div class="mt-4">
                        <x-input-label for="teacher_id" :value="__('Teacher')" />
                        <select name="teacher_id" id="teacher_id"
                            class="py-3 rounded-lg pl-3 w-full border border-slate-300" required>
                            <option value="">Choose Teacher</option>
                            @foreach ($teachers as $teacher)
                                <option value="{{ $teacher->id }}"
                                    {{ old('teacher_id', $course->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user?->name ?? $teacher->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('teacher_id')" class="mt-2" />
                    </div>

                    {{-- Path Trailer --}}
                    <div class="mt-4">
                        <x-input-label for="path_trailer" :value="__('Path Trailer')" />
                        <x-text-input id="path_trailer" type="text" name="path_trailer" class="block mt-1 w-full"
                            :value="old('path_trailer', $course->path_trailer)" required />
                        <x-input-error :messages="$errors->get('path_trailer')" class="mt-2" />
                    </div>

                    {{-- Category --}}
                    <div class="mt-4">
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select name="category_id" id="category_id"
                            class="py-3 rounded-lg pl-3 w-full border border-slate-300">
                            <option value="">Choose Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $course->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    {{-- About --}}
                    <div class="mt-4">
                        <x-input-label for="about" :value="__('About')" />
                        <textarea name="about" id="about" rows="5" class="border border-slate-300 rounded-xl w-full p-3">{{ old('about', $course->about) }}</textarea>
                        <x-input-error :messages="$errors->get('about')" class="mt-2" />
                    </div>

                    <hr class="my-5">

                    {{-- ✅ Keypoints --}}
                    <div class="mt-4">
                        <x-input-label for="course_keypoints" :value="__('Keypoints')" />

                        @php
                            // Untuk halaman "create", tidak ada $course, jadi langsung pakai old() saja
                            $keypoints = old('course_keypoints', []);
                        @endphp

                        <div class="flex flex-col gap-y-3 mt-2">
                            @for ($i = 0; $i < 4; $i++)
                                <input type="text" name="course_keypoints[]" placeholder="Write your copywriting"
                                    value="{{ $keypoints[$i] ?? '' }}"
                                    class="py-3 rounded-lg border border-slate-300" />
                            @endfor
                        </div>

                        <x-input-error :messages="$errors->get('course_keypoints')" class="mt-2" />
                    </div>

                    {{-- Submit Button --}}
                    <div class="flex items-center justify-end mt-6">
                        <button type="submit"
                            class="font-bold py-3 px-6 bg-indigo-700 text-white rounded-full hover:bg-indigo-800 transition">
                            {{ __('Update Course') }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
