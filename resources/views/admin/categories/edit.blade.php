<x-app-layout>
    @cannot('manage categories')
        @php abort(403) @endphp
    @endcannot

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Edit Category: {{ $category->name }}</h2>
        <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">{{ now()->format('l, d F Y') }}</p>
    </x-slot>

    <div class="py-8 max-w-2xl mx-auto px-4">
        <div class="bg-white dark:bg-gray-800 shadow rounded-xl border border-gray-200 dark:border-gray-700 p-6">
            @include('admin.categories._form', [
                'category'    => $category,
                'action'      => route('admin.categories.update', $category),
                'method'      => 'PUT',
                'submitLabel' => 'Update Category',
            ])
        </div>
    </div>
</x-app-layout>
