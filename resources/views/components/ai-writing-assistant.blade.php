<div x-data="synthiaAiAssistant({
        endpoints: {
            outline: @js(route('admin.ai.outline', [], false)),
            rewrite: @js(route('admin.ai.rewrite', [], false)),
            titles:  @js(route('admin.ai.suggest-titles', [], false)),
            tags:    @js(route('admin.ai.suggest-tags', [], false)),
        }
     })"
     class="mb-3 rounded-xl border border-indigo-200/80 dark:border-indigo-900/70
            bg-indigo-50/40 dark:bg-indigo-950/25 overflow-hidden">

    {{-- Top Toggle Bar --}}
    <div class="flex items-center justify-between gap-2 px-3.5 py-2.5">
        <button type="button"
                @click="open = !open; if (open && tab === 'rewrite') captureSelection();"
                class="flex items-center gap-2 text-xs font-semibold text-indigo-700 dark:text-indigo-300
                       hover:text-indigo-800 dark:hover:text-indigo-200 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
            <span>AI Writing Assistant</span>
            <span class="text-[11px] font-normal text-indigo-500/80 dark:text-indigo-400/80 hidden sm:inline">
                (Outline · Rewrite · SEO Titles · Tags)
            </span>
        </button>

        <div class="flex items-center gap-2">
            <span x-show="remaining !== null"
                  x-cloak
                  x-text="`${remaining} left today`"
                  class="text-[11px] px-2 py-0.5 rounded-full bg-indigo-100 dark:bg-indigo-900/60
                         text-indigo-700 dark:text-indigo-300 font-medium"></span>

            <button type="button"
                    @click="open = !open; if (open && tab === 'rewrite') captureSelection();"
                    class="text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline">
                <span x-text="open ? 'Hide' : 'Open'"></span>
            </button>
        </div>
    </div>

    {{-- Expandable Assistant Body --}}
    <div x-show="open"
         x-cloak
         x-transition
         class="border-t border-indigo-200/70 dark:border-indigo-900/60 bg-white dark:bg-gray-900 p-4 space-y-4">

        {{-- Mode Tabs --}}
        <div class="flex flex-wrap gap-1.5 border-b border-gray-100 dark:border-gray-800 pb-3">
            <button type="button" @click="tab = 'outline'"
                    :class="tab === 'outline'
                        ? 'bg-indigo-600 text-white'
                        : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                Outline
            </button>
            <button type="button" @click="tab = 'rewrite'; captureSelection();"
                    :class="tab === 'rewrite'
                        ? 'bg-indigo-600 text-white'
                        : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                Rewrite & Tone
            </button>
            <button type="button" @click="tab = 'titles'"
                    :class="tab === 'titles'
                        ? 'bg-indigo-600 text-white'
                        : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                SEO Titles
            </button>
            <button type="button" @click="tab = 'tags'"
                    :class="tab === 'tags'
                        ? 'bg-indigo-600 text-white'
                        : 'bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-700'"
                    class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors">
                Auto-Tags
            </button>
        </div>

        {{-- ================= TAB 1: OUTLINE ================= --}}
        <div x-show="tab === 'outline'" class="space-y-3">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Uses your current post title to generate a structured H2/H3 outline.
            </p>

            <input type="text"
                   x-model="outlineNotes"
                   maxlength="600"
                   placeholder="Optional angle or audience (e.g., beginner-friendly tutorial with Laravel examples)..."
                   class="w-full rounded-lg border border-gray-300 dark:border-gray-700
                          bg-white dark:bg-gray-800 text-gray-800 dark:text-gray-200
                          text-xs px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">

            <button type="button"
                    @click="runOutline()"
                    :disabled="loading"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold
                           bg-indigo-600 hover:bg-indigo-700 text-white disabled:opacity-50 transition-colors">
                <span x-text="loading ? 'Generating outline…' : '✦ Generate Outline'"></span>
            </button>

            <div x-show="outlineHtml" x-cloak class="space-y-2.5 pt-2">
                <div class="p-3.5 rounded-lg border border-gray-200 dark:border-gray-700
                            bg-gray-50 dark:bg-gray-800/60 max-h-64 overflow-y-auto
                            prose prose-sm dark:prose-invert max-w-none"
                     x-html="outlineHtml"></div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="insertHtmlAtEnd(outlineHtml); outlineHtml = '';"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors">
                        Insert into Editor
                    </button>
                    <button type="button" @click="replaceFullEditor(outlineHtml); outlineHtml = '';"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium border border-gray-300 dark:border-gray-600
                                   text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        Replace Editor Content
                    </button>
                    <button type="button" @click="outlineHtml = ''"
                            class="px-2.5 py-1.5 text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        Discard
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 2: REWRITE & TONE ================= --}}
        <div x-show="tab === 'rewrite'" class="space-y-3">
            <div class="flex items-center justify-between gap-2 text-xs">
                <span class="text-gray-500 dark:text-gray-400">
                    Scope:
                    <strong class="text-gray-800 dark:text-gray-200"
                            x-text="selectionRange ? `Selected text (${selectionWords} words)` : 'Entire draft (tip: highlight text in editor to rewrite just a paragraph)'"></strong>
                </span>
                <button type="button" @click="captureSelection()"
                        class="text-indigo-600 dark:text-indigo-400 hover:underline shrink-0">
                    Refresh selection
                </button>
            </div>

            <div class="flex flex-wrap gap-1.5">
                <template x-for="t in tones" :key="t.key">
                    <button type="button"
                            @click="tone = t.key"
                            :class="tone === t.key
                                ? 'bg-indigo-600 text-white border-indigo-600'
                                : 'bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700'"
                            class="px-2.5 py-1 rounded-lg border text-xs font-medium transition-colors"
                            x-text="t.label"></button>
                </template>
            </div>

            <button type="button"
                    @click="runRewrite()"
                    :disabled="loading"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold
                           bg-indigo-600 hover:bg-indigo-700 text-white disabled:opacity-50 transition-colors">
                <span x-text="loading ? 'Rewriting…' : '✦ Rewrite with AI'"></span>
            </button>

            <div x-show="rewriteHtml" x-cloak class="space-y-2.5 pt-2">
                <div class="p-3.5 rounded-lg border border-gray-200 dark:border-gray-700
                            bg-gray-50 dark:bg-gray-800/60 max-h-64 overflow-y-auto
                            prose prose-sm dark:prose-invert max-w-none"
                     x-html="rewriteHtml"></div>

                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" @click="applyRewriteReplace()"
                            class="px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-600 hover:bg-emerald-700 text-white transition-colors"
                            x-text="selectionRange ? 'Replace Selection' : 'Replace Full Draft'"></button>
                    <button type="button" @click="applyRewriteInsertBelow()"
                            class="px-3 py-1.5 rounded-lg text-xs font-medium border border-gray-300 dark:border-gray-600
                                   text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors">
                        Insert Below
                    </button>
                    <button type="button" @click="rewriteHtml = ''"
                            class="px-2.5 py-1.5 text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                        Discard
                    </button>
                </div>
            </div>
        </div>

        {{-- ================= TAB 3: SEO TITLES ================= --}}
        <div x-show="tab === 'titles'" class="space-y-3">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Generate 5 SEO-friendly title variations from your working title and draft. Click any title to apply it.
            </p>

            <button type="button"
                    @click="runTitles()"
                    :disabled="loading"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold
                           bg-indigo-600 hover:bg-indigo-700 text-white disabled:opacity-50 transition-colors">
                <span x-text="loading ? 'Brainstorming titles…' : '✦ Suggest 5 SEO Titles'"></span>
            </button>

            <div x-show="suggestedTitles.length > 0" x-cloak class="space-y-1.5 pt-1">
                <template x-for="(t, idx) in suggestedTitles" :key="idx">
                    <button type="button"
                            @click="applyTitle(t)"
                            class="w-full text-left flex items-center justify-between gap-2 px-3 py-2 rounded-lg
                                   border border-gray-200 dark:border-gray-700
                                   hover:border-indigo-400 dark:hover:border-indigo-500
                                   hover:bg-indigo-50/50 dark:hover:bg-indigo-950/40
                                   text-xs text-gray-800 dark:text-gray-200 transition-colors">
                        <span x-text="t"></span>
                        <span class="text-[11px] font-semibold text-indigo-600 dark:text-indigo-400 shrink-0">Use</span>
                    </button>
                </template>
            </div>
        </div>

        {{-- ================= TAB 4: AUTO-TAGS ================= --}}
        <div x-show="tab === 'tags'" class="space-y-3">
            <p class="text-xs text-gray-500 dark:text-gray-400">
                Matches your draft against existing tags in Synthia first to keep your tag taxonomy clean.
            </p>

            <button type="button"
                    @click="runTags()"
                    :disabled="loading"
                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-semibold
                           bg-indigo-600 hover:bg-indigo-700 text-white disabled:opacity-50 transition-colors">
                <span x-text="loading ? 'Analyzing draft…' : '✦ Auto-Suggest Tags'"></span>
            </button>

            <div x-show="matchedTags.length > 0 || newTagIdeas.length > 0" x-cloak class="space-y-3 pt-1">
                <template x-if="matchedTags.length > 0">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-medium text-gray-700 dark:text-gray-300">Matched existing tags:</span>
                            <button type="button" @click="applyAllMatchedTags()"
                                    class="text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline">
                                Check all matched
                            </button>
                        </div>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="tag in matchedTags" :key="tag.id">
                                <button type="button"
                                        @click="toggleTagCheckbox(tag.id)"
                                        :class="isTagChecked(tag.id)
                                            ? 'bg-emerald-600 text-white border-emerald-600'
                                            : 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border-gray-300 dark:border-gray-700'"
                                        class="px-2.5 py-1 rounded-full border text-xs font-medium transition-colors">
                                    <span x-text="isTagChecked(tag.id) ? `✓ ${tag.name}` : `+ ${tag.name}`"></span>
                                </button>
                            </template>
                        </div>
                    </div>
                </template>

                <template x-if="newTagIdeas.length > 0">
                    <div class="space-y-1">
                        <span class="text-[11px] text-gray-400 dark:text-gray-500">
                            New tag ideas (not in your Tags list yet):
                        </span>
                        <div class="flex flex-wrap gap-1.5">
                            <template x-for="idea in newTagIdeas" :key="idea">
                                <span class="px-2 py-0.5 rounded-full text-[11px] bg-amber-50 dark:bg-amber-950/50
                                             border border-amber-200 dark:border-amber-800 text-amber-700 dark:text-amber-300"
                                      x-text="idea"></span>
                            </template>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>

@once
    <script>
        window.synthiaAiAssistant = function ({ endpoints }) {
            return {
                open: false,
                tab: 'outline',
                loading: false,
                remaining: null,

                // Outline state
                outlineNotes: '',
                outlineHtml: '',

                // Rewrite state
                tone: 'professional',
                tones: [
                    { key: 'professional', label: 'Professional' },
                    { key: 'casual',       label: 'Casual' },
                    { key: 'technical',    label: 'Technical' },
                    { key: 'concise',      label: 'Concise' },
                    { key: 'expand',       label: 'Expand' },
                ],
                selectionRange: null,
                selectionText: '',
                selectionWords: 0,
                rewriteHtml: '',

                // Titles & Tags state
                suggestedTitles: [],
                matchedTags: [],
                newTagIdeas: [],
                checkedTagVersion: 0,

                csrf() {
                    return document.querySelector('meta[name="csrf-token"]')?.content || '';
                },

                editor() {
                    return window.tiptapEditor || null;
                },

                readTitle() {
                    return document.querySelector('input[name="title"]')?.value?.trim() || '';
                },

                readContent() {
                    const ed = this.editor();
                    if (ed && typeof ed.getHTML === 'function') return ed.getHTML();
                    return document.querySelector('[name="content"]')?.value || '';
                },

                captureSelection() {
                    const ed = this.editor();
                    if (!ed) {
                        this.selectionRange = null;
                        this.selectionText  = '';
                        this.selectionWords = 0;
                        return;
                    }

                    const { from, to, empty } = ed.state.selection;
                    if (!empty && to > from) {
                        const text = ed.state.doc.textBetween(from, to, '\n\n').trim();
                        if (text.length >= 20) {
                            this.selectionRange = { from, to };
                            this.selectionText  = text;
                            this.selectionWords = text.split(/\s+/).filter(Boolean).length;
                            return;
                        }
                    }

                    this.selectionRange = null;
                    this.selectionText  = '';
                    this.selectionWords = 0;
                },

                async postJson(url, payload) {
                    this.loading = true;
                    try {
                        const res  = await fetch(url, {
                            method: 'POST',
                            headers: {
                                'Content-Type':     'application/json',
                                'Accept':           'application/json',
                                'X-CSRF-TOKEN':     this.csrf(),
                                'X-Requested-With': 'XMLHttpRequest',
                            },
                            body: JSON.stringify(payload),
                        });
                        const data = await res.json();

                        if (res.ok && data.success) {
                            if (typeof data.remaining !== 'undefined') this.remaining = data.remaining;
                            return data;
                        }

                        window.toast?.error(data.message || 'AI request failed.');
                        return null;
                    } catch (_) {
                        window.toast?.error('Network error while contacting AI.');
                        return null;
                    } finally {
                        this.loading = false;
                    }
                },

                async runOutline() {
                    const title = this.readTitle();
                    if (title.length < 5) {
                        window.toast?.warning('Please enter a post title first.');
                        return;
                    }

                    const data = await this.postJson(endpoints.outline, {
                        title,
                        notes: this.outlineNotes.trim() || null,
                    });

                    if (data) {
                        this.outlineHtml = data.html;
                        window.toast?.success('Outline ready — review and insert when ready.');
                    }
                },

                async runRewrite() {
                    this.captureSelection();
                    const sourceText = this.selectionRange ? this.selectionText : this.readContent();

                    if (!sourceText || sourceText.replace(/<[^>]*>/g, '').trim().length < 20) {
                        window.toast?.warning('Write or select at least 20 characters to rewrite.');
                        return;
                    }

                    const data = await this.postJson(endpoints.rewrite, {
                        text: sourceText,
                        tone: this.tone,
                    });

                    if (data) {
                        this.rewriteHtml = data.html;
                        window.toast?.success('Rewrite ready — preview and apply.');
                    }
                },

                async runTitles() {
                    const data = await this.postJson(endpoints.titles, {
                        title:   this.readTitle(),
                        content: this.readContent(),
                    });

                    if (data) {
                        this.suggestedTitles = data.titles || [];
                        window.toast?.success('Title suggestions generated.');
                    }
                },

                async runTags() {
                    const data = await this.postJson(endpoints.tags, {
                        title:   this.readTitle(),
                        content: this.readContent(),
                    });

                    if (data) {
                        this.matchedTags = data.matched_tags || [];
                        this.newTagIdeas = data.new_suggestions || [];
                        this.checkedTagVersion++;
                        if (this.matchedTags.length === 0 && this.newTagIdeas.length === 0) {
                            window.toast?.warning('No clear tag matches found.');
                        } else {
                            window.toast?.success('Tag suggestions ready.');
                        }
                    }
                },

                insertHtmlAtEnd(html) {
                    const ed = this.editor();
                    if (!ed) return;
                    ed.chain().focus('end').insertContent(html).run();
                    window.toast?.success('Inserted into editor.');
                },

                replaceFullEditor(html) {
                    const ed = this.editor();
                    if (!ed) return;
                    ed.commands.setContent(html, true);
                    ed.commands.focus();
                    window.toast?.success('Editor content updated.');
                },

                applyRewriteReplace() {
                    const ed = this.editor();
                    if (!ed || !this.rewriteHtml) return;

                    if (this.selectionRange) {
                        ed.chain().focus().insertContentAt(this.selectionRange, this.rewriteHtml).run();
                        window.toast?.success('Selected text replaced.');
                    } else {
                        ed.commands.setContent(this.rewriteHtml, true);
                        ed.commands.focus();
                        window.toast?.success('Draft replaced.');
                    }

                    this.rewriteHtml    = '';
                    this.selectionRange = null;
                },

                applyRewriteInsertBelow() {
                    const ed = this.editor();
                    if (!ed || !this.rewriteHtml) return;

                    if (this.selectionRange) {
                        ed.chain().focus().insertContentAt(this.selectionRange.to, this.rewriteHtml).run();
                    } else {
                        ed.chain().focus('end').insertContent(this.rewriteHtml).run();
                    }

                    this.rewriteHtml = '';
                    window.toast?.success('Inserted below.');
                },

                applyTitle(newTitle) {
                    const input = document.querySelector('input[name="title"]');
                    if (!input) return;
                    input.value = newTitle;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                    window.toast?.success('Post title updated.');
                },

                findTagCheckbox(tagId) {
                    return document.querySelector(`input[name="tags[]"][value="${tagId}"]`);
                },

                isTagChecked(tagId) {
                    void this.checkedTagVersion; // reactive dependency
                    return Boolean(this.findTagCheckbox(tagId)?.checked);
                },

                toggleTagCheckbox(tagId) {
                    const cb = this.findTagCheckbox(tagId);
                    if (!cb) return;
                    cb.checked = !cb.checked;
                    cb.dispatchEvent(new Event('change', { bubbles: true }));
                    this.checkedTagVersion++;
                },

                applyAllMatchedTags() {
                    let count = 0;
                    this.matchedTags.forEach(tag => {
                        const cb = this.findTagCheckbox(tag.id);
                        if (cb && !cb.checked) {
                            cb.checked = true;
                            cb.dispatchEvent(new Event('change', { bubbles: true }));
                            count++;
                        }
                    });
                    this.checkedTagVersion++;
                    window.toast?.success(count > 0 ? `Checked ${count} matched tag(s).` : 'All matched tags are already selected.');
                },
            };
        };
    </script>
@endonce
