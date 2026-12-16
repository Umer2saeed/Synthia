<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SanitizationService
{
    // Reused across the entire request lifecycle to avoid ~30ms Purifier boot per call.
    private static ?\HTMLPurifier $richTextPurifier = null;

    public function cleanText(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        // Remove <script> and <style> blocks (including content) in a single pass before stripping tags.
        $clean = preg_replace('/<(script|style)\b[^>]*>.*?<\/\1>/is', '', $value);
        $clean = html_entity_decode($clean, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        return Str::squish(strip_tags($clean));
    }

    public function cleanRichText(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        try {
            return $this->getRichTextPurifier()->purify($html);
        } catch (\Throwable $e) {
            Log::warning('SanitizationService: rich text purifier failed', [
                'error' => $e->getMessage(),
            ]);

            return $this->fallbackRichTextClean($html);
        }
    }

    private function getRichTextPurifier(): \HTMLPurifier
    {
        if (self::$richTextPurifier !== null) {
            return self::$richTextPurifier;
        }

        $cacheDir = storage_path('framework/cache/purifier');
        if (! is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('HTML.Allowed',
            'p,br,strong,b,em,i,u,s,strike,' .
            'h2,h3,h4,' .
            'ul,ol,li,' .
            'blockquote,pre,code,' .
            'img[src|alt|title|width|height],' .
            'a[href|title|target|rel],' .
            'hr,div[class],span[class],' .
            'table,thead,tbody,tr,th,td'
        );
        $config->set('HTML.ForbiddenElements', 'script,style,iframe,object,embed,form,input');
        $config->set('HTML.ForbiddenAttributes', 'onclick,onload,onerror,onmouseover,javascript:*');
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('CSS.AllowedProperties', []);
        $config->set('AutoFormat.AutoParagraph', false);
        $config->set('AutoFormat.RemoveEmpty', true);
        $config->set('Cache.SerializerPath', $cacheDir);

        return self::$richTextPurifier = new \HTMLPurifier($config);
    }

    private function fallbackRichTextClean(string $value): string
    {
        $clean = preg_replace('/<(script|style|iframe|object|embed|applet)\b[^>]*>.*?<\/\1>/is', '', $value);
        $clean = preg_replace('/\bon\w+\s*=\s*(?:["\'][^"\']*["\']|[^\s>]*)/i', '', $clean);
        $clean = preg_replace('/\b(href|src|action)\s*=\s*["\']?\s*(javascript|data|vbscript):[^"\'>\s]*/i', '', $clean);

        $allowedTags = '<p><br><strong><b><em><i><u><s><strike>'
            . '<h2><h3><h4><blockquote><pre><code>'
            . '<ul><ol><li><a><img><table><thead><tbody><tr><th><td>'
            . '<hr><span><div>';

        return strip_tags($clean, $allowedTags);
    }

    public function cleanComment(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        try {
            if (function_exists('clean')) {
                $cleaned = clean($value, 'comment');

                if (trim($cleaned) === '' && trim($value) !== '') {
                    return $this->fallbackCommentClean($value);
                }

                return $cleaned;
            }
        } catch (\Throwable $e) {
            Log::warning('SanitizationService: comment purifier failed', [
                'error' => $e->getMessage(),
            ]);
        }

        return $this->fallbackCommentClean($value);
    }

    private function fallbackCommentClean(string $value): string
    {
        $clean = preg_replace('/<script\b[^>]*>.*?<\/script>/is', '', $value);
        $clean = preg_replace('/\bon\w+\s*=\s*["\'][^"\']*["\']/i', '', $clean);

        return trim(strip_tags($clean, '<b><strong><em><i><a><code>'));
    }

    public function cleanSearch(?string $value, int $maxLength = 100): string
    {
        return Str::limit($this->cleanText($value), $maxLength, '');
    }

    public function cleanUsername(?string $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }

        return strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', strip_tags(trim($value))));
    }

    public function cleanUrl(?string $value): string
    {
        if ($value === null || trim($value) === '') {
            return '';
        }

        $clean = trim($value);

        if (preg_match('/^(javascript|data|vbscript):/i', $clean)) {
            return '';
        }

        return filter_var($clean, FILTER_VALIDATE_URL) ? $clean : '';
    }
}
