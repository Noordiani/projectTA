<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppInfo extends Model
{
    protected $table = 'app_infos';
    protected $fillable = ['key', 'value'];

    public static function get($key, $default = null)
    {
        $record = self::where('key', $key)->first();
        return $record ? $record->value : $default;
    }

    public static function set($key, $value)
    {
        self::updateOrCreate(['key' => $key], ['value' => $value]);
    }
}