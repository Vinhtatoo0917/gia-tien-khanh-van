<?php

return [
    'cloud_name'    => env('CLOUDINARY_CLOUD_NAME', ''),
    'api_key'       => env('CLOUDINARY_API_KEY', ''),
    'api_secret'    => env('CLOUDINARY_API_SECRET', ''),
    'upload_preset' => env('CLOUDINARY_UPLOAD_PRESET', ''),
    'folder'        => env('CLOUDINARY_FOLDER', 'gia-tien-khanh-van'),
    'admin_path'    => env('ADMIN_SECRET_PATH', 'quan-tri-noi-bo-kv'),
];
