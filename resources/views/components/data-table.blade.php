@props([
    'id',
    'locked'            => ['actions'],
    'defaultHidden'     => [],
    'quickSearch'       => false,
    'searchPlaceholder' => 'Quick filter rows...',
    'emptyMessage'      => 'No matching records found.',
])

@php
    $tableDomId = 'dt-' . \Illuminate\Support\Str::slug($id);
@endphp

<div id="{{ $tableDomId }}"
     x-data="synthiaDataTable({
         id: @js($id),
         domId: @js($tableDomId),
         locked: @js(array_values($locked)),
         defaultHidden: @js(array_values($defaultHidden)),
         quickSearch: @js((bool) $quickSearch),
     })"
     x-init="init()"
     :class="{ 'dt-compact': compact }"
     class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-sm overflow-hidden">

    {{-- Scoped dynamic CSS for instant zero-flicker column visibility & compact density --}}
    <style x-text="dynamicCss"></style>

    {{-- ================= TOP TOOLBAR (Filters + Quick Search + Actions + Columns) ================= --}}
    <div class="p-4 sm:px-5 border-b border-slate-100 dark:border-slate-800 space-y-3">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">

            {{-- Left side: Server-side filters slot and/or instant quick search --}}
            <div class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-2.5 flex-1 min-w-0">
                @isset($filters)
                    {{ $filters }}
                @endisset

                @if($quickSearch)
                    <div class="relative w-full sm:w-64">
                        <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                        <input type="text"
                               x-model="searchQuery"
                               @input="filterRows()"
                               placeholder="{{ $searchPlaceholder }}"
                               class="w-full pl-9 pr-8 py-2 text-sm rounded-xl
                                      border border-slate-300 dark:border-slate-700
                                      bg-white dark:bg-slate-950
                                      text-slate-800 dark:text-slate-200
                                      placeholder-slate-400 dark:placeholder-slate-500
                                      focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <button type="button"
                                x-show="searchQuery.length > 0"
                                x-cloak
                                @click="searchQuery = ''; filterRows();"
                                aria-label="Clear quick search"
                                class="absolute right-2.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                @endif
            </div>

            {{-- Right side: Columns toggle + page actions slot --}}
            <div class="flex flex-wrap items-center gap-2 sm:gap-2.5 shrink-0">

                {{-- Columns Show/Hide & Density Menu --}}
                <div class="relative" @click.outside="colsOpen = false" @keydown.escape.window="colsOpen = false">
                    <button type="button"
                            @click="colsOpen = !colsOpen"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-medium rounded-xl
                                   border border-slate-200 dark:border-slate-700
                                   bg-slate-50 dark:bg-slate-800/80
                                   text-slate-700 dark:text-slate-200
                                   hover:bg-slate-100 dark:hover:bg-slate-800
                                   transition-colors">
                        <svg class="w-4 h-4 text-slate-500 dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M9 4.5v15m6-15v15m-10.875 0h15.75c.621 0 1.125-.504 1.125-1.125V5.625c0-.621-.504-1.125-1.125-1.125H4.125C3.504 4.5 3 5.004 3 5.625v12.75c0 .621.504 1.125 1.125 1.125z"/>
                        </svg>
                        <span>Columns</span>
                        <span x-show="hiddenCount > 0"
                              x-cloak
                              x-text="hiddenCount"
                              class="px-1.5 py-0.5 text-[10px] font-bold rounded-full
                                     bg-indigo-100 dark:bg-indigo-950 text-indigo-700 dark:text-indigo-300"></span>
                    </button>

                    <div x-show="colsOpen"
                         x-cloak
                         x-transition:enter="transition ease-out duration-150"
                         x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-100"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute left-0 lg:left-auto lg:right-0 mt-2 w-60 origin-top-left lg:origin-top-right
                                bg-white dark:bg-slate-900 rounded-2xl
                                border border-slate-200 dark:border-slate-800
                                shadow-xl shadow-slate-900/10 dark:shadow-slate-950/60
                                p-2 z-40">

                        <div class="flex items-center justify-between px-2.5 py-1.5 border-b border-slate-100 dark:border-slate-800 mb-1">
                            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400 dark:text-slate-500">
                                Toggle Columns
                            </span>
                            <button type="button"
                                    @click="resetPreferences()"
                                    class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                                Reset
                            </button>
                        </div>

                        <div class="sidebar-scroll max-h-60 overflow-y-auto space-y-0.5 py-1">
                            <template x-for="col in columns" :key="col.key">
                                <label class="flex items-center gap-2.5 px-2.5 py-1.5 rounded-lg text-xs sm:text-sm transition-colors"
                                       :class="col.locked
                                           ? 'opacity-50 cursor-not-allowed text-slate-400 dark:text-slate-500'
                                           : 'cursor-pointer text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800'">
                                    <input type="checkbox"
                                           :checked="!hiddenKeys.includes(col.key)"
                                           :disabled="col.locked"
                                           @change="toggleColumn(col.key)"
                                           class="rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500">
                                    <span class="flex-1 truncate" x-text="col.label"></span>
                                    <span x-show="col.locked" class="text-[10px] uppercase text-slate-400">Fixed</span>
                                </label>
                            </template>
                        </div>

                        {{-- Density Switch --}}
                        <div class="border-t border-slate-100 dark:border-slate-800 mt-1.5 pt-2 px-2.5 pb-1">
                            <label class="flex items-center justify-between cursor-pointer text-xs font-medium text-slate-600 dark:text-slate-300">
                                <span>Compact rows</span>
                                <input type="checkbox"
                                       :checked="compact"
                                       @change="toggleCompact()"
                                       class="rounded border-slate-300 dark:border-slate-600 text-indigo-600 focus:ring-indigo-500">
                            </label>
                        </div>
                    </div>
                </div>

                @isset($actions)
                    {{ $actions }}
                @endisset
            </div>
        </div>

        {{-- Optional Secondary Bulk Actions Row --}}
        @isset($bulk)
            <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex flex-wrap items-center justify-between gap-3">
                {{ $bulk }}
            </div>
        @endisset
    </div>

    {{-- ================= RESPONSIVE TABLE CONTAINER ================= --}}
    <div class="overflow-x-auto">
        <table x-ref="table" class="w-full text-sm text-left border-collapse">
            <thead class="bg-slate-50/90 dark:bg-slate-950/60
                          text-slate-500 dark:text-slate-400
                          uppercase text-[11px] font-semibold tracking-wider
                          border-b border-slate-200/80 dark:border-slate-800">
            {{ $head }}
            </thead>
            <tbody x-ref="tbody" class="divide-y divide-slate-100 dark:divide-slate-800/80">
            {{ $slot }}
            </tbody>
        </table>
    </div>

    {{-- Empty state for client-side quick search --}}
    @if($quickSearch)
        <div x-show="searchQuery.length > 0 && visibleRowCount === 0"
             x-cloak
             class="px-6 py-10 text-center text-sm text-slate-400 dark:text-slate-500">
            {{ $emptyMessage }}
        </div>
    @endif

    {{-- ================= FOOTER / PAGINATION ================= --}}
    @if(isset($footer) && trim($footer) !== '')
        <div class="px-4 sm:px-5 py-3.5 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-950/30">
            {{ $footer }}
        </div>
    @endif
</div>

@once
    <script>
        window.synthiaDataTable = function ({ id, domId, locked = [], defaultHidden = [], quickSearch = false }) {
            const storageKey = `synthia-dt:${id}`;

            return {
                columns: [],
                hiddenKeys: [],
                compact: false,
                colsOpen: false,
                searchQuery: '',
                visibleRowCount: 0,

                get hiddenCount() {
                    return this.hiddenKeys.length;
                },

                get dynamicCss() {
                    const rules = [];

                    this.columns.forEach(col => {
                        if (this.hiddenKeys.includes(col.key)) {
                            rules.push(
                                `#${domId} thead th:nth-child(${col.index}), ` +
                                `#${domId} tbody td:nth-child(${col.index}):not([colspan]) { display: none !important; }`
                            );
                        }
                    });

                    if (this.compact) {
                        rules.push(
                            `#${domId}.dt-compact tbody td { padding-top: 0.45rem !important; padding-bottom: 0.45rem !important; }`
                        );
                    }

                    return rules.join('\n');
                },

                init() {
                    const table = this.$refs.table;
                    if (!table) return;

                    const ths = table.querySelectorAll('thead tr:first-child th');
                    const discovered = [];

                    ths.forEach((th, idx) => {
                        const explicitKey   = th.dataset.col;
                        const explicitLabel = th.dataset.colLabel;
                        const rawText = (th.textContent || '')
                            .replace(/[↕↑↓▲▼▴▾]/g, '')
                            .replace(/\s+/g, ' ')
                            .trim();

                        // Skip checkbox-only or blank utility columns (always stay visible).
                        if (!explicitKey && !rawText) return;

                        const label = explicitLabel || rawText;
                        const key = (explicitKey || rawText)
                            .toLowerCase()
                            .replace(/[^a-z0-9]+/g, '_')
                            .replace(/^_|_$/g, '');

                        if (!key) return;

                        discovered.push({
                            key,
                            label,
                            index: idx + 1,
                            locked: locked.includes(key) || th.hasAttribute('data-col-locked'),
                        });
                    });

                    this.columns = discovered;
                    this.loadPreferences();

                    if (quickSearch) {
                        this.filterRows();
                    }
                },

                loadPreferences() {
                    const validKeys = this.columns.filter(c => !c.locked).map(c => c.key);

                    try {
                        const saved = JSON.parse(localStorage.getItem(storageKey) || 'null');
                        if (saved && typeof saved === 'object') {
                            this.hiddenKeys = Array.isArray(saved.hidden)
                                ? saved.hidden.filter(k => validKeys.includes(k))
                                : [];
                            this.compact = Boolean(saved.compact);
                            return;
                        }
                    } catch (_) {
                        // Fallback to defaults if storage is corrupt.
                    }

                    this.hiddenKeys = defaultHidden.filter(k => validKeys.includes(k));
                    this.compact = false;
                },

                savePreferences() {
                    try {
                        localStorage.setItem(storageKey, JSON.stringify({
                            hidden: this.hiddenKeys,
                            compact: this.compact,
                        }));
                    } catch (_) {
                        // Ignore storage quota errors.
                    }
                },

                toggleColumn(key) {
                    const col = this.columns.find(c => c.key === key);
                    if (!col || col.locked) return;

                    if (this.hiddenKeys.includes(key)) {
                        this.hiddenKeys = this.hiddenKeys.filter(k => k !== key);
                    } else {
                        this.hiddenKeys = [...this.hiddenKeys, key];
                    }

                    this.savePreferences();
                },

                toggleCompact() {
                    this.compact = !this.compact;
                    this.savePreferences();
                },

                resetPreferences() {
                    const validKeys = this.columns.filter(c => !c.locked).map(c => c.key);
                    this.hiddenKeys = defaultHidden.filter(k => validKeys.includes(k));
                    this.compact = false;
                    this.savePreferences();
                },

                filterRows() {
                    const tbody = this.$refs.tbody;
                    if (!tbody) return;

                    const q = this.searchQuery.trim().toLowerCase();
                    const rows = Array.from(tbody.querySelectorAll('tr'));
                    let visible = 0;

                    rows.forEach(row => {
                        // Keep server-rendered empty state rows untouched when not searching.
                        if (row.querySelector('td[colspan]')) {
                            row.style.display = q ? 'none' : '';
                            return;
                        }

                        const match = !q || (row.textContent || '').toLowerCase().includes(q);
                        row.style.display = match ? '' : 'none';
                        if (match) visible++;
                    });

                    this.visibleRowCount = visible;
                },
            };
        };
    </script>
@endonce
