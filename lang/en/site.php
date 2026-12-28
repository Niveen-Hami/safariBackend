<?php

return [
    'nav' => [
        'home' => 'Home', 'map' => 'Map', 'destinations' => 'Destinations', 'governorates' => 'Governorates',
        'experiences' => 'Experiences', 'about' => 'About', 'contact' => 'Contact',
        'menu' => 'Menu', 'close' => 'Close', 'language' => 'Language', 'skip' => 'Skip to content',
    ],
    'months' => ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
    'notice' => [
        'open' => 'Open today', 'busy' => 'Busy today', 'full' => 'Full today', 'closed' => 'Closed today',
        'until' => 'Until :time',
    ],
    'road' => ['paved' => 'Paved road', 'gravel' => 'Gravel road', 'offroad' => '4x4 only', 'footpath' => 'On foot from the car park'],
    'difficulty' => ['easy' => 'Easy', 'moderate' => 'Moderate', 'hard' => 'Demanding'],
    'sky' => [
        'local' => 'In Erbil it is :time', 'night' => 'the stars are out', 'dawn' => 'the sun is coming up',
        'day' => 'the light is good', 'dusk' => 'the sun is going down',
    ],
    'home' => [
        'to_map' => 'Open the map', 'to_list' => 'or read through the list',
        'pick_title' => 'Where are you heading?', 'pick_text' => 'Choose a governorate and its map opens.',
        'map_note' => 'Drawn by hand to show direction, not borders.',
        'places' => '{0} No places yet|{1} :count place|[2,*] :count places',
        'season_title' => 'Good to visit in :month', 'season_empty' => 'Nothing is marked for this month yet.',
        'picks_title' => 'Places we keep going back to', 'picks_all' => 'All destinations',
        'ways_title' => 'Ways to spend a day', 'ways_all' => 'All experiences',
    ],
    'filters' => [
        'title' => 'Filter', 'search' => 'Search by name', 'type' => 'Type of place', 'suits' => 'Good for', 'governorate' => 'Governorate',
        'family' => 'Families', 'child' => 'Children', 'car' => 'Reachable by car', 'free' => 'Free entry',
        'apply' => 'Show places', 'clear' => 'Clear filters', 'everywhere' => 'All governorates',
        'none' => 'No place matches these filters. Remove one and try again.',
        'found' => '{0} No places|{1} :count place|[2,*] :count places',
    ],
    'map' => [
        'title' => 'Map of Kurdistan', 'intro' => 'Every place in the guide, on one map.',
        'near' => 'Sort by distance from me', 'near_on' => 'Closest first', 'locating' => 'Finding you…',
        'denied' => 'Your browser did not share your location, so distances are hidden.',
        'you' => 'You are here', 'distance' => 'How far is it from me?', 'away' => ':km km away', 'list' => 'Places on this map', 'show_list' => 'Show list', 'show_map' => 'Show map',
        'details' => 'View details', 'straight' => 'Straight-line distance; the road is longer.',
    ],
    'place' => [
        'directions' => 'Get directions', 'share' => 'Share', 'whatsapp' => 'Send on WhatsApp', 'copy' => 'Copy link', 'copied' => 'Link copied',
        'qr' => 'Scan to open on your phone', 'about' => 'About the place', 'before' => 'Before you go', 'where' => 'Where it is',
        'gallery' => 'Photos and video', 'open_photo' => 'Open photo', 'play' => 'Play video', 'prev' => 'Previous', 'next' => 'Next',
        'nearby' => 'Close by', 'on_map' => 'See on the map', 'governorate' => 'Governorate', 'type' => 'Type', 'best' => 'Best time',
        'hours' => 'Opening hours', 'fee' => 'Entry', 'free' => 'Free', 'visit' => 'Time needed', 'road' => 'Road', 'elevation' => 'Altitude',
        'family' => 'Families', 'child' => 'Children', 'car' => 'By car', 'yes' => 'Yes', 'no' => 'No', 'amenities' => 'On site', 'contact' => 'Contact',
        'phone' => 'Phone', 'website' => 'Website', 'metres' => ':n m', 'minutes' => ':n min', 'hours_n' => ':n h', 'months' => 'Months',
        'part_of' => 'Part of',
    ],
    'governorates' => ['title' => 'The four governorates', 'intro' => 'Each one has its own weather, its own roads and its own way of making tea.', 'open' => 'Open the map', 'empty' => 'No places are published here yet.'],
    'destinations' => ['title' => 'Destinations', 'intro' => 'Filter by what matters on the day: who is coming, which road you can drive, what it costs.'],
    'experiences' => [
        'title' => 'Experiences', 'intro' => 'Routes and days out that join a few places together.', 'duration' => 'Duration', 'difficulty' => 'Effort',
        'season' => 'Season', 'packing' => 'What to bring', 'stops' => 'Stops on the way', 'empty' => 'No experiences are published yet.',
    ],
    'contact' => [
        'title' => 'Write to us', 'intro' => 'A wrong pin, a closed road, a place we missed: tell us and we will check it.',
        'name' => 'Name', 'email' => 'Email', 'message' => 'Message', 'send' => 'Send message',
        'sent' => 'Thank you. Your message has arrived and we will answer by email.',
        'errors' => [
            'name' => 'Please write your name.', 'email' => 'Please write a valid email address.',
            'message' => 'Please write a message of at least 10 characters.', 'long' => 'This is too long.',
        ],
    ],
    'footer' => ['explore' => 'Explore', 'site' => 'Safari Kurdistan', 'made' => 'Map data © OpenStreetMap contributors'],
    'errors' => ['404_title' => 'This path ends here', '404_text' => 'The page you are looking for has moved or never existed.', 'home' => 'Back to the start'],
];
