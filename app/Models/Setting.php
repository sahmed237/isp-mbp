<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;

class Setting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'type',
    ];

    /**
     * Helper to get a setting value with automatic type casting
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::where('key', $key)->first();
        if (! $setting) {
            return $default;
        }

        $value = $setting->value;

        return match ($setting->type) {
            'boolean' => (bool) $value,
            'integer' => (int) $value,
            'float', 'numeric' => (float) $value,
            default => $value,
        };
    }

    /**
     * Helper to set or create a setting value without corrupting existing group/type
     */
    public static function set(string $key, mixed $value, ?string $group = null, ?string $type = null): self
    {
        $setting = static::where('key', $key)->first();
        $strValue = is_bool($value) ? ($value ? '1' : '0') : (string) $value;

        if ($setting) {
            $updateData = ['value' => $strValue];
            if ($group !== null) {
                $updateData['group'] = $group;
            }
            if ($type !== null) {
                $updateData['type'] = $type;
            }
            $setting->update($updateData);

            return $setting;
        }

        // Infer group and type for new settings
        $inferredGroup = $group ?? (
            str_starts_with($key, 'paystack_') || str_starts_with($key, 'monnify_') || str_starts_with($key, 'zainpay_')
                ? 'payments'
                : (str_starts_with($key, 'mail_') ? 'email' : (str_starts_with($key, 'notify_') || str_starts_with($key, 'sms_') ? 'notifications' : 'general'))
        );

        $inferredType = $type ?? (
            is_bool($value) || str_ends_with($key, '_active') || str_ends_with($key, '_live')
                ? 'boolean'
                : 'string'
        );

        return static::create([
            'key' => $key,
            'value' => $strValue,
            'group' => $inferredGroup,
            'type' => $inferredType,
        ]);
    }

    /**
     * Get company/ISP identity details from settings with sensible fallbacks
     *
     * @return array{name: string, company_name: string, address: string, phone: string, email: string, bank_name: string, bank_account_name: string, bank_account_number: string}
     */
    public static function getCompanyInfo(): array
    {
        $name = (string) (static::get('company_legal_name') ?: static::get('website_brand_name') ?: static::get('platform_name') ?: static::get('company_name') ?: 'Trustdata Broadband');

        return [
            'name' => $name,
            'company_name' => $name,
            'address' => (string) (static::get('website_address') ?: static::get('address') ?: static::get('company_address') ?: 'Trustdata Compliance Hub, Abuja, Nigeria'),
            'phone' => (string) (static::get('website_phone') ?: static::get('contact_phone') ?: static::get('company_phone') ?: '+234 800 878 7832'),
            'email' => (string) (static::get('website_email') ?: static::get('support_email') ?: static::get('company_email') ?: static::get('mail_from_address') ?: 'support@trustdata.ng'),
            'bank_name' => (string) (static::get('bank_name') ?: 'Zenith Bank PLC'),
            'bank_account_name' => (string) (static::get('bank_account_name') ?: $name),
            'bank_account_number' => (string) (static::get('bank_account_number') ?: '1012345678'),
        ];
    }

    /**
     * Ensure public website settings exist in the `website` group for Admin editing.
     */
    public static function ensureWebsiteDefaults(): void
    {
        $defaults = [
            'website_brand_name' => ['value' => 'Trustdata Broadband', 'type' => 'string'],
            'website_tagline' => ['value' => 'High-Speed Fibre, PPPoE & Enterprise Wireless Broadband', 'type' => 'string'],
            'website_hero_title' => ['value' => 'Uninterrupted Fibre & Broadband Built for Speed.', 'type' => 'string'],
            'website_hero_subtitle' => ['value' => 'Experience ultra-low latency FTTH Fibre, PPPoE home broadband, dedicated business links, and instant Wi-Fi hotspot vouchers backed by 24/7 NOC support.', 'type' => 'string'],
            'website_phone' => ['value' => (string) (static::get('contact_phone') ?: '+234 800 878 7832'), 'type' => 'string'],
            'website_whatsapp' => ['value' => (string) (static::get('contact_phone') ?: '+234 800 878 7832'), 'type' => 'string'],
            'website_email' => ['value' => (string) (static::get('support_email') ?: 'support@trustdata.ng'), 'type' => 'string'],
            'website_address' => ['value' => (string) (static::get('company_address') ?: static::get('address') ?: 'Plot 102, Trustdata Compliance Hub, Central Business District, Abuja, Nigeria'), 'type' => 'string'],
            'website_office_hours' => ['value' => 'Mon – Sat: 8:00 AM – 6:00 PM WAT (24/7 NOC Support)', 'type' => 'string'],
            'website_coverage_areas' => ['value' => 'Abuja FCT, Lagos, Kano, Yola, Kaduna & Major Estates', 'type' => 'string'],
            'website_facebook_url' => ['value' => '', 'type' => 'string'],
            'website_twitter_url' => ['value' => '', 'type' => 'string'],
            'website_instagram_url' => ['value' => '', 'type' => 'string'],
            'website_linkedin_url' => ['value' => '', 'type' => 'string'],
        ];

        foreach ($defaults as $key => $meta) {
            static::firstOrCreate(
                ['key' => $key],
                ['value' => $meta['value'], 'group' => 'website', 'type' => $meta['type']]
            );
        }
    }

    /**
     * Get public-facing website configuration values set from Admin Settings.
     *
     * @return array<string, string>
     */
    public static function getWebsiteInfo(): array
    {
        $company = static::getCompanyInfo();
        $siteSettings = static::where('group', 'website')->pluck('value', 'key')->all();

        return [
            'brand_name' => (string) (($siteSettings['website_brand_name'] ?? '') ?: $company['name']),
            'tagline' => (string) (($siteSettings['website_tagline'] ?? '') ?: 'High-Speed Fibre, PPPoE & Enterprise Wireless Broadband'),
            'hero_title' => (string) (($siteSettings['website_hero_title'] ?? '') ?: 'Uninterrupted Fibre & Broadband Built for Speed.'),
            'hero_subtitle' => (string) (($siteSettings['website_hero_subtitle'] ?? '') ?: 'Experience ultra-low latency FTTH Fibre, PPPoE home broadband, dedicated business links, and instant Wi-Fi hotspot vouchers backed by 24/7 NOC support.'),
            'phone' => (string) (($siteSettings['website_phone'] ?? '') ?: $company['phone']),
            'whatsapp' => (string) (($siteSettings['website_whatsapp'] ?? '') ?: $company['phone']),
            'email' => (string) (($siteSettings['website_email'] ?? '') ?: $company['email']),
            'address' => (string) (($siteSettings['website_address'] ?? '') ?: $company['address']),
            'office_hours' => (string) (($siteSettings['website_office_hours'] ?? '') ?: 'Mon – Sat: 8:00 AM – 6:00 PM WAT (24/7 NOC Support)'),
            'coverage_areas' => (string) (($siteSettings['website_coverage_areas'] ?? '') ?: 'Abuja FCT, Lagos, Kano, Yola, Kaduna & Major Estates'),
            'currency_symbol' => (string) (static::get('currency_symbol', '₦') ?: '₦'),
            'facebook_url' => (string) ($siteSettings['website_facebook_url'] ?? ''),
            'twitter_url' => (string) ($siteSettings['website_twitter_url'] ?? ''),
            'instagram_url' => (string) ($siteSettings['website_instagram_url'] ?? ''),
            'linkedin_url' => (string) ($siteSettings['website_linkedin_url'] ?? ''),
        ];
    }

    /**
     * Apply email settings (/settings?group=email) to Laravel config dynamically at runtime.
     */
    public static function configureMailer(): void
    {
        $emailSettings = static::where('group', 'email')->pluck('value', 'key')->all();

        if (empty($emailSettings)) {
            return;
        }

        $host = ! empty($emailSettings['mail_host']) ? trim((string) $emailSettings['mail_host']) : (string) config('mail.mailers.smtp.host', '127.0.0.1');
        $port = ! empty($emailSettings['mail_port']) ? (int) $emailSettings['mail_port'] : (int) config('mail.mailers.smtp.port', 587);
        $encryption = ! empty($emailSettings['mail_encryption']) ? strtolower(trim((string) $emailSettings['mail_encryption'])) : 'tls';
        $scheme = ($port === 465 || in_array($encryption, ['ssl', 'smtps'], true)) ? 'smtps' : 'smtp';
        $username = ! empty($emailSettings['mail_username']) ? trim((string) $emailSettings['mail_username']) : config('mail.mailers.smtp.username');
        $password = ! empty($emailSettings['mail_password']) ? (string) $emailSettings['mail_password'] : config('mail.mailers.smtp.password');
        $fromAddress = ! empty($emailSettings['mail_from_address']) ? trim((string) $emailSettings['mail_from_address']) : (string) config('mail.from.address', 'no-reply@isp-mbp.local');
        $fromName = ! empty($emailSettings['mail_from_name']) ? trim((string) $emailSettings['mail_from_name']) : (string) config('mail.from.name', 'ISP Billing Team');

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.transport' => 'smtp',
            'mail.mailers.smtp.scheme' => $scheme,
            'mail.mailers.smtp.host' => $host,
            'mail.mailers.smtp.port' => $port,
            'mail.mailers.smtp.encryption' => $encryption === 'none' ? null : $encryption,
            'mail.mailers.smtp.username' => $username,
            'mail.mailers.smtp.password' => $password,
            'mail.from.address' => $fromAddress,
            'mail.from.name' => $fromName,
        ]);

        Mail::purge('smtp');
    }

    /**
     * Get all settings as a key-value array
     */
    public static function getAllSettings(): array
    {
        return static::all()->pluck('value', 'key')->toArray();
    }
}
