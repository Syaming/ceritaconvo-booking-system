<?php

return [
    /*
    | Admin lives on its own subdomain so its session cookie never touches
    | the public storefront domain. In production this is admin.ceritaconvo.com;
    | locally it's admin.localhost (see .env BRAND_ADMIN_DEV_DOMAIN).
    */
    'admin_domain' => env('APP_ENV') === 'production'
        ? env('ADMIN_DOMAIN', 'admin.ceritaconvo.com')
        : env('BRAND_ADMIN_DEV_DOMAIN', 'admin.localhost'),

    'name' => 'CeritaConvo',
    'legal_name' => 'CeritaConvo Photography',
    'domain' => 'ceritaconvo.com',
    'dev_domain' => 'ceritaconvo.localhost',
    'tagline' => 'Capture your convocation moments',
    'document_prefix' => 'CC',
    'booking_mode' => 'slotted',
    'primary_color' => '#FBBC04',
    'secondary_color' => '#f59e0b',
    'mail_from_name' => 'CeritaConvo',
    'mail_from_address' => 'hello@ceritaconvo.com',
    'reply_to_address' => null,
    'whatsapp_number' => '+60123456789',
    'instagram_handle' => 'ceritaconvo',
    'tiktok_handle' => 'ceritaconvo',
    'bank_name' => 'Maybank',
    'bank_account_no' => '1234 5678 9012',
    'bank_account_holder' => 'CeritaConvo Photography',
    'quotation_validity_days' => 7,
    'payment_hold_hours' => 48,
    'lead_days' => 3,
    'deposit_percent' => 30,
    'default_terms' => implode("\n", [
        'Grouping and Personal packages do not include transportation charges.',
        'Date/time changes can be made up to 1 week before the photoshoot day, subject to the photographer\'s availability.',
        'All edits follow the editor\'s style.',
        'Edited photos are ready within 7-21 days after the photoshoot.',
        'All edited photos are delivered via Google Photos.',
        'A RM50 deposit (non-refundable) will be deducted from the full payment.',
        'The balance payment must be settled 1 day before the photoshoot session.',
        'RAW files are not provided to clients.',
        'Not responsible for rain or emergencies on the day — the available options are to change the date or location.',
    ]),
    'address' => 'Shah Alam, Selangor',
    'business_reg_no' => null,
    'logo_path' => null,
    'logo_dark_path' => null,
    'favicon_path' => null,
    'og_image_path' => null,
    'duitnow_qr_path' => null,
];
