<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    // Lấy giá trị setting theo key, có thể truyền giá trị mặc định
    // Dùng: Setting::get('site_name', 'Beautify Shop')
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}
