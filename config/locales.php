<?php

return [

    // The first one is the default and the language every other one falls back to.
    'supported' => [
        'en' => ['name' => 'English', 'short' => 'EN', 'dir' => 'ltr', 'hreflang' => 'en', 'og' => 'en_US'],
        'ar' => ['name' => 'العربية', 'short' => 'ع', 'dir' => 'rtl', 'hreflang' => 'ar', 'og' => 'ar_IQ'],
        'ckb' => ['name' => 'کوردیی ناوەندی', 'short' => 'سۆ', 'dir' => 'rtl', 'hreflang' => 'ku-Arab', 'og' => 'cb_IQ'],
        'kmr' => ['name' => 'Kurmancî', 'short' => 'KU', 'dir' => 'ltr', 'hreflang' => 'ku-Latn', 'og' => 'ku_TR'],
    ],

    'admin' => ['en', 'ar'],

];
