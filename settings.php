<?php
// Set deployment secrets in the server environment, not in this source file.
$admin = ['session_lifetime' => 3600];
$user = getenv('PORTFOLIO_ADMIN_USER');
$hash = getenv('PORTFOLIO_ADMIN_PASSWORD_HASH');
if ($user && $hash && password_get_info($hash)['algo']) {
    $admin['default_username'] = $user;
    $admin['default_hash'] = $hash;
}
return [
    'inquiry_email' => getenv('PORTFOLIO_INQUIRY_EMAIL') ?: '',
    'whatsapp' => ['number' => getenv('PORTFOLIO_WHATSAPP') ?: '', 'display' => getenv('PORTFOLIO_WHATSAPP_DISPLAY') ?: ''],
    'payment_accounts' => [],
    'services' => array (
    'Logo Design' => 
    array (
      'name' => 'Logo Design',
      'price_pkr' => 3500,
      'price_usd' => 25,
      'description' => 'Crests, minimalist marks, mascot or vintage vector emblems with source files.',
      'delivery' => '24-48 Hours',
    ),
    'Social Media Post Design' => 
    array (
      'name' => 'Social Media Post Design',
      'price_pkr' => 1500,
      'price_usd' => 10,
      'description' => 'Eye-catching Instagram, Facebook & LinkedIn posts and carousel graphics.',
      'delivery' => '24 Hours',
    ),
    'YouTube Thumbnail Design' => 
    array (
      'name' => 'YouTube Thumbnail Design',
      'price_pkr' => 1200,
      'price_usd' => 8,
      'description' => 'High-CTR, vibrant, click-worthy YouTube thumbnails optimized for views.',
      'delivery' => '12-24 Hours',
    ),
    'Banner Design' => 
    array (
      'name' => 'Banner Design',
      'price_pkr' => 2000,
      'price_usd' => 15,
      'description' => 'Headers for YouTube, LinkedIn, X/Twitter, website hero banners or print flex.',
      'delivery' => '24 Hours',
    ),
    'Business Card Design' => 
    array (
      'name' => 'Business Card Design',
      'price_pkr' => 1500,
      'price_usd' => 10,
      'description' => 'Double-sided luxury business card with print-ready CMYK 300 DPI files.',
      'delivery' => '24 Hours',
    ),
    'Branding Design' => 
    array (
      'name' => 'Branding Design',
      'price_pkr' => 8000,
      'price_usd' => 55,
      'description' => 'Full identity system: Logo, color palette, typography guide, stationery & mockups.',
      'delivery' => '3-5 Days',
    ),
    'Custom Graphic Design' => 
    array (
      'name' => 'Custom Graphic Design',
      'price_pkr' => 2500,
      'price_usd' => 20,
      'description' => 'Any personalized vector artwork, photo retouching, vectorization or custom request.',
      'delivery' => 'Custom Timeline',
    ),
  ),
    'admin' => $admin,
    'formsubmit_token' => getenv('PORTFOLIO_FORMSUBMIT_TOKEN') ?: '',
];