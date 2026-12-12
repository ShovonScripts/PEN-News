<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleService
{
    public function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = ! empty($title) ? Str::slug($title) : '';
        if (empty($slug)) {
            $slug = 'article-'.Str::random(8);

            return $slug;
        }

        $originalSlug = $slug;
        $count = 1;

        while ($this->slugExists($slug, $ignoreId)) {
            $slug = $originalSlug.'-'.$count;
            $count++;
        }

        return $slug;
    }

    private function slugExists(string $slug, ?int $ignoreId): bool
    {
        $query = Article::where('slug', $slug);
        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        return $query->exists();
    }

    public function calculateReadingTime(string $html): int
    {
        $text = strip_tags($html);
        $words = preg_split('/\s+/u', trim($text));
        $wordCount = count($words);
        $minutes = (int) ceil($wordCount / 200);

        return max(1, $minutes);
    }

    /**
     * Strip dangerous tags, event-handler attributes, and unsafe URI schemes
     * from editor-submitted HTML while preserving standard formatting markup.
     */
    public function sanitizeHtml(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new \DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML('<?xml encoding="utf-8" ?><div id="__sanitize_root__">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $blockedTags = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'svg', 'math', 'meta', 'link', 'base'];
        foreach ($blockedTags as $tag) {
            $nodes = $dom->getElementsByTagName($tag);
            for ($i = $nodes->length - 1; $i >= 0; $i--) {
                $node = $nodes->item($i);
                $node?->parentNode?->removeChild($node);
            }
        }

        $xpath = new \DOMXPath($dom);
        foreach ($xpath->query('//@*') as $attr) {
            $name = strtolower($attr->nodeName);
            $value = trim($attr->nodeValue);

            if (str_starts_with($name, 'on') || $name === 'srcdoc') {
                $attr->ownerElement?->removeAttributeNode($attr);

                continue;
            }

            if (in_array($name, ['href', 'src', 'action', 'formaction', 'poster'], true)) {
                $normalized = preg_replace('/[\x00-\x20\x7f]+/', '', strtolower($value));
                if (preg_match('/^(javascript|vbscript|data):/i', $normalized ?? '')) {
                    $attr->ownerElement?->removeAttributeNode($attr);
                }
            }
        }

        $root = $dom->getElementById('__sanitize_root__');
        if (! $root) {
            return '';
        }

        $clean = '';
        foreach ($root->childNodes as $child) {
            $clean .= $dom->saveHTML($child);
        }

        return $clean;
    }
}
