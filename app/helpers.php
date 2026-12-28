<?php

use App\Models\SiteText;

if (! function_exists('site_text')) {
    function site_text(string $key): string
    {
        return SiteText::read($key);
    }
}
