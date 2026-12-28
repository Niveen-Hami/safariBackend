<?php

return [

    // The first palette is what the site looks like until somebody changes it.
    'palettes' => [
        'kilim' => [
            'dark' => '#0b2622', 'button' => '#a63a26', 'accent' => '#e6b44a', 'section' => '#2b4a73',
            'page' => '#fbfaf7', 'panel' => '#f3eee3', 'ink' => '#16302c',
        ],
        'pomegranate' => [
            'dark' => '#3a1120', 'button' => '#8c2f4b', 'accent' => '#e9b872', 'section' => '#434f26',
            'page' => '#fdf9f5', 'panel' => '#f5e9df', 'ink' => '#33151f',
        ],
        'lake' => [
            'dark' => '#0c2f3f', 'button' => '#0f6b76', 'accent' => '#f0c56a', 'section' => '#7a3b2a',
            'page' => '#f8fbfa', 'panel' => '#e6efec', 'ink' => '#123039',
        ],
        'walnut' => [
            'dark' => '#2b1d14', 'button' => '#8a4b1f', 'accent' => '#ddb668', 'section' => '#31493c',
            'page' => '#fcf9f3', 'panel' => '#efe5d4', 'ink' => '#33251a',
        ],
        'spring' => [
            'dark' => '#1f3517', 'button' => '#a8402f', 'accent' => '#f0cd5b', 'section' => '#3b6331',
            'page' => '#fbfbf4', 'panel' => '#eef0dc', 'ink' => '#22331c',
        ],
    ],

    'governorates' => ['duhok' => '#5d6b30', 'erbil' => '#a63a26', 'sulaymaniyah' => '#2b4a73', 'halabja' => '#8c2f4b'],

    // Homepage sections in their usual order, each one a view in resources/views/home.
    'sections' => ['governorates', 'season', 'picks', 'businesses', 'ways', 'app'],

    // Pages the two homepage links can lead to.
    'targets' => [
        'map' => 'map', 'destinations' => 'destinations.index', 'governorates' => 'governorates.index',
        'experiences' => 'experiences.index', 'businesses' => 'businesses.index', 'about' => 'about', 'contact' => 'contact',
    ],

];
