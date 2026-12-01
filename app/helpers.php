<?php

use App\Models\Setting;
use App\Support\Blocks\BlockRenderer;
use Illuminate\Support\HtmlString;

if (! function_exists('nh_icon')) {
    function nh_icon(?string $icon, string $extra = ''): HtmlString
    {
        return BlockRenderer::icon($icon, $extra);
    }
}

if (! function_exists('nh_link')) {
    function nh_link(?array $link): HtmlString
    {
        return BlockRenderer::linkAttrs($link);
    }
}

if (! function_exists('nh_media')) {
    function nh_media(?string $path): string
    {
        return BlockRenderer::media($path);
    }
}

if (! function_exists('nh_url')) {
    function nh_url(?string $url): string
    {
        return BlockRenderer::url($url);
    }
}

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        try {
            return Setting::get($key, $default);
        } catch (Throwable) {
            return $default;
        }
    }
}
