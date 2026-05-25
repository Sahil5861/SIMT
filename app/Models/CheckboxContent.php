<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class CheckboxContent extends Model
{
    protected $table = 'checkbox_contents';

    protected $fillable = [
        'key',
        'title',
        'content',
        'is_active',
    ];

    public static function getContent(string $key, string $fallback): string
    {
        if (!Schema::hasTable('checkbox_contents')) {
            return $fallback;
        }

        $content = self::where('key', $key)
            ->where('is_active', 1)
            ->value('content');

        return self::replacePlaceholders(!empty($content) ? $content : $fallback);
    }

    private static function replacePlaceholders(string $content): string
    {
        return str_replace(
            ['{{CHECKBOX_NAME}}', '{{PRIVACY_POLICY_URL}}'],
            [env('CHECKBOX_NAME'), route('privacy-policy')],
            $content
        );
    }
}
