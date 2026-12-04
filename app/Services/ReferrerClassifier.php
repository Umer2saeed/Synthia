<?php

namespace App\Services;

class ReferrerClassifier
{
    // Checked in this order: mail.google.com must count as email before google.* counts as search.
    private const PATTERNS = [
        'email'  => '/(^|\.)(mail\.google\.com|outlook\.live\.com|outlook\.office\.com|outlook\.office365\.com|mail\.yahoo\.com|mail\.proton\.me)$/',
        'search' => '/(^|\.)(google|bing|duckduckgo|yahoo|baidu|yandex|ecosia|brave|startpage|qwant)\.[a-z.]+$/',
        'social' => '/(^|\.)(facebook\.com|fb\.com|fb\.me|instagram\.com|twitter\.com|t\.co|x\.com|linkedin\.com|lnkd\.in|reddit\.com|pinterest\.[a-z.]+|youtube\.com|youtu\.be|whatsapp\.com|telegram\.org|t\.me|tiktok\.com|threads\.net|discord\.com|quora\.com|news\.ycombinator\.com)$/',
    ];

    /*
    | Returns ['source' => 'search', 'host' => 'google.com'].
    | $utmMedium is the ?utm_medium= value of campaign links such as newsletters.
    */
    public function classify(?string $referer, ?string $utmMedium, string $siteHost): array
    {
        $host   = $this->hostOf($referer);
        $medium = strtolower((string) $utmMedium);

        $byMedium = match (true) {
            in_array($medium, ['email', 'newsletter'], true)      => 'email',
            in_array($medium, ['social', 'social-media'], true)   => 'social',
            in_array($medium, ['cpc', 'organic', 'search'], true) => 'search',
            default                                               => null,
        };

        if ($byMedium) {
            return ['source' => $byMedium, 'host' => $host];
        }

        if (! $host) {
            return ['source' => 'direct', 'host' => null];
        }

        if ($host === $this->stripWww($siteHost)) {
            return ['source' => 'internal', 'host' => null];   // came from another page of this site
        }

        foreach (self::PATTERNS as $source => $pattern) {
            if (preg_match($pattern, $host)) {
                return ['source' => $source, 'host' => $host];
            }
        }

        return ['source' => 'other', 'host' => $host];
    }

    private function hostOf(?string $url): ?string
    {
        if (! $url) {
            return null;
        }

        $host = parse_url($url, PHP_URL_HOST);

        return $host ? mb_substr($this->stripWww($host), 0, 120) : null;
    }

    private function stripWww(string $host): string
    {
        return preg_replace('/^www\./', '', strtolower($host));
    }
}
