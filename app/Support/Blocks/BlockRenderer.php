<?php

namespace App\Support\Blocks;

use Illuminate\Support\Facades\View;
use Illuminate\Support\HtmlString;
use Throwable;

/**
 * Renders a block tree to HTML. Containers are flex boxes; every other block
 * has a Blade view in resources/views/blocks/{type}.blade.php.
 *
 * Block node shape (stored as JSON in pages.blocks / layout_parts.blocks):
 *   [
 *     'id'       => '684b29a5',   // also the CSS hook: .el-684b29a5 (rules live in pages.css)
 *     'type'     => 'container' | 'heading' | 'text' | 'image' | … | 'html',
 *     'classes'  => 'nh-e-con-full nh-e-flex …',
 *     'data'     => [...],        // front-end behaviour: animation, slideshow, slider options
 *     'wrap'     => bool,         // widget has an inner .nh-widget-container
 *     'boxed'    => bool,         // container has an inner .nh-e-con-inner
 *     'tag'      => 'div',
 *     'settings' => [...],        // editable content
 *     'children' => [...],
 *   ]
 */
class BlockRenderer
{
    /** Widget type label used in data-widget_type (kept for CSS that targets it). */
    private const WIDGET_NAMES = [
        'text' => 'text-editor', 'icon_list' => 'icon-list', 'icon_box' => 'icon-box', 'image_box' => 'image-box',
        'social_icons' => 'social-icons', 'map' => 'google_maps', 'image_carousel' => 'image-carousel',
        'accordion' => 'elementskit-accordion', 'testimonials' => 'elementskit-testimonial', 'video' => 'elementskit-video',
        'nav_menu' => 'ekit-nav-menu', 'post_grid' => 'elementskit-blog-posts',
    ];

    public static function render(?array $nodes): HtmlString
    {
        $html = '';
        foreach ($nodes ?? [] as $node) {
            $html .= static::node($node);
        }

        return new HtmlString($html);
    }

    public static function node(array $n): string
    {
        $id = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) ($n['id'] ?? ''));
        $type = $n['type'] ?? 'html';
        $data = $n['data'] ?? [];
        $animation = $data['_animation'] ?? ($data['animation'] ?? null);
        $classes = trim('nh-element el-'.$id.' '.($n['classes'] ?? '').($animation && $animation !== 'none' ? ' nh-invisible' : ''));
        $attrs = 'class="'.e($classes).'" data-id="'.e($id).'"';
        if ($data) {
            $attrs .= " data-settings='".e(json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE))."'";
        }

        if ($type === 'container') {
            $tag = in_array($n['tag'] ?? 'div', ['div', 'section', 'article', 'aside', 'header', 'footer', 'nav', 'main', 'a'], true) ? $n['tag'] : 'div';
            if ($tag === 'a' && ! empty($n['settings']['link'])) {
                $attrs .= ' href="'.e($n['settings']['link']).'"';
            }
            $inner = static::render($n['children'] ?? [])->toHtml();
            if (! empty($n['boxed'])) {
                $inner = '<div class="nh-e-con-inner">'.$inner.'</div>';
            }

            return "<{$tag} {$attrs} data-element_type=\"container\">{$inner}</{$tag}>";
        }

        $widget = self::WIDGET_NAMES[$type] ?? str_replace('_', '-', $type);
        $view = 'blocks.'.$type;
        if (! View::exists($view)) {
            $view = 'blocks.html';
        }
        try {
            $inner = view($view, ['s' => $n['settings'] ?? [], 'node' => $n, 'id' => $id])->render();
        } catch (Throwable $e) {
            report($e);
            $inner = app()->hasDebugModeEnabled() ? '<!-- block error: '.e($e->getMessage()).' -->' : '';
        }
        if (! empty($n['wrap'])) {
            $inner = '<div class="nh-widget-container">'.$inner.'</div>';
        }

        return "<div {$attrs} data-element_type=\"widget\" data-widget_type=\"".e($widget).".default\">{$inner}</div>";
    }

    /* ---------------------------------------------------------- helpers */

    /** <i> tag for a Font Awesome ("fas fa-x") or icon-pack ("icon icon-x") class. */
    public static function icon(?string $icon, string $extra = ''): HtmlString
    {
        $icon = trim((string) $icon);
        if ($icon === '') {
            return new HtmlString('');
        }

        return new HtmlString('<i aria-hidden="true" class="'.e(trim($icon.' '.$extra)).'"></i>');
    }

    /** href/target attributes for a stored link array ['url' => …, 'new_tab' => bool]. */
    public static function linkAttrs(?array $link): HtmlString
    {
        if (! $link || ($link['url'] ?? '') === '') {
            return new HtmlString('');
        }
        $a = 'href="'.e(static::url($link['url'])).'"';
        if (! empty($link['new_tab'])) {
            $a .= ' target="_blank" rel="noopener"';
        }
        if (! empty($link['lightbox'])) {
            $a .= ' data-nh-lightbox="yes"';
        }

        return new HtmlString($a);
    }

    /** Media path on the public disk ("uploads/…") or absolute URL -> URL. */
    public static function media(?string $path): string
    {
        $path = (string) $path;
        if ($path === '') {
            return '';
        }
        if (preg_match('#^(https?:)?//#', $path) || str_starts_with($path, '/')) {
            return $path;
        }

        return asset('storage/'.$path);
    }

    public static function url(?string $url): string
    {
        $url = (string) $url;
        if ($url === '' || $url[0] === '#' || preg_match('#^[a-z]+:#i', $url) || str_starts_with($url, '//')) {
            return $url;
        }

        return url($url);
    }

    /**
     * Stored page/header/footer CSS, ready to print in a <style> tag.
     * Large fixed font sizes are tied to the --nh-type setting (public/css/site.css),
     * so one number controls how big headings look across the whole site.
     */
    public static function css(?string $css): HtmlString
    {
        return new HtmlString(static::scaleFontSizes((string) $css));
    }

    /** font-size:40px  ->  font-size:calc(40px * var(--nh-type, 1))   (only sizes of 18px and up) */
    public static function scaleFontSizes(string $css): string
    {
        return preg_replace_callback(
            '/font-size\s*:\s*(\d+(?:\.\d+)?)px/i',
            fn ($m) => (float) $m[1] >= 18 ? 'font-size:calc('.$m[1].'px * var(--nh-type, 1))' : $m[0],
            $css
        );
    }
}
