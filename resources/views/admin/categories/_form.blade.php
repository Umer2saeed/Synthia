@php
    $editing  = isset($category) && $category && $category->exists;
    $hasImage = $editing && $category->image;
    $field    = 'w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400';
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data"
      class="space-y-5" data-saving="Saving category…">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Name <span class="text-red-500">*</span>
        </label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}"
               placeholder="e.g. Technology"
               class="{{ $field }} @error('name') border-red-400 @enderror">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Slug <span class="text-gray-400 dark:text-gray-500 font-normal">(auto-generated if empty)</span>
        </label>
        <input id="slug" type="text" name="slug" value="{{ old('slug', $category->slug ?? '') }}"
               placeholder="e.g. technology"
               class="{{ $field }} font-mono @error('slug') border-red-400 @enderror">
        @error('slug') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description</label>
        <textarea id="description" name="description" rows="4" placeholder="Optional short description..."
                  class="{{ $field }}">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    {{-- Image --}}
    <div>
        <span class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category image</span>

        <div class="flex flex-col sm:flex-row gap-4">
            <div class="relative w-full sm:w-60 aspect-[16/9] shrink-0 rounded-xl overflow-hidden
                        border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-900">
                @if($editing)
                    <x-category-cover :category="$category" id="image-current" class="absolute inset-0 w-full h-full" />
                @else
                    <div id="image-current" class="absolute inset-0 flex items-center justify-center text-xs text-gray-400 dark:text-gray-500">
                        No image yet
                    </div>
                @endif
                <img id="image-preview" alt="Preview" class="absolute inset-0 w-full h-full object-cover hidden">
            </div>

            <div class="flex-1 space-y-2">
                <input type="file" id="category-image" name="image" accept="image/png,image/jpeg,image/webp"
                       class="w-full text-sm text-gray-500 dark:text-gray-400
                              file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium
                              file:bg-indigo-50 dark:file:bg-indigo-950 file:text-indigo-700 dark:file:text-indigo-400
                              hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900 cursor-pointer">
                <p class="text-xs text-gray-400 dark:text-gray-500">
                    JPG, PNG or WebP · max 4 MB · at least 600×300 px. It is cropped to 16:9 and optimized automatically.
                </p>
                @error('image') <p class="text-red-500 text-xs">{{ $message }}</p> @enderror

                @if($hasImage)
                    <label class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400 cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1" id="remove-image"
                               class="rounded border-gray-300 dark:border-gray-600 text-red-500 focus:ring-red-400">
                        Remove the current image
                    </label>
                @endif
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg transition">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('admin.categories.index') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:underline">
            Cancel
        </a>
    </div>
</form>

<script>
    (function () {
        const input   = document.getElementById('category-image');
        const preview = document.getElementById('image-preview');
        const current = document.getElementById('image-current');
        const remove  = document.getElementById('remove-image');

        input.addEventListener('change', function () {
            const file = input.files[0];
            if (!file) return;

            if (!/^image\/(jpeg|png|webp)$/.test(file.type)) {
                toast.warning('Please choose a JPG, PNG or WebP image.');
                input.value = '';
                return;
            }

            if (file.size > 4 * 1024 * 1024) {
                toast.warning('That image is larger than 4 MB. Please choose a smaller one.');
                input.value = '';
                return;
            }

            preview.src = URL.createObjectURL(file);
            preview.classList.remove('hidden');
            current.classList.add('hidden');
            if (remove) remove.checked = false;   // a new image replaces the old one
        });
    })();
</script>
