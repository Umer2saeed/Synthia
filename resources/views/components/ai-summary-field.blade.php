@props([
    'value'  => '',
    'postId' => null,
])

<div x-data="synthiaAiSummary({
        initialValue: @js((string) $value),
        postId: @js($postId),
        endpoint: @js(route('admin.ai.summarize', [], false)),
     })"
     class="space-y-2">

    <div class="flex items-center justify-between gap-2">
        <label for="ai_summary" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
            AI Summary
            <span class="text-xs font-normal text-gray-400 dark:text-gray-500">(optional — auto-generated if left blank)</span>
        </label>

        <button type="button"
                @click="generate()"
                :disabled="loading"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg
                       bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400
                       border border-indigo-200 dark:border-indigo-800
                       hover:bg-indigo-100 dark:hover:bg-indigo-900/60
                       disabled:opacity-50 disabled:cursor-not-allowed transition-colors">
            <svg x-show="!loading" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
            <svg x-show="loading" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
            </svg>
            <span x-text="loading ? 'Generating…' : (summary.trim() ? '✦ Regenerate with AI' : '✦ Generate with AI')"></span>
        </button>
    </div>

    <textarea id="ai_summary"
              name="ai_summary"
              rows="3"
              maxlength="500"
              x-model="summary"
              placeholder="A short AI-generated or manually written summary..."
              class="w-full rounded-lg border border-gray-300 dark:border-gray-600
                     bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200
                     text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>

    <div class="flex items-center justify-between text-xs text-gray-400 dark:text-gray-500">
        <span>Used on post cards, RSS, SEO meta, and PDF exports.</span>
        <span x-text="`${summary.length} / 500`"></span>
    </div>
</div>

@once
    <script>
        window.synthiaAiSummary = function ({ initialValue = '', postId = null, endpoint }) {
            return {
                summary: initialValue,
                loading: false,

                readTitle() {
                    return document.querySelector('input[name="title"]')?.value?.trim() || '';
                },

                readContent() {
                    if (window.tiptapEditor && typeof window.tiptapEditor.getHTML === 'function') {
                        return window.tiptapEditor.getHTML();
                    }
                    return document.querySelector('[name="content"]')?.value || '';
                },

                async generate() {
                    const title   = this.readTitle();
                    const content = this.readContent();

                    if (!title) {
                        window.toast?.warning('Please enter a post title first.');
                        return;
                    }

                    this.loading = true;
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
                        const res  = await fetch(endpoint, {
                            method: 'POST',
                            headers: {
                                'Content-Type':     'application/json',
                                'Accept':           'application/json',
                                'X-CSRF-TOKEN':     csrf,
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify({ title, content, post_id: postId }),
                        });

                        const data = await res.json();

                        if (res.ok && data.success) {
                            this.summary = data.summary;
                            window.toast?.success('AI summary generated.');
                        } else {
                            window.toast?.error(data.message || 'Could not generate summary.');
                        }
                    } catch (e) {
                        window.toast?.error('Network error while contacting AI.');
                    } finally {
                        this.loading = false;
                    }
                },
            };
        };
    </script>
@endonce
