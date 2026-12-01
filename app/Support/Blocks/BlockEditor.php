<?php

namespace App\Support\Blocks;

use Illuminate\Support\Str;

/**
 * Turns a block tree into a flat, ordered list of the editable pieces of
 * content (for the admin form) and merges edits back into the tree.
 * Layout (containers, spacing, CSS) is left untouched.
 */
class BlockEditor
{
    /** Block types that appear in the content editor. */
    public const EDITABLE = [
        'heading', 'text', 'button', 'image', 'icon_box', 'image_box', 'icon_list', 'counter',
        'accordion', 'testimonials', 'video', 'map', 'social_icons', 'html', 'image_carousel',
        'gallery', 'downloads', 'post_grid',
    ];

    public const LABELS = [
        'heading' => 'Heading', 'text' => 'Text', 'button' => 'Button', 'image' => 'Image',
        'icon_box' => 'Icon box', 'image_box' => 'Info box', 'icon_list' => 'List', 'counter' => 'Counter',
        'accordion' => 'FAQ / accordion', 'testimonials' => 'Testimonials', 'video' => 'Video',
        'map' => 'Map', 'social_icons' => 'Social links', 'html' => 'HTML', 'image_carousel' => 'Logo / image carousel',
        'gallery' => 'Photo gallery', 'downloads' => 'Document library', 'post_grid' => 'Latest news',
    ];

    public static function flatten(?array $tree): array
    {
        $out = [];
        $walk = function (array $nodes) use (&$walk, &$out) {
            foreach ($nodes as $n) {
                $type = $n['type'] ?? '';
                if ($type === 'container') {
                    $walk($n['children'] ?? []);

                    continue;
                }
                if (! in_array($type, self::EDITABLE, true)) {
                    continue;
                }
                $s = $n['settings'] ?? [];
                $row = ['block_id' => $n['id'], 'type' => $type] + $s;
                // links are edited as two plain fields
                if (array_key_exists('link', $s)) {
                    $row['link_url'] = $s['link']['url'] ?? null;
                    $row['link_new_tab'] = (bool) ($s['link']['new_tab'] ?? false);
                    unset($row['link']);
                }
                foreach (['items'] as $listKey) {
                    if (isset($row[$listKey]) && is_array($row[$listKey])) {
                        $row[$listKey] = array_map(function ($i) {
                            if (is_array($i) && array_key_exists('link', $i)) {
                                $i['link_url'] = $i['link']['url'] ?? null;
                                unset($i['link']);
                            }

                            return $i;
                        }, $row[$listKey]);
                    }
                }
                $out[] = $row;
            }
        };
        $walk($tree ?? []);

        return $out;
    }

    /** Merge edited rows (as produced by flatten()) back into the tree. */
    public static function apply(?array $tree, array $rows): array
    {
        $byId = [];
        foreach ($rows as $r) {
            if (! empty($r['block_id'])) {
                $byId[$r['block_id']] = $r;
            }
        }

        $walk = function (array $nodes) use (&$walk, $byId) {
            foreach ($nodes as &$n) {
                if (($n['type'] ?? '') === 'container') {
                    $n['children'] = $walk($n['children'] ?? []);

                    continue;
                }
                $r = $byId[$n['id'] ?? ''] ?? null;
                if (! $r) {
                    continue;
                }
                $s = $n['settings'] ?? [];
                foreach ($r as $k => $v) {
                    if (in_array($k, ['block_id', 'type', 'link_url', 'link_new_tab'], true)) {
                        continue;
                    }
                    // forms turn empty strings into null – keep the stored value as it was
                    if ($v === null && ($s[$k] ?? null) === '') {
                        continue;
                    }
                    if ($k === 'items' && is_array($v)) {
                        $old = array_values($s['items'] ?? []);
                        $v = array_values(array_map(function ($i, $idx) use ($old) {
                            if (is_array($i) && array_key_exists('link_url', $i)) {
                                $i['link'] = ($i['link_url'] ?? '') !== '' ? ['url' => $i['link_url'], 'new_tab' => (bool) preg_match('#^https?://#', (string) $i['link_url'])] : null;
                                unset($i['link_url']);
                            }
                            // same empty-string rule as above, per list item
                            if (is_array($i) && isset($old[$idx]) && is_array($old[$idx])) {
                                foreach ($i as $ik => $iv) {
                                    if ($iv === null && ($old[$idx][$ik] ?? null) === '') {
                                        $i[$ik] = '';
                                    }
                                }
                                if (array_key_exists('link', $i) && $i['link'] === null && ! array_key_exists('link', $old[$idx])) {
                                    unset($i['link']);
                                }
                            }

                            return $i;
                        }, $v, array_keys(array_values($v))));
                    }
                    $s[$k] = $v;
                }
                if (array_key_exists('link_url', $r)) {
                    $s['link'] = ($r['link_url'] ?? '') !== '' ? ['url' => $r['link_url'], 'new_tab' => (bool) ($r['link_new_tab'] ?? false)] : null;
                }
                $n['settings'] = $s;
            }

            return $nodes;
        };

        return $walk($tree ?? []);
    }

    /** Short description of a row for the collapsed editor view. */
    public static function summary(array $row): string
    {
        $type = $row['type'] ?? '';
        $text = match ($type) {
            'heading', 'icon_box', 'image_box', 'counter' => $row['title'] ?? '',
            'text', 'html' => strip_tags((string) ($row['html'] ?? '')),
            'button' => $row['text'] ?? '',
            'image' => basename((string) ($row['src'] ?? '')),
            'icon_list', 'accordion', 'testimonials', 'social_icons' => count($row['items'] ?? []).' items',
            'video' => $row['url'] ?? '',
            'map' => $row['address'] ?? '',
            'image_carousel', 'gallery' => count($row['images'] ?? []).' images',
            'downloads' => 'Category: '.($row['category'] ?? 'all'),
            'post_grid' => ($row['count'] ?? 6).' latest posts',
            default => '',
        };

        return (self::LABELS[$type] ?? Str::headline($type)).': '.Str::limit(trim(preg_replace('/\s+/', ' ', html_entity_decode((string) $text))), 70);
    }
}
