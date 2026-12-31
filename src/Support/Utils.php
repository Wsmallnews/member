<?php

namespace Wsmallnews\Member\Support;

use Wsmallnews\Member\Exceptions\MemberException;

/**
 * Utility class for Member package configuration and helpers.
 */
class Utils
{
    /**
     * Get configuration value.
     *
     * @param  string|null  $name  Configuration key (dot notation)
     * @param  mixed  $default  Default value if not found
     */
    public static function getConfig(?string $name = null, mixed $default = null): mixed
    {
        $config = config('sn.member');

        return $name ? (data_get($config, $name) ?? $default) : $config;
    }

    /**
     * Get model class by name.
     *
     * @param  string  $name  Model name (e.g., 'post', 'navigation')
     * @param  bool  $shouldException  Whether to throw exception if not found
     *
     * @throws MemberException
     */
    public static function getModel(string $name, bool $shouldException = true): ?string
    {
        $model = self::getConfig('models')[$name] ?? null;

        if (blank($model) && $shouldException) {
            throw new MemberException("Model {$name} not found.");
        }

        return $model;
    }

    /**
     * Get Member model class.
     *
     * @return class-string<Models\Member>
     */
    public static function getMemberModel(): string
    {
        return static::getModel('member');
    }
}
