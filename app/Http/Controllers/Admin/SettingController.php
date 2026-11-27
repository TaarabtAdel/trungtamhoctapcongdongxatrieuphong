<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\MailConfig;
use App\Support\MediaUpload;
use App\Support\PublicSiteMap;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View|RedirectResponse
    {
        if (request('tab') === 'trang-tinh') {
            return redirect()->route('admin.pages.index');
        }

        return view('admin.settings.edit', [
            'setting' => SiteSetting::current(),
            'siteMap' => PublicSiteMap::items(),
            'activeTab' => request('tab', 'trung-tam'),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'commune' => ['required', 'string', 'max:120'],
            'center_name' => ['required', 'string', 'max:255'],
            'short_name' => ['required', 'string', 'max:120'],
            'agency' => ['required', 'string', 'max:255'],
            'province' => ['required', 'string', 'max:120'],
            'unit_label' => ['required', 'string', 'max:40'],
            'locality_label' => ['required', 'string', 'max:40'],
            'map_center_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'map_center_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'map_center_zoom' => ['nullable', 'integer', 'between:1,18'],
            'map_localities_text' => ['nullable', 'string'],
            'hotline' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string'],
            'seo_description' => ['nullable', 'string'],
            'hidden_sections' => ['nullable', 'string'],
            'logo_file' => ['nullable', 'image', 'max:4096'],
            'remove_logo' => ['sometimes', 'boolean'],
            'favicon_file' => ['nullable', 'file', 'max:1024', 'extensions:ico,png,jpg,jpeg,gif,svg,webp'],
            'remove_favicon' => ['sometimes', 'boolean'],

            'hero_title' => ['nullable', 'string'],
            'hero_subtitle' => ['nullable', 'string'],
            'hero_eyebrow' => ['nullable', 'string', 'max:255'],
            'hero_image_file' => ['nullable', 'image', 'max:8192'],
            'hero_cta1_label' => ['nullable', 'string', 'max:120'],
            'hero_cta1_url' => ['nullable', 'string', 'max:500'],
            'hero_cta2_label' => ['nullable', 'string', 'max:120'],
            'hero_cta2_url' => ['nullable', 'string', 'max:500'],
            'hero_show_search' => ['sometimes', 'boolean'],
            'hero_show_upcoming' => ['sometimes', 'boolean'],

            'slogan' => ['nullable', 'string', 'max:255'],
            'footer_brand_kicker' => ['nullable', 'string', 'max:255'],
            'footer_note' => ['nullable', 'string'],
            'footer_copyright' => ['nullable', 'string', 'max:500'],
            'footer_credit' => ['nullable', 'string', 'max:255'],
            'footer_show_sections' => ['sometimes', 'boolean'],
            'footer_show_learn' => ['sometimes', 'boolean'],
            'footer_learn_links_text' => ['nullable', 'string'],
            'visit_base' => ['nullable', 'integer', 'min:0'],

            'mail_mailer' => ['nullable', 'string', 'max:30'],
            'mail_host' => ['nullable', 'string', 'max:120'],
            'mail_port' => ['nullable', 'integer', 'min:1', 'max:65535'],
            'mail_username' => ['nullable', 'string', 'max:120'],
            'mail_password' => ['nullable', 'string', 'max:500'],
            'mail_encryption' => ['nullable', 'string', 'max:20'],
            'mail_from_address' => ['nullable', 'email', 'max:120'],
            'mail_from_name' => ['nullable', 'string', 'max:120'],
            'mail_notify_account' => ['sometimes', 'boolean'],
            'mail_notify_enrollment' => ['sometimes', 'boolean'],

            'recaptcha_enabled' => ['sometimes', 'boolean'],
            'recaptcha_site_key' => ['nullable', 'string', 'max:120'],
            'recaptcha_secret_key' => ['nullable', 'string', 'max:500'],
        ]);

        $setting = SiteSetting::current();

        $data['hidden_sections'] = array_values(array_filter(array_map('trim', explode(',', $data['hidden_sections'] ?? ''))));
        $data['footer_learn_links'] = $this->parseLinks($data['footer_learn_links_text'] ?? '');
        $data['map_localities'] = SiteSetting::parseMapLocalitiesText($data['map_localities_text'] ?? '');
        $data['hero_show_search'] = $request->boolean('hero_show_search');
        $data['hero_show_upcoming'] = $request->boolean('hero_show_upcoming');
        $data['footer_show_sections'] = $request->boolean('footer_show_sections');
        $data['footer_show_learn'] = $request->boolean('footer_show_learn');
        $data['mail_notify_account'] = $request->boolean('mail_notify_account');
        $data['mail_notify_enrollment'] = $request->boolean('mail_notify_enrollment');
        $data['recaptcha_enabled'] = $request->boolean('recaptcha_enabled');
        $data['mail_mailer'] = $data['mail_mailer'] ?: 'smtp';
        $data['mail_encryption'] = in_array($data['mail_encryption'] ?? '', ['tls', 'ssl'], true)
            ? $data['mail_encryption']
            : null;

        if (! filled($data['mail_password'] ?? null)) {
            unset($data['mail_password']);
        } else {
            $data['mail_password'] = MailConfig::encryptSecret($data['mail_password']);
        }

        if (! filled($data['recaptcha_secret_key'] ?? null)) {
            unset($data['recaptcha_secret_key']);
        } else {
            $data['recaptcha_secret_key'] = MailConfig::encryptSecret($data['recaptcha_secret_key']);
        }

        $data['hero_image'] = MediaUpload::store(
            $request,
            'hero_image_file',
            'hero',
            $setting->hero_image,
            $data['hero_title'] ?: $data['center_name']
        );

        if ($request->boolean('remove_logo') && ! $request->hasFile('logo_file')) {
            $data['logo'] = null;
        } else {
            $data['logo'] = MediaUpload::store(
                $request,
                'logo_file',
                'logo',
                $setting->logo,
                $data['short_name'] ?: $data['center_name']
            );
        }

        if ($request->boolean('remove_favicon') && ! $request->hasFile('favicon_file')) {
            $data['favicon'] = null;
        } else {
            $data['favicon'] = MediaUpload::store(
                $request,
                'favicon_file',
                'favicon',
                $setting->favicon,
                ($data['short_name'] ?: $data['center_name']).'-favicon'
            );
        }

        unset(
            $data['footer_learn_links_text'],
            $data['map_localities_text'],
            $data['hero_image_file'],
            $data['logo_file'],
            $data['remove_logo'],
            $data['favicon_file'],
            $data['remove_favicon']
        );

        $setting->update($data);
        MailConfig::apply($setting->fresh());

        $tab = in_array($request->input('tab'), ['trung-tam', 'hero', 'footer', 'dia-ban', 'ban-do', 'email', 'bao-mat'], true)
            ? $request->input('tab')
            : 'trung-tam';

        return redirect()
            ->route('admin.settings.edit', ['tab' => $tab])
            ->with('success', 'Đã lưu cấu hình website.');
    }

    private function parseLinks(string $raw): array
    {
        $links = [];
        foreach (preg_split("/\r\n|\n|\r/", $raw) as $line) {
            $line = trim($line);
            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }
            $parts = array_map('trim', explode('|', $line));
            if (count($parts) < 2 || $parts[0] === '' || $parts[1] === '') {
                continue;
            }
            $links[] = [
                'title' => $parts[0],
                'url' => $parts[1],
                'blurb' => $parts[2] ?? '',
            ];
        }

        return $links;
    }
}
