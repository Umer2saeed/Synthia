<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\SettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    public const SECTIONS = ['general', 'content', 'comments', 'email', 'maintenance'];

    private const LABELS = [
        'general'     => 'General',
        'content'     => 'Content',
        'comments'    => 'Comments',
        'email'       => 'Email & Reports',
        'maintenance' => 'Maintenance',
    ];

    public function __construct(private SettingsService $settings) {}

    public function index()
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        return view('admin.settings.index', ['settings' => $this->settings->all()]);
    }

    /*
    | Each card on the page posts to its own section, and ONLY that section's
    | fields are validated and saved. Saving "Comments" can never change
    | "Maintenance mode".
    */
    public function update(Request $request, string $section): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);
        abort_unless(in_array($section, self::SECTIONS, true), 404);

        $validator = Validator::make($request->all(), $this->rules($section), [
            'site_name.required'        => 'Site name is required.',
            'weekly_report_email.email' => 'Please enter a valid email address for the weekly report.',
            'logo.mimes'                => 'The logo must be a PNG, JPG or WebP image.',
            'logo.max'                  => 'The logo may not be larger than 1 MB.',
            'logo.uploaded'             => 'The logo upload failed. The file may be larger than the server allows.',
            'favicon.mimes'             => 'The favicon must be a PNG or ICO file.',
            'favicon.max'               => 'The favicon may not be larger than 256 KB.',
            'favicon.uploaded'          => 'The favicon upload failed. The file may be larger than the server allows.',
        ]);

        // Go back to the SAME card, with the errors, so you see exactly what to fix.
        if ($validator->fails()) {
            return redirect(route('admin.settings.index') . '#' . $section)
                ->withErrors($validator)
                ->withInput();
        }

        match ($section) {
            'general'     => $this->saveGeneral($request),
            'content'     => $this->settings->set('default_post_status', $request->input('default_post_status')),
            'comments'    => $this->settings->setMany([
                'comments_open'         => $request->boolean('comments_open') ? '1' : '0',
                'comments_auto_approve' => $request->boolean('comments_auto_approve') ? '1' : '0',
            ]),
            'email'       => $this->settings->setMany([
                'weekly_report_enabled' => $request->boolean('weekly_report_enabled') ? '1' : '0',
                'weekly_report_email'   => $request->input('weekly_report_email') ?? '',
            ]),
            'maintenance' => $this->settings->setMany([
                'maintenance_mode'    => $request->boolean('maintenance_mode') ? '1' : '0',
                'maintenance_message' => $request->input('maintenance_message') ?? '',
            ]),
        };

        return redirect(route('admin.settings.index') . '#' . $section)
            ->with('success', self::LABELS[$section] . ' settings saved.');
    }

    /* Remove the logo or the favicon. */
    public function removeImage(Request $request): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $field = $request->validate([
            'field' => ['required', 'in:logo_path,favicon_path'],
        ])['field'];

        $path = $this->settings->get($field);

        if ($path) {
            Storage::disk('public')->delete($path);
        }

        $this->settings->set($field, null);

        return redirect(route('admin.settings.index') . '#general')
            ->with('success', $field === 'logo_path' ? 'Logo removed.' : 'Favicon removed.');
    }

    /* The on/off button on the admin dashboard. It now uses the same setting as the Settings page. */
    public function toggleWeeklyReport(): RedirectResponse
    {
        abort_unless(auth()->user()->hasRole('admin'), 403);

        $enabled = ! $this->settings->bool('weekly_report_enabled', true);

        $this->settings->set('weekly_report_enabled', $enabled ? '1' : '0');

        return back()->with('success', 'Weekly report ' . ($enabled ? 'enabled' : 'disabled') . '.');
    }

    /* ───────────── helpers ───────────── */

    private function rules(string $section): array
    {
        return match ($section) {
            'general' => [
                'site_name'    => ['required', 'string', 'max:100'],
                'site_tagline' => ['nullable', 'string', 'max:200'],
                // 'file' + 'mimes', NOT 'image': the image rule rejects SVG, and we do not allow SVG anyway.
                'logo'         => ['nullable', 'file', 'mimes:png,jpg,jpeg,webp', 'max:1024'],
                'favicon'      => ['nullable', 'file', 'mimes:png,ico', 'max:256'],
            ],
            'content' => [
                'default_post_status' => ['required', 'in:draft,published'],
            ],
            'comments' => [
                'comments_open'         => ['boolean'],
                'comments_auto_approve' => ['boolean'],
            ],
            'email' => [
                'weekly_report_enabled' => ['boolean'],
                'weekly_report_email'   => ['nullable', 'email', 'max:150'],
            ],
            'maintenance' => [
                'maintenance_mode'    => ['boolean'],
                'maintenance_message' => ['nullable', 'string', 'max:500'],
            ],
        };
    }

    private function saveGeneral(Request $request): void
    {
        $this->settings->setMany([
            'site_name'    => $request->input('site_name'),
            'site_tagline' => $request->input('site_tagline') ?? '',
        ]);

        foreach (['logo' => 'logo_path', 'favicon' => 'favicon_path'] as $input => $key) {
            if (! $request->hasFile($input)) {
                continue;
            }

            $old  = $this->settings->get($key);
            $path = $request->file($input)->store('settings', 'public');

            $this->settings->set($key, $path);

            // The old file is deleted only after the new one is saved.
            if ($old) {
                Storage::disk('public')->delete($old);
            }
        }
    }
}
