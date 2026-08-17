<?php

namespace App\Support;

class Brand
{
    /**
     * The host to use when generating public-facing URLs (mail links, PDFs,
     * ToyyibPay callback URLs). Falls back to dev_domain outside production
     * so queued jobs never leak a link pointing at the wrong host.
     */
    public static function publicUrl(): string
    {
        $host = app()->environment('production')
            ? config('brand.domain')
            : (config('brand.dev_domain') ?? config('brand.domain'));
        $scheme = app()->environment('production') ? 'https' : 'http';
        $port = app()->environment('local') ? ':'.request()->getPort() : '';

        return "{$scheme}://{$host}{$port}";
    }

    public static function whatsappUrl(string $message): string
    {
        $number = preg_replace('/\D/', '', (string) config('brand.whatsapp_number'));

        return 'https://wa.me/'.$number.'?text='.rawurlencode($message);
    }
}
