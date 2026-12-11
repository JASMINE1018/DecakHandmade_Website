<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class SettingService
{
    public function all(): array
    {
        return Setting::query()->pluck('value', 'key')->all();
    }

    public function get(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }

    public static function staticQrisUrl(): ?string
    {
        $path = Setting::get('static_qris_image');

        return $path ? Storage::disk('public')->url($path) : null;
    }

    public function update(array $data, Admin $admin): void
    {
        $allowed = [
            'store_name',
            'store_phone',
            'store_address',
            'order_prefix',
            'low_stock_threshold',
            'store_note',
            'qris_mode',
        ];

        $before = $this->all();

        foreach ($allowed as $key) {
            if (array_key_exists($key, $data)) {
                Setting::put($key, $data[$key], 'store');
            }
        }

        if (! empty($data['remove_static_qris'])) {
            $oldPath = Setting::get('static_qris_image');
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
            Setting::put('static_qris_image', null, 'store');
        }

        if (($data['static_qris_image'] ?? null) instanceof UploadedFile) {
            $oldPath = Setting::get('static_qris_image');
            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }

            $path = $data['static_qris_image']->store('settings', 'public');
            Setting::put('static_qris_image', $path, 'store');
        }

        app(AuditLogService::class)->record('settings.updated', null, $before, $this->all(), $admin);
    }
}
