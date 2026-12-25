<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-slate-800 dark:text-white">Settings</h2>
        <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Platform-wide configuration</p>
    </x-slot>

    @php
        $logoPath      = $settings['logo_path']    ?? null;
        $faviconPath   = $settings['favicon_path'] ?? null;
        $maintenanceOn = ($settings['maintenance_mode'] ?? '0') === '1';

        $nav = [
            'general'     => 'General',
            'content'     => 'Content',
            'comments'    => 'Comments',
            'email'       => 'Email & Reports',
            'maintenance' => 'Maintenance',
        ];

        $card  = 'scroll-mt-20 lg:scroll-mt-6 bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden shadow-sm';
        $head  = 'px-5 sm:px-6 py-4 border-b border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/80';
        $foot  = 'px-5 sm:px-6 py-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/80 flex items-center justify-end gap-4';
        $label = 'block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5';
        $field = 'w-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-200 rounded-xl px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500';
        $file  = 'w-full text-sm text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-3 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-indigo-50 dark:file:bg-indigo-950 file:text-indigo-700 dark:file:text-indigo-400 hover:file:bg-indigo-100 cursor-pointer';
        $help  = 'text-xs text-slate-400 dark:text-slate-500 mt-1.5';
        $save  = 'px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-xl transition shadow-sm';
        $dirty = 'hidden mr-auto text-xs font-medium text-amber-600 dark:text-amber-400';
    @endphp

    <div class="max-w-5xl mx-auto">

        {{-- Mobile / Tablet Horizontal Sticky Section Pills --}}
        <nav class="lg:hidden sticky top-0 z-20 -mx-4 sm:-mx-6 px-4 sm:px-6 py-2.5 mb-5
                    bg-slate-50/95 dark:bg-slate-950/95 backdrop-blur-md
                    border-b border-slate-200/80 dark:border-slate-800"
             aria-label="Settings sections mobile">
            <div class="flex items-center gap-2 overflow-x-auto no-scrollbar">
                @foreach($nav as $id => $title)
                    <a href="#{{ $id }}"
                       data-settings-link="{{ $id }}"
                       class="shrink-0 px-3.5 py-1.5 rounded-full text-xs font-medium transition-colors
                              text-slate-600 dark:text-slate-400 bg-white dark:bg-slate-900
                              border border-slate-200 dark:border-slate-800">
                        {{ $title }}
                    </a>
                @endforeach
            </div>
        </nav>

        <div class="lg:flex lg:gap-8 lg:items-start">

            {{-- Desktop Sticky Section Menu with Scrollspy --}}
            <nav class="hidden lg:block lg:w-52 shrink-0 sticky top-6" aria-label="Settings sections">
                <ul class="space-y-1">
                    @foreach($nav as $id => $title)
                        <li>
                            <a href="#{{ $id }}"
                               data-settings-link="{{ $id }}"
                               class="flex items-center gap-2.5 px-3.5 py-2.5 rounded-xl text-sm font-medium
                                      text-slate-600 dark:text-slate-400
                                      hover:bg-slate-200/60 dark:hover:bg-slate-800/80
                                      hover:text-slate-900 dark:hover:text-white transition-all">
                                <span data-settings-dot class="w-1.5 h-1.5 rounded-full bg-transparent transition-colors"></span>
                                <span>{{ $title }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            {{-- Settings Cards --}}
            <div class="flex-1 min-w-0 space-y-6 pb-12">

                {{-- ============ GENERAL ============ --}}
                <section id="general" data-settings-section="general" class="{{ $card }}">
                    <form action="{{ route('admin.settings.update', 'general') }}"
                          method="POST" enctype="multipart/form-data"
                          data-settings-form data-saving="Saving general settings…">
                        @csrf

                        <div class="{{ $head }}">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">🌐 General</h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Site name, tagline, logo and favicon</p>
                        </div>

                        <div class="p-5 sm:p-6 space-y-6">
                            <div>
                                <label for="site_name" class="{{ $label }}">Site Name <span class="text-red-500">*</span></label>
                                <input id="site_name" type="text" name="site_name"
                                       value="{{ old('site_name', $settings['site_name'] ?? config('app.name')) }}"
                                       class="{{ $field }} @error('site_name') border-red-400 @enderror">
                                @error('site_name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="site_tagline" class="{{ $label }}">Tagline</label>
                                <input id="site_tagline" type="text" name="site_tagline"
                                       value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                                       placeholder="A short description of your site"
                                       class="{{ $field }}">
                                @error('site_tagline') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Logo --}}
                            <div>
                                <span class="{{ $label }}">Logo</span>
                                <div class="flex items-center gap-4 mb-3">
                                    <div class="h-14 min-w-[7rem] px-3 rounded-xl border border-dashed
                                                border-slate-300 dark:border-slate-700
                                                bg-slate-50 dark:bg-slate-950
                                                flex items-center justify-center overflow-hidden">
                                        <img id="logo-preview" alt="Logo preview"
                                             @if($logoPath) src="{{ asset('storage/' . $logoPath) }}" @endif
                                             class="max-h-10 w-auto object-contain {{ $logoPath ? '' : 'hidden' }}">
                                        <span id="logo-empty" class="text-xs text-slate-400 {{ $logoPath ? 'hidden' : '' }}">No logo</span>
                                    </div>

                                    @if($logoPath)
                                        <button type="submit" form="remove-logo-form"
                                                class="text-xs text-red-500 dark:text-red-400 hover:underline">Remove</button>
                                    @endif
                                </div>

                                <input type="file" name="logo"
                                       accept="image/png,image/jpeg,image/webp"
                                       data-preview="logo-preview" data-empty="logo-empty" data-max-kb="1024"
                                       class="{{ $file }}">
                                <p class="{{ $help }}">PNG, JPG or WebP — max 1 MB. Recommended: 200×50 px with a transparent background.</p>
                                @error('logo') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>

                            {{-- Favicon --}}
                            <div>
                                <span class="{{ $label }}">Favicon</span>
                                <div class="flex items-center gap-4 mb-3">
                                    <div class="w-14 h-14 rounded-xl border border-dashed
                                                border-slate-300 dark:border-slate-700
                                                bg-slate-50 dark:bg-slate-950
                                                flex items-center justify-center overflow-hidden">
                                        <img id="favicon-preview" alt="Favicon preview"
                                             @if($faviconPath) src="{{ asset('storage/' . $faviconPath) }}" @endif
                                             class="w-8 h-8 object-contain {{ $faviconPath ? '' : 'hidden' }}">
                                        <span id="favicon-empty" class="text-xs text-slate-400 {{ $faviconPath ? 'hidden' : '' }}">None</span>
                                    </div>

                                    @if($faviconPath)
                                        <button type="submit" form="remove-favicon-form"
                                                class="text-xs text-red-500 dark:text-red-400 hover:underline">Remove</button>
                                    @endif
                                </div>

                                <input type="file" name="favicon"
                                       accept="image/png,image/x-icon,image/vnd.microsoft.icon,.ico"
                                       data-preview="favicon-preview" data-empty="favicon-empty" data-max-kb="256"
                                       class="{{ $file }}">
                                <p class="{{ $help }}">PNG or ICO — max 256 KB. Recommended: square, 64×64 px.</p>
                                @error('favicon') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="{{ $foot }}">
                            <span data-dirty-badge class="{{ $dirty }}">● Unsaved changes</span>
                            <button type="submit" class="{{ $save }}">Save General</button>
                        </div>
                    </form>
                </section>

                {{-- ============ CONTENT ============ --}}
                <section id="content" data-settings-section="content" class="{{ $card }}">
                    <form action="{{ route('admin.settings.update', 'content') }}" method="POST"
                          data-settings-form data-saving="Saving content settings…">
                        @csrf

                        <div class="{{ $head }}">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">📝 Content</h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Defaults for new posts</p>
                        </div>

                        <div class="p-5 sm:p-6">
                            <label for="default_post_status" class="{{ $label }}">Default Post Status</label>
                            @php $status = old('default_post_status', $settings['default_post_status'] ?? 'draft'); @endphp
                            <select id="default_post_status" name="default_post_status" class="{{ $field }}">
                                <option value="draft"     @selected($status === 'draft')>Draft — saved as a draft until you publish it</option>
                                <option value="published" @selected($status === 'published')>Published — goes live immediately on save</option>
                            </select>
                            <p class="{{ $help }}">The status that is pre-selected in the post editor. Authors can still change it.</p>
                            @error('default_post_status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div class="{{ $foot }}">
                            <span data-dirty-badge class="{{ $dirty }}">● Unsaved changes</span>
                            <button type="submit" class="{{ $save }}">Save Content</button>
                        </div>
                    </form>
                </section>

                {{-- ============ COMMENTS ============ --}}
                <section id="comments" data-settings-section="comments" class="{{ $card }}">
                    <form action="{{ route('admin.settings.update', 'comments') }}" method="POST"
                          data-settings-form data-saving="Saving comment settings…">
                        @csrf

                        <div class="{{ $head }}">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">💬 Comments</h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Global comment behaviour</p>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5 divide-y divide-slate-100 dark:divide-slate-800">
                            <x-settings-toggle name="comments_open"
                                               label="Comments open"
                                               description="Allow readers to post comments. Turn this off to close comments on every post."
                                               :checked="($settings['comments_open'] ?? '1') === '1'" />

                            <div class="pt-5">
                                <x-settings-toggle name="comments_auto_approve"
                                                   label="Auto-approve comments"
                                                   description="Comments from readers are published instantly. Turn this off to send them to the moderation queue first. Spam-looking comments always wait for review."
                                                   :checked="($settings['comments_auto_approve'] ?? '0') === '1'" />
                            </div>
                        </div>

                        <div class="{{ $foot }}">
                            <span data-dirty-badge class="{{ $dirty }}">● Unsaved changes</span>
                            <button type="submit" class="{{ $save }}">Save Comments</button>
                        </div>
                    </form>
                </section>

                {{-- ============ EMAIL & REPORTS ============ --}}
                <section id="email" data-settings-section="email" class="{{ $card }}">
                    <form action="{{ route('admin.settings.update', 'email') }}" method="POST"
                          data-settings-form data-saving="Saving email settings…">
                        @csrf

                        <div class="{{ $head }}">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100">📧 Email & Reports</h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Weekly report email</p>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5">
                            <x-settings-toggle name="weekly_report_enabled"
                                               label="Weekly report email"
                                               description="Send a summary of the week to the address below every Monday at 9 AM."
                                               :checked="($settings['weekly_report_enabled'] ?? '1') === '1'" />

                            <div class="pt-5 border-t border-slate-100 dark:border-slate-800">
                                <label for="weekly_report_email" class="{{ $label }}">Report recipient email</label>
                                <input id="weekly_report_email" type="email" name="weekly_report_email"
                                       value="{{ old('weekly_report_email', $settings['weekly_report_email'] ?? '') }}"
                                       placeholder="admin@example.com"
                                       class="{{ $field }} @error('weekly_report_email') border-red-400 @enderror">
                                <p class="{{ $help }}">If empty, the report goes to the first admin user's email.</p>
                                @error('weekly_report_email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="{{ $foot }}">
                            <span data-dirty-badge class="{{ $dirty }}">● Unsaved changes</span>
                            <button type="submit" class="{{ $save }}">Save Email</button>
                        </div>
                    </form>
                </section>

                {{-- ============ MAINTENANCE ============ --}}
                <section id="maintenance" data-settings-section="maintenance" class="{{ $card }} {{ $maintenanceOn ? 'ring-2 ring-red-400 dark:ring-red-600' : '' }}">
                    <form action="{{ route('admin.settings.update', 'maintenance') }}" method="POST"
                          data-settings-form data-saving="Saving maintenance settings…"
                          data-maintenance-form data-was-on="{{ $maintenanceOn ? '1' : '0' }}">
                        @csrf

                        <div class="{{ $head }}">
                            <h3 class="text-sm font-semibold text-slate-800 dark:text-slate-100 flex items-center gap-2">
                                🔧 Maintenance mode
                                @if($maintenanceOn)
                                    <span class="px-2 py-0.5 text-xs font-bold rounded-full animate-pulse
                                                 bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-400">ACTIVE</span>
                                @endif
                            </h3>
                            <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Take the public website offline</p>
                        </div>

                        <div class="p-5 sm:p-6 space-y-5">
                            <x-settings-toggle name="maintenance_mode"
                                               label="Enable maintenance mode"
                                               description="Visitors see the maintenance message instead of the website. Admins can still use the site normally."
                                               :danger="true"
                                               :checked="$maintenanceOn" />

                            <div class="pt-5 border-t border-slate-100 dark:border-slate-800">
                                <label for="maintenance_message" class="{{ $label }}">Maintenance message</label>
                                <textarea id="maintenance_message" name="maintenance_message" rows="3"
                                          class="{{ $field }}">{{ old('maintenance_message', $settings['maintenance_message'] ?? '') }}</textarea>
                                @error('maintenance_message') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="{{ $foot }}">
                            <span data-dirty-badge class="{{ $dirty }}">● Unsaved changes</span>
                            <button type="submit" class="{{ $save }}">Save Maintenance</button>
                        </div>
                    </form>
                </section>

            </div>
        </div>
    </div>

    @if($logoPath)
        <form id="remove-logo-form" action="{{ route('admin.settings.remove-image') }}" method="POST"
              class="hidden" data-saving="Removing logo…"
              onsubmit="return confirm('Remove the logo?')">
            @csrf
            @method('DELETE')
            <input type="hidden" name="field" value="logo_path">
        </form>
    @endif

    @if($faviconPath)
        <form id="remove-favicon-form" action="{{ route('admin.settings.remove-image') }}" method="POST"
              class="hidden" data-saving="Removing favicon…"
              onsubmit="return confirm('Remove the favicon?')">
            @csrf
            @method('DELETE')
            <input type="hidden" name="field" value="favicon_path">
        </form>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            /* ───────────── Settings Scrollspy (Desktop + Mobile Pills) ───────────── */
            const scrollRoot = document.getElementById('admin-main');
            const sections   = Array.from(document.querySelectorAll('[data-settings-section]'));
            const links      = Array.from(document.querySelectorAll('[data-settings-link]'));
            let scrollLockUntil = 0;

            function setActiveSection(id) {
                links.forEach(link => {
                    const isMatch = link.dataset.settingsLink === id;
                    const dot     = link.querySelector('[data-settings-dot]');

                    if (dot) {
                        link.classList.toggle('bg-indigo-50', isMatch);
                        link.classList.toggle('dark:bg-indigo-950/60', isMatch);
                        link.classList.toggle('text-indigo-600', isMatch);
                        link.classList.toggle('dark:text-indigo-400', isMatch);
                        link.classList.toggle('font-semibold', isMatch);
                        dot.classList.toggle('bg-indigo-600', isMatch);
                        dot.classList.toggle('dark:bg-indigo-400', isMatch);
                        dot.classList.toggle('bg-transparent', !isMatch);
                    } else {
                        link.classList.toggle('bg-indigo-600', isMatch);
                        link.classList.toggle('text-white', isMatch);
                        link.classList.toggle('border-indigo-600', isMatch);
                        link.classList.toggle('bg-white', !isMatch);
                        link.classList.toggle('dark:bg-slate-900', !isMatch);
                        link.classList.toggle('text-slate-600', !isMatch);
                        link.classList.toggle('dark:text-slate-400', !isMatch);
                        if (isMatch) link.scrollIntoView({ behavior: 'smooth', inline: 'center', block: 'nearest' });
                    }
                });
            }

            if (sections.length && scrollRoot) {
                let ticking = false;

                function syncActiveOnScroll() {
                    if (Date.now() < scrollLockUntil) return;

                    const atTop    = scrollRoot.scrollTop <= 16;
                    const atBottom = scrollRoot.scrollTop + scrollRoot.clientHeight >= scrollRoot.scrollHeight - 24;

                    if (atTop) {
                        setActiveSection(sections[0].id);
                        return;
                    }

                    // Always highlight the last section (Maintenance) when scrolled to the bottom.
                    if (atBottom) {
                        setActiveSection(sections[sections.length - 1].id);
                        return;
                    }

                    const rootTop = scrollRoot.getBoundingClientRect().top;
                    let activeId  = sections[0].id;

                    for (const section of sections) {
                        const offsetTop = section.getBoundingClientRect().top - rootTop;
                        if (offsetTop <= 140) {
                            activeId = section.id;
                        }
                    }

                    setActiveSection(activeId);
                }

                setActiveSection(window.location.hash.replace('#', '') || sections[0].id);

                scrollRoot.addEventListener('scroll', () => {
                    if (ticking) return;
                    ticking = true;
                    requestAnimationFrame(() => {
                        syncActiveOnScroll();
                        ticking = false;
                    });
                }, { passive: true });

                links.forEach(link => {
                    link.addEventListener('click', function (e) {
                        e.preventDefault();
                        const target = document.getElementById(this.dataset.settingsLink);
                        if (target) {
                            scrollLockUntil = Date.now() + 650;
                            setActiveSection(target.id);
                            target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                            history.replaceState(null, '', '#' + target.id);
                        }
                    });
                });
            }

            /* ───────────── Dirty-Form & Maintenance Confirmation ───────────── */
            var forms = document.querySelectorAll('form[data-settings-form]');

            forms.forEach(function (form) {
                var badge = form.querySelector('[data-dirty-badge]');

                function markDirty() {
                    form.dataset.dirty = '1';
                    if (badge) badge.classList.remove('hidden');
                }
                form.addEventListener('input', markDirty);
                form.addEventListener('change', markDirty);

                form.addEventListener('submit', function (e) {
                    var other = Array.prototype.some.call(forms, function (f) {
                        return f !== form && f.dataset.dirty === '1';
                    });
                    if (other && !confirm('Another section has unsaved changes. Saving now will discard them. Continue?')) {
                        e.preventDefault();
                        return;
                    }

                    if (form.hasAttribute('data-maintenance-form') && form.dataset.wasOn === '0') {
                        var toggle = form.querySelector('input[type="checkbox"][name="maintenance_mode"]');
                        if (toggle && toggle.checked &&
                            !confirm('Turn ON maintenance mode?\n\nVisitors will see the maintenance page. Admins can still use the site.')) {
                            e.preventDefault();
                        }
                    }
                });
            });

            /* ───────────── Logo & Favicon Live Previews ───────────── */
            document.querySelectorAll('input[type="file"][data-preview]').forEach(function (input) {
                var preview = document.getElementById(input.dataset.preview);
                var empty   = document.getElementById(input.dataset.empty);
                var maxKb   = parseInt(input.dataset.maxKb, 10);

                input.addEventListener('change', function () {
                    var file = input.files[0];
                    if (!file) return;

                    if (file.size > maxKb * 1024) {
                        toast.warning('That file is larger than ' + maxKb + ' KB. Please choose a smaller one.');
                        input.value = '';
                        return;
                    }

                    if (!/^image\/(png|jpe?g|webp|x-icon|vnd\.microsoft\.icon)$/.test(file.type)) {
                        toast.warning('Please choose a PNG, JPG, WebP or ICO image.');
                        input.value = '';
                        return;
                    }

                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                    if (empty) empty.classList.add('hidden');
                });
            });
        });
    </script>
</x-app-layout>
