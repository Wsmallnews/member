<?php

namespace Wsmallnews\Member\Filament;

use Wsmallnews\Member\Filament\Resources\Members\MemberResource;
use Wsmallnews\Support\Filament\Resources\ResourceBundle;

/**
 * Panel components of the member package, registered as one unit by a site-owning plugin.
 */
final class MemberBundle extends ResourceBundle
{
    public static function make(): static
    {
        return parent::make()
            ->resources([
                MemberResource::class,
            ]);
    }
}
