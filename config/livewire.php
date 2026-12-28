<?php

return [

    // Clips from a phone are larger than Livewire's 12 MB default.
    'temporary_file_upload' => [
        'disk' => env('LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK'),
        'rules' => ['required', 'file', 'max:40960'],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => ['png', 'jpg', 'jpeg', 'webp', 'mp4'],
        'max_upload_time' => 10,
        'cleanup' => true,
    ],

];
