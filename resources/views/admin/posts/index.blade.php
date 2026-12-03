{{--<x-app-layout>--}}
{{--    <x-slot name="header">--}}
{{--        <div class="flex items-center justify-between flex-wrap gap-3">--}}
{{--            <div>--}}
{{--                <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Posts</h2>--}}
{{--                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">--}}
{{--                    {{ now()->format('l, d F Y') }}--}}
{{--                </p>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </x-slot>--}}

{{--    <div class="py-8 max-w-7xl mx-auto px-4">--}}


{{--        --}}{{-- Filters --}}
{{--        <form method="GET" action="{{ route('admin.posts.index') }}"--}}
{{--              class="mb-5 flex flex-wrap gap-3 items-center">--}}

{{--            <input type="text" name="search" value="{{ request('search') }}"--}}
{{--                   placeholder="Search by title..."--}}
{{--                   class="border border-gray-300 dark:border-gray-600--}}
{{--                          bg-white dark:bg-gray-800--}}
{{--                          text-gray-800 dark:text-gray-200--}}
{{--                          placeholder-gray-400 dark:placeholder-gray-500--}}
{{--                          rounded-lg px-4 py-2 text-sm--}}
{{--                          focus:outline-none focus:ring-2 focus:ring-indigo-400 w-64">--}}

{{--            <select name="status"--}}
{{--                    class="border border-gray-300 dark:border-gray-600--}}
{{--                           bg-white dark:bg-gray-800--}}
{{--                           text-gray-800 dark:text-gray-200--}}
{{--                           rounded-lg px-4 py-2 text-sm--}}
{{--                           focus:outline-none focus:ring-2 focus:ring-indigo-400">--}}
{{--                <option value="">All Statuses</option>--}}
{{--                <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>--}}
{{--                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>--}}
{{--                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>--}}
{{--            </select>--}}

{{--            <button type="submit"--}}
{{--                    class="px-4 py-2 bg-gray-700 dark:bg-gray-600--}}
{{--                           hover:bg-gray-800 dark:hover:bg-gray-500--}}
{{--                           text-white text-sm rounded-lg transition">--}}
{{--                Filter--}}
{{--            </button>--}}

{{--            @if(request('search') || request('status'))--}}
{{--                <a href="{{ route('admin.posts.index') }}"--}}
{{--                   class="text-sm text-red-500 dark:text-red-400 hover:underline">Clear</a>--}}
{{--            @endif--}}
{{--        </form>--}}

{{--        --}}{{-- Top bar: Trash link + Bulk actions + New Post --}}
{{--        <div class="flex items-center justify-between mb-3 flex-wrap gap-3">--}}

{{--            --}}{{-- Bulk action form — wraps the entire table --}}
{{--            <form id="bulk-form"--}}
{{--                  action="{{ route('admin.posts.bulk') }}"--}}
{{--                  method="POST"--}}
{{--                  class="flex items-center gap-3">--}}
{{--                @csrf--}}

{{--                <select name="action"--}}
{{--                        id="bulk-action-select"--}}
{{--                        class="border border-gray-300 dark:border-gray-600--}}
{{--                               bg-white dark:bg-gray-800--}}
{{--                               text-gray-800 dark:text-gray-200--}}
{{--                               rounded-lg px-3 py-2 text-sm--}}
{{--                               focus:outline-none focus:ring-2 focus:ring-indigo-400">--}}
{{--                    <option value="">Bulk Actions</option>--}}
{{--                    @can('publish posts')--}}
{{--                        <option value="publish">Publish Selected</option>--}}
{{--                        <option value="draft">Set to Draft</option>--}}
{{--                    @endcan--}}
{{--                    @can('delete own posts')--}}
{{--                        <option value="trash">Move to Trash</option>--}}
{{--                    @endcan--}}
{{--                    @can('delete all posts')--}}
{{--                        <option value="delete">Delete Permanently</option>--}}
{{--                    @endcan--}}
{{--                </select>--}}

{{--                <button type="button"--}}
{{--                        id="bulk-apply-btn"--}}
{{--                        class="px-4 py-2 bg-gray-700 dark:bg-gray-600--}}
{{--                               hover:bg-gray-800 dark:hover:bg-gray-500--}}
{{--                               text-white text-sm rounded-lg transition">--}}
{{--                    Apply--}}
{{--                </button>--}}

{{--                <span id="selected-count"--}}
{{--                      class="text-xs text-gray-400 dark:text-gray-500">--}}
{{--                    0 selected--}}
{{--                </span>--}}
{{--            </form>--}}

{{--            <div class="flex items-center gap-3">--}}

{{--                @php--}}
{{--                    $trashedCount = auth()->user()->can('delete all posts')--}}
{{--                        ? \App\Models\Post::onlyTrashed()->count()--}}
{{--                        : \App\Models\Post::onlyTrashed()->where('user_id', auth()->id())->count();--}}
{{--                @endphp--}}

{{--                @if($trashedCount > 0)--}}
{{--                    <a href="{{ route('admin.posts.trash') }}"--}}
{{--                       class="flex items-center gap-1.5 px-3 py-2 text-sm--}}
{{--                              text-red-600 dark:text-red-400--}}
{{--                              bg-red-50 dark:bg-red-950--}}
{{--                              border border-red-200 dark:border-red-800--}}
{{--                              rounded-lg hover:bg-red-100 dark:hover:bg-red-900--}}
{{--                              transition-colors">--}}
{{--                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>--}}
{{--                        </svg>--}}
{{--                        Trash ({{ $trashedCount }})--}}
{{--                    </a>--}}
{{--                @else--}}
{{--                    <a href="{{ route('admin.posts.trash') }}"--}}
{{--                       class="flex items-center gap-1.5 px-3 py-2 text-sm--}}
{{--                              text-gray-500 dark:text-gray-400--}}
{{--                              bg-gray-50 dark:bg-gray-800--}}
{{--                              border border-gray-200 dark:border-gray-700--}}
{{--                              rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700--}}
{{--                              transition-colors">--}}
{{--                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"--}}
{{--                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>--}}
{{--                        </svg>--}}
{{--                        Trash--}}
{{--                    </a>--}}
{{--                @endif--}}

{{--                @can('create posts')--}}
{{--                    <a href="{{ route('admin.posts.create') }}"--}}
{{--                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700--}}
{{--                              text-white text-sm rounded-lg transition">--}}
{{--                        + New Post--}}
{{--                    </a>--}}
{{--                @endcan--}}
{{--            </div>--}}
{{--        </div>--}}

{{--        --}}{{-- Posts Table --}}
{{--        <div class="bg-white dark:bg-gray-800--}}
{{--                    shadow rounded-xl overflow-hidden--}}
{{--                    border border-gray-200 dark:border-gray-700">--}}
{{--            <table class="w-full text-sm text-left">--}}
{{--                <thead class="bg-gray-50 dark:bg-gray-900--}}
{{--                              text-gray-500 dark:text-gray-400--}}
{{--                              uppercase text-xs tracking-wider">--}}
{{--                <tr>--}}
{{--                    --}}{{-- Select All checkbox --}}
{{--                    <th class="px-4 py-4 w-10">--}}
{{--                        <input type="checkbox"--}}
{{--                               id="select-all"--}}
{{--                               class="rounded border-gray-300 dark:border-gray-600--}}
{{--                                          text-indigo-600 focus:ring-indigo-400">--}}
{{--                    </th>--}}
{{--                    <th class="px-3 py-2">Cover</th>--}}
{{--                    <th class="px-3 py-2">Title</th>--}}
{{--                    <th class="px-3 py-2">Category</th>--}}
{{--                    <th class="px-3 py-2">Status</th>--}}
{{--                    <th class="px-3 py-2">Featured</th>--}}
{{--                    <th class="px-3 py-2">Views</th>--}}
{{--                    <th class="px-3 py-2">Author</th>--}}
{{--                    <th class="px-3 py-2">Created</th>--}}
{{--                    <th class="px-3 py-2 text-right">Actions</th>--}}
{{--                </tr>--}}
{{--                </thead>--}}
{{--                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">--}}
{{--                @forelse($posts as $post)--}}
{{--                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition align-middle">--}}

{{--                        --}}{{-- Row checkbox --}}
{{--                        <td class="px-3 py-2">--}}
{{--                            <input type="checkbox"--}}
{{--                                   name="post_ids[]"--}}
{{--                                   value="{{ $post->id }}"--}}
{{--                                   form="bulk-form"--}}
{{--                                   class="post-checkbox rounded border-gray-300 dark:border-gray-600--}}
{{--                                              text-indigo-600 focus:ring-indigo-400">--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2">--}}
{{--                            <img src="{{ $post->cover_image_url }}"--}}
{{--                                 alt="{{ $post->title }}"--}}
{{--                                 data-single-lightbox="{{ $post->cover_image_url }}"--}}
{{--                                 data-single-lightbox-name="{{ $post->title }}"--}}
{{--                                 class="w-12 h-12 object-cover rounded-lg--}}
{{--                                    border border-gray-200 dark:border-gray-700--}}
{{--                                    cursor-pointer hover:opacity-80 transition-opacity">--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2">--}}
{{--                            <div class="font-medium text-gray-800 dark:text-gray-200">--}}
{{--                                {{ Str::limit($post->title, 45) }}--}}
{{--                            </div>--}}
{{--                            <div class="text-xs text-gray-400 dark:text-gray-500 font-mono">--}}
{{--                                {{ $post->slug }}--}}
{{--                            </div>--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2 text-gray-600 dark:text-gray-400">--}}
{{--                            {{ $post->category->name ?? '—' }}--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2">--}}
{{--                            @php--}}
{{--                                $badgeColor = match($post->status) {--}}
{{--                                    'published' => 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-400',--}}
{{--                                    'scheduled' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-400',--}}
{{--                                    default     => 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400',--}}
{{--                                };--}}
{{--                            @endphp--}}
{{--                            <div>--}}
{{--                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badgeColor }}">--}}
{{--                                        {{ ucfirst($post->status) }}--}}
{{--                                    </span>--}}
{{--                                @if($post->status === 'scheduled' && $post->published_at)--}}
{{--                                    <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">--}}
{{--                                        🕐 {{ $post->published_at->format('d M H:i') }}--}}
{{--                                    </p>--}}
{{--                                @endif--}}
{{--                            </div>--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2">--}}
{{--                            @if($post->is_featured)--}}
{{--                                <span class="text-yellow-500 text-lg">★</span>--}}
{{--                            @else--}}
{{--                                <span class="text-gray-300 dark:text-gray-600 text-lg">☆</span>--}}
{{--                            @endif--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2 text-gray-600 dark:text-gray-400 text-xs">--}}
{{--                            {{ $post->formatted_views }}--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2 text-gray-600 dark:text-gray-400">--}}
{{--                            {{ $post->user->name ?? '—' }}--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2 text-gray-400 dark:text-gray-500 text-xs">--}}
{{--                            {{ $post->created_at->format('d M Y') }}--}}
{{--                        </td>--}}

{{--                        <td class="px-3 py-2 text-right space-x-1 whitespace-nowrap">--}}
{{--                            <a href="{{ route('admin.posts.show', $post) }}"--}}
{{--                               class="text-gray-500 dark:text-gray-400--}}
{{--                                          hover:text-gray-800 dark:hover:text-white--}}
{{--                                          text-xs font-medium">--}}
{{--                                View--}}
{{--                            </a>--}}

{{--                            @if(auth()->user()->can('edit all posts') ||--}}
{{--                               (auth()->user()->can('edit own posts') && $post->user_id === auth()->id()))--}}
{{--                                <a href="{{ route('admin.posts.edit', $post) }}"--}}
{{--                                   class="text-indigo-600 dark:text-indigo-400--}}
{{--                                              hover:underline text-xs font-medium">--}}
{{--                                    Edit--}}
{{--                                </a>--}}
{{--                            @endif--}}

{{--                            @if(auth()->user()->can('delete all posts') ||--}}
{{--                               (auth()->user()->can('delete own posts') && $post->user_id === auth()->id()))--}}
{{--                                <form action="{{ route('admin.posts.destroy', $post) }}"--}}
{{--                                      method="POST" class="inline"--}}
{{--                                      onsubmit="return confirm('Move this post to trash?')">--}}
{{--                                    @csrf--}}
{{--                                    @method('DELETE')--}}
{{--                                    <button type="submit"--}}
{{--                                            class="text-red-500 dark:text-red-400--}}
{{--                                                       hover:underline text-xs font-medium">--}}
{{--                                        Trash--}}
{{--                                    </button>--}}
{{--                                </form>--}}
{{--                            @endif--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                @empty--}}
{{--                    <tr>--}}
{{--                        <td colspan="10"--}}
{{--                            class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">--}}
{{--                            No posts found.--}}
{{--                            <a href="{{ route('admin.posts.create') }}"--}}
{{--                               class="text-indigo-600 dark:text-indigo-400 hover:underline">--}}
{{--                                Create one--}}
{{--                            </a>.--}}
{{--                        </td>--}}
{{--                    </tr>--}}
{{--                @endforelse--}}
{{--                </tbody>--}}
{{--            </table>--}}
{{--        </div>--}}

{{--        <div class="mt-5">--}}
{{--            {{ $posts->links() }}--}}
{{--        </div>--}}

{{--    </div>--}}

{{--    --}}{{-- Single-image lightbox (no navigation, used for post cover thumbnails) --}}
{{--    <div id="single-lightbox"--}}
{{--         class="hidden fixed inset-0 z-50 flex items-center justify-center--}}
{{--            bg-black/85 backdrop-blur-sm cursor-pointer"--}}
{{--         onclick="document.getElementById('single-lightbox').classList.add('hidden');--}}
{{--              document.body.style.overflow='';">--}}

{{--        <button type="button"--}}
{{--                class="absolute top-4 right-4 w-10 h-10 rounded-full--}}
{{--                   bg-white/10 hover:bg-white/20--}}
{{--                   flex items-center justify-center transition">--}}
{{--            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                <path stroke-linecap="round" stroke-linejoin="round"--}}
{{--                      stroke-width="2" d="M6 18L18 6M6 6l12 12"/>--}}
{{--            </svg>--}}
{{--        </button>--}}

{{--        <img id="single-lb-img" src="" alt=""--}}
{{--             class="max-w-[80vw] max-h-[80vh] rounded-2xl shadow-2xl object-contain"--}}
{{--             onclick="event.stopPropagation()">--}}

{{--        <p id="single-lb-caption"--}}
{{--           class="absolute bottom-6 left-1/2 -translate-x-1/2--}}
{{--              text-white text-sm bg-black/40 rounded-lg px-4 py-2 text-center max-w-md">--}}
{{--        </p>--}}
{{--    </div>--}}

{{--    <script>--}}
{{--        document.addEventListener('DOMContentLoaded', function () {--}}
{{--            const lb      = document.getElementById('single-lightbox');--}}
{{--            const lbImg   = document.getElementById('single-lb-img');--}}
{{--            const lbCap   = document.getElementById('single-lb-caption');--}}

{{--            document.querySelectorAll('[data-single-lightbox]').forEach(function (img) {--}}
{{--                img.addEventListener('click', function () {--}}
{{--                    lbImg.src            = this.dataset.singleLightbox;--}}
{{--                    lbImg.alt            = this.dataset.singleLightboxName;--}}
{{--                    lbCap.textContent    = this.dataset.singleLightboxName;--}}
{{--                    lb.classList.remove('hidden');--}}
{{--                    document.body.style.overflow = 'hidden';--}}
{{--                });--}}
{{--            });--}}

{{--            document.addEventListener('keydown', function (e) {--}}
{{--                if (e.key === 'Escape' && !lb.classList.contains('hidden')) {--}}
{{--                    lb.classList.add('hidden');--}}
{{--                    document.body.style.overflow = '';--}}
{{--                }--}}
{{--            });--}}
{{--        });--}}
{{--    </script>--}}

{{--    <script>--}}
{{--        /*--}}
{{--        |----------------------------------------------------------------------------}}
{{--        | Bulk Post Actions JavaScript--}}
{{--        |----------------------------------------------------------------------------}}
{{--        */--}}
{{--        document.addEventListener('DOMContentLoaded', function () {--}}

{{--            const selectAll     = document.getElementById('select-all');--}}
{{--            const checkboxes    = document.querySelectorAll('.post-checkbox');--}}
{{--            const selectedCount = document.getElementById('selected-count');--}}
{{--            const applyBtn      = document.getElementById('bulk-apply-btn');--}}
{{--            const actionSelect  = document.getElementById('bulk-action-select');--}}
{{--            const bulkForm      = document.getElementById('bulk-form');--}}

{{--            /*--}}
{{--            | Update the "X selected" counter when any checkbox changes--}}
{{--            */--}}
{{--            function updateCount() {--}}
{{--                const checked = document.querySelectorAll('.post-checkbox:checked').length;--}}
{{--                selectedCount.textContent = checked + ' selected';--}}
{{--            }--}}

{{--            /*--}}
{{--            | Select All checkbox — checks/unchecks all row checkboxes--}}
{{--            */--}}
{{--            selectAll.addEventListener('change', function () {--}}
{{--                checkboxes.forEach(cb => cb.checked = this.checked);--}}
{{--                updateCount();--}}
{{--            });--}}

{{--            /*--}}
{{--            | Individual checkbox — update count and sync select-all state--}}
{{--            */--}}
{{--            checkboxes.forEach(function (cb) {--}}
{{--                cb.addEventListener('change', function () {--}}
{{--                    updateCount();--}}

{{--                    /*--}}
{{--                    | If all are checked, check the select-all box.--}}
{{--                    | If any is unchecked, uncheck the select-all box.--}}
{{--                    */--}}
{{--                    const allChecked = document.querySelectorAll('.post-checkbox:checked').length === checkboxes.length;--}}
{{--                    selectAll.checked = allChecked;--}}
{{--                });--}}
{{--            });--}}

{{--            /*--}}
{{--            | Apply button — validate then submit with confirmation for destructive actions--}}
{{--            */--}}
{{--            applyBtn.addEventListener('click', function () {--}}
{{--                const action  = actionSelect.value;--}}
{{--                const checked = document.querySelectorAll('.post-checkbox:checked').length;--}}

{{--                if (!action) {--}}
{{--                    toast.warning('Please select an action from the dropdown.');--}}
{{--                    return;--}}
{{--                }--}}

{{--                if (checked === 0) {--}}
{{--                    toast.warning('Please select at least one post.');--}}
{{--                    return;--}}
{{--                }--}}

{{--                /*--}}
{{--                | Require confirmation for destructive actions.--}}
{{--                */--}}
{{--                if (action === 'trash' || action === 'delete') {--}}
{{--                    const word    = action === 'delete' ? 'permanently delete' : 'move to trash';--}}
{{--                    const plural  = checked === 1 ? 'post' : 'posts';--}}
{{--                    const confirm = window.confirm(--}}
{{--                        `Are you sure you want to ${word} ${checked} ${plural}?\n\n` +--}}
{{--                        (action === 'delete' ? 'This action CANNOT be undone.' : 'They can be restored from trash.')--}}
{{--                    );--}}
{{--                    if (!confirm) return;--}}
{{--                }--}}

{{--                bulkForm.submit();--}}
{{--            });--}}

{{--        });--}}
{{--    </script>--}}


{{--</x-app-layout>--}}


<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Posts</h2>
                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                    {{ now()->format('l, d F Y') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto px-4">

        {{-- Filters (the current sort is kept when you filter) --}}
        <form method="GET" action="{{ route('admin.posts.index') }}"
              class="mb-5 flex flex-wrap gap-3 items-center">

            @if(request('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                <input type="hidden" name="dir"  value="{{ request('dir') }}">
            @endif

            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by title..."
                   class="border border-gray-300 dark:border-gray-600
                          bg-white dark:bg-gray-800
                          text-gray-800 dark:text-gray-200
                          placeholder-gray-400 dark:placeholder-gray-500
                          rounded-lg px-4 py-2 text-sm
                          focus:outline-none focus:ring-2 focus:ring-indigo-400 w-64">

            <select name="status"
                    class="border border-gray-300 dark:border-gray-600
                           bg-white dark:bg-gray-800
                           text-gray-800 dark:text-gray-200
                           rounded-lg px-4 py-2 text-sm
                           focus:outline-none focus:ring-2 focus:ring-indigo-400">
                <option value="">All Statuses</option>
                <option value="draft"     {{ request('status') === 'draft'     ? 'selected' : '' }}>Draft</option>
                <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
                <option value="scheduled" {{ request('status') === 'scheduled' ? 'selected' : '' }}>Scheduled</option>
            </select>

            <button type="submit"
                    class="px-4 py-2 bg-gray-700 dark:bg-gray-600
                           hover:bg-gray-800 dark:hover:bg-gray-500
                           text-white text-sm rounded-lg transition">
                Filter
            </button>

            @if(request('search') || request('status') || request('sort'))
                <a href="{{ route('admin.posts.index') }}"
                   class="text-sm text-red-500 dark:text-red-400 hover:underline">Clear</a>
            @endif
        </form>

        {{-- Top bar: Bulk actions + Trash + New Post --}}
        <div class="flex items-center justify-between mb-3 flex-wrap gap-3">

            <form id="bulk-form"
                  action="{{ route('admin.posts.bulk') }}"
                  method="POST"
                  data-no-spinner
                  class="flex items-center gap-3">
                @csrf

                <select name="action"
                        id="bulk-action-select"
                        class="border border-gray-300 dark:border-gray-600
                               bg-white dark:bg-gray-800
                               text-gray-800 dark:text-gray-200
                               rounded-lg px-3 py-2 text-sm
                               focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    <option value="">Bulk Actions</option>
                    @can('publish posts')
                        <option value="publish">Publish Selected</option>
                        <option value="draft">Set to Draft</option>
                    @endcan
                    @can('delete own posts')
                        <option value="trash">Move to Trash</option>
                    @endcan
                    @can('delete all posts')
                        <option value="delete">Delete Permanently</option>
                    @endcan
                </select>

                <button type="button"
                        id="bulk-apply-btn"
                        class="px-4 py-2 bg-gray-700 dark:bg-gray-600
                               hover:bg-gray-800 dark:hover:bg-gray-500
                               text-white text-sm rounded-lg transition">
                    Apply
                </button>

                <span id="selected-count"
                      class="text-xs text-gray-400 dark:text-gray-500">
                    0 selected
                </span>
            </form>

            <div class="flex items-center gap-3">

                @php
                    $trashedCount = auth()->user()->can('delete all posts')
                        ? \App\Models\Post::onlyTrashed()->count()
                        : \App\Models\Post::onlyTrashed()->where('user_id', auth()->id())->count();
                @endphp

                <a href="{{ route('admin.posts.trash') }}"
                   class="flex items-center gap-1.5 px-3 py-2 text-sm rounded-lg border transition-colors
                          {{ $trashedCount > 0
                              ? 'text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950 border-red-200 dark:border-red-800 hover:bg-red-100 dark:hover:bg-red-900'
                              : 'text-gray-500 dark:text-gray-400 bg-gray-50 dark:bg-gray-800 border-gray-200 dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    Trash{{ $trashedCount > 0 ? " ({$trashedCount})" : '' }}
                </a>

                @can('create posts')
                    <a href="{{ route('admin.posts.create') }}"
                       class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700
                              text-white text-sm rounded-lg transition">
                        + New Post
                    </a>
                @endcan
            </div>
        </div>

        {{-- Posts Table --}}
        <div class="bg-white dark:bg-gray-800
                    shadow rounded-xl overflow-hidden
                    border border-gray-200 dark:border-gray-700">
            <table class="w-full text-sm text-left">
                <thead class="bg-gray-50 dark:bg-gray-900
                              text-gray-500 dark:text-gray-400
                              uppercase text-xs tracking-wider">
                <tr>
                    <th class="px-4 py-4 w-10">
                        <input type="checkbox"
                               id="select-all"
                               class="rounded border-gray-300 dark:border-gray-600
                                          text-indigo-600 focus:ring-indigo-400">
                    </th>
                    <th class="px-5 py-4">Cover</th>

                    {{-- Click a heading to sort. Click again to reverse. --}}
                    <x-sort-th column="title"      label="Title"    route="admin.posts.index" default-sort="created_at" first="asc" />
                    <x-sort-th column="category"   label="Category" route="admin.posts.index" default-sort="created_at" first="asc" />

                    <th class="px-5 py-4">Status</th>
                    <th class="px-5 py-4">Featured</th>

                    <x-sort-th column="views"      label="Views"    route="admin.posts.index" default-sort="created_at" first="desc" />

                    <th class="px-5 py-4">Author</th>

                    <x-sort-th column="created_at" label="Created"  route="admin.posts.index" default-sort="created_at" first="desc" />

                    <th class="px-5 py-4 text-right">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                @forelse($posts as $post)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition align-middle">

                        <td class="px-4 py-3">
                            <input type="checkbox"
                                   name="post_ids[]"
                                   value="{{ $post->id }}"
                                   form="bulk-form"
                                   class="post-checkbox rounded border-gray-300 dark:border-gray-600
                                              text-indigo-600 focus:ring-indigo-400">
                        </td>

                        {{-- Cover thumbnail: click to preview (posts without a cover show the default image) --}}
                        <td class="px-5 py-3">
                            @php $hasCover = (bool) $post->cover_image; @endphp
                            <img src="{{ $post->cover_image_url }}"
                                 alt="{{ $post->title }}"
                                 @if($hasCover)
                                     data-single-lightbox="{{ $post->cover_image_url }}"
                                 data-single-lightbox-name="{{ $post->title }}"
                                 @endif
                                 onerror="this.onerror=null; this.removeAttribute('data-single-lightbox'); this.src='{{ asset('images/default-cover.svg') }}';"
                                 class="w-12 h-12 object-cover rounded-lg
                                            border border-gray-200 dark:border-gray-700
                                            {{ $hasCover ? 'cursor-zoom-in hover:opacity-80 transition-opacity' : '' }}">
                        </td>

                        {{-- Title: opens the admin detail page. The arrow opens the public page. --}}
                        <td class="px-5 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.posts.show', $post) }}"
                                   title="{{ $post->title }}"
                                   class="font-medium text-gray-800 dark:text-gray-200
                                              hover:text-indigo-600 dark:hover:text-indigo-400 hover:underline">
                                    {{ Str::limit($post->title, 45) }}
                                </a>

                                @if($post->status === 'published')
                                    <a href="{{ route('blog.post', $post->slug) }}"
                                       target="_blank" rel="noopener"
                                       title="View on website"
                                       class="text-gray-300 dark:text-gray-600 hover:text-indigo-500 dark:hover:text-indigo-400 transition-colors">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>
                            <div class="text-xs text-gray-400 dark:text-gray-500 font-mono">
                                {{ $post->slug }}
                            </div>
                        </td>

                        <td class="px-5 py-3 text-gray-600 dark:text-gray-400">
                            {{ $post->category->name ?? '—' }}
                        </td>

                        <td class="px-5 py-3">
                            @php
                                $badgeColor = match($post->status) {
                                    'published' => 'bg-green-100 dark:bg-green-900 text-green-700 dark:text-green-400',
                                    'scheduled' => 'bg-yellow-100 dark:bg-yellow-900 text-yellow-700 dark:text-yellow-400',
                                    default     => 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-400',
                                };
                            @endphp
                            <div>
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badgeColor }}">
                                        {{ ucfirst($post->status) }}
                                    </span>
                                @if($post->status === 'scheduled' && $post->published_at)
                                    <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1">
                                        🕐 {{ $post->published_at->format('d M H:i') }}
                                    </p>
                                @endif
                            </div>
                        </td>

                        <td class="px-5 py-3">
                            @if($post->is_featured)
                                <span class="text-yellow-500 text-lg">★</span>
                            @else
                                <span class="text-gray-300 dark:text-gray-600 text-lg">☆</span>
                            @endif
                        </td>

                        <td class="px-5 py-3 text-gray-600 dark:text-gray-400 text-xs">
                            {{ $post->formatted_views }}
                        </td>

                        <td class="px-5 py-3 text-gray-600 dark:text-gray-400">
                            {{ $post->user->name ?? '—' }}
                        </td>

                        <td class="px-5 py-3 text-gray-400 dark:text-gray-500 text-xs">
                            {{ $post->created_at->format('d M Y') }}
                        </td>

                        <td class="px-5 py-3 text-right space-x-2 whitespace-nowrap">
                            <a href="{{ route('admin.posts.show', $post) }}"
                               class="text-gray-500 dark:text-gray-400
                                          hover:text-gray-800 dark:hover:text-white
                                          text-xs font-medium">
                                View
                            </a>

                            @if(auth()->user()->can('edit all posts') ||
                               (auth()->user()->can('edit own posts') && $post->user_id === auth()->id()))
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="text-indigo-600 dark:text-indigo-400
                                              hover:underline text-xs font-medium">
                                    Edit
                                </a>
                            @endif

                            @if(auth()->user()->can('delete all posts') ||
                               (auth()->user()->can('delete own posts') && $post->user_id === auth()->id()))
                                <form action="{{ route('admin.posts.destroy', $post) }}"
                                      method="POST" class="inline"
                                      data-saving="Moving to trash…"
                                      onsubmit="return confirm('Move this post to trash?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-500 dark:text-red-400
                                                       hover:underline text-xs font-medium">
                                        Trash
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10"
                            class="px-6 py-12 text-center text-gray-400 dark:text-gray-500">
                            No posts found.
                            <a href="{{ route('admin.posts.create') }}"
                               class="text-indigo-600 dark:text-indigo-400 hover:underline">
                                Create one
                            </a>.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-5">
            {{ $posts->links() }}
        </div>

    </div>

    {{-- ========================================================
         Animated image preview (lightbox)
         Zooms out of the thumbnail, fades the background in,
         and flies back into the thumbnail when closed.
    ======================================================== --}}
    <div id="single-lightbox" class="lb" aria-hidden="true" role="dialog" aria-label="Image preview">
        <button type="button" class="lb-close" id="single-lb-close" aria-label="Close preview">
            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round">
                <path d="M6 6l12 12M18 6L6 18"/>
            </svg>
        </button>
        <figure class="lb-figure" id="single-lb-figure">
            <img id="single-lb-img" src="" alt="">
            <figcaption id="single-lb-caption"></figcaption>
        </figure>
    </div>

    <style>
        .lb { position: fixed; inset: 0; z-index: 70; display: flex; align-items: center; justify-content: center;
            background: rgba(3,7,18,.82); -webkit-backdrop-filter: blur(6px); backdrop-filter: blur(6px);
            opacity: 0; visibility: hidden; pointer-events: none; transition: opacity .25s ease; cursor: zoom-out; }
        .lb.is-visible { visibility: visible; pointer-events: auto; }
        .lb.is-open { opacity: 1; }
        .lb-figure { margin: 0; max-width: 88vw; opacity: 0; will-change: transform;
            transition: transform .34s cubic-bezier(.2,.8,.2,1), opacity .25s ease; }
        .lb.is-open .lb-figure { opacity: 1; }
        .lb-figure img { display: block; max-width: 88vw; max-height: 78vh; object-fit: contain; border-radius: 16px;
            background: #111827; box-shadow: 0 30px 70px -10px rgba(0,0,0,.6); cursor: default; }
        .lb-figure figcaption { margin-top: 12px; text-align: center; color: #f3f4f6; font-size: 13.5px;
            text-shadow: 0 1px 8px rgba(0,0,0,.6); }
        .lb-close { position: absolute; top: 18px; right: 18px; width: 40px; height: 40px; border: 0; border-radius: 9999px;
            display: grid; place-items: center; background: rgba(255,255,255,.12); color: #fff; cursor: pointer;
            transition: background .15s, transform .25s; }
        .lb-close:hover { background: rgba(255,255,255,.24); transform: rotate(90deg); }
        @media (prefers-reduced-motion: reduce) { .lb, .lb-figure, .lb-close { transition-duration: .01ms !important; } }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            /* ───────────── Bulk post actions ───────────── */
            const selectAll     = document.getElementById('select-all');
            const checkboxes    = document.querySelectorAll('.post-checkbox');
            const selectedCount = document.getElementById('selected-count');
            const applyBtn      = document.getElementById('bulk-apply-btn');
            const actionSelect  = document.getElementById('bulk-action-select');
            const bulkForm      = document.getElementById('bulk-form');

            function updateCount() {
                const checked = document.querySelectorAll('.post-checkbox:checked').length;
                selectedCount.textContent = checked + ' selected';
                selectAll.checked = checked > 0 && checked === checkboxes.length;
            }

            selectAll.addEventListener('change', function () {
                checkboxes.forEach(cb => cb.checked = this.checked);
                updateCount();
            });

            checkboxes.forEach(cb => cb.addEventListener('change', updateCount));

            applyBtn.addEventListener('click', function () {
                const action  = actionSelect.value;
                const checked = document.querySelectorAll('.post-checkbox:checked').length;

                if (!action) {
                    toast.warning('Please select an action from the dropdown.');
                    return;
                }

                if (checked === 0) {
                    toast.warning('Please select at least one post.');
                    return;
                }

                if (action === 'trash' || action === 'delete') {
                    const word   = action === 'delete' ? 'permanently delete' : 'move to trash';
                    const plural = checked === 1 ? 'post' : 'posts';

                    if (!confirm(`Are you sure you want to ${word} ${checked} ${plural}?`)) return;
                }

                toast.loading('Applying action…');
                bulkForm.submit();
            });

            /* ───────────── Animated image preview ───────────── */
            const lb       = document.getElementById('single-lightbox');
            const figure   = document.getElementById('single-lb-figure');
            const img      = document.getElementById('single-lb-img');
            const caption  = document.getElementById('single-lb-caption');
            const closeBtn = document.getElementById('single-lb-close');
            let thumb = null, closing = false;

            // Transform that places the big picture exactly over the small thumbnail.
            function overThumb(el) {
                const t = el.getBoundingClientRect();
                const f = figure.getBoundingClientRect();
                const s = Math.min(Math.max(t.width / f.width, 0.05), 1);
                const x = (t.left + t.width / 2)  - (f.left + f.width / 2);
                const y = (t.top  + t.height / 2) - (f.top  + f.height / 2);
                return `translate(${x}px, ${y}px) scale(${s})`;
            }

            function openPreview(el) {
                if (closing) return;
                thumb = el;
                img.alt             = el.dataset.singleLightboxName || '';
                caption.textContent = el.dataset.singleLightboxName || '';
                document.body.style.overflow = 'hidden';
                lb.classList.add('is-visible');
                lb.setAttribute('aria-hidden', 'false');

                const play = function () {
                    figure.style.transition = 'none';
                    figure.style.transform  = overThumb(el);      // start on top of the thumbnail
                    void figure.offsetWidth;                      // apply that start position
                    figure.style.transition = '';
                    lb.classList.add('is-open');                  // fade the background in
                    figure.style.transform  = '';                 // glide to the centre
                };

                img.onload = play;
                img.src = el.dataset.singleLightbox;
                if (img.complete && img.naturalWidth) { img.onload = null; play(); }
            }

            function closePreview() {
                if (closing || !lb.classList.contains('is-open')) return;
                closing = true;
                lb.classList.remove('is-open');
                if (thumb && document.body.contains(thumb)) figure.style.transform = overThumb(thumb);

                setTimeout(function () {
                    lb.classList.remove('is-visible');
                    lb.setAttribute('aria-hidden', 'true');
                    figure.style.transform = '';
                    document.body.style.overflow = '';
                    closing = false;
                }, 300);
            }

            document.addEventListener('click', function (e) {
                const el = e.target.closest('[data-single-lightbox]');
                if (el) { e.preventDefault(); openPreview(el); }
            });
            lb.addEventListener('click', function (e) { if (!e.target.closest('#single-lb-img')) closePreview(); });
            closeBtn.addEventListener('click', function (e) { e.stopPropagation(); closePreview(); });
            document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePreview(); });
        });
    </script>
</x-app-layout>
