# Wsmallnews Member

Member management for Filament: wraps the User model as a tenant-aware member entity, with status enforcement and admin resource.

## Installation

```bash
composer require wsmallnews/member
php artisan vendor:publish --tag="member-migrations"
php artisan migrate
php artisan vendor:publish --tag="member-config"
```

## Base Member model

`Wsmallnews\Member\Models\Member` only provides the core member identity:

- `SupportModel` tenant scopes
- `HasSnIdentifiable` / `HasSnSubject`
- `HasActivityLog`, `IdentifiableSubject`, `SoftDeletes`
- `user()` relation and `findOrCreate(User $user)`

It intentionally does **not** include comment, preference or address traits. `member` itself only depends on `support`, `user` and `media`.

## Custom Member model

When your application needs comments, preferences or addresses, define your own model extending the base one and point `config/sn/member.php` at it:

```php
namespace App\Models;

use Wsmallnews\Comment\Models\Concerns\BeReplyer;
use Wsmallnews\Comment\Models\Concerns\Commenter;
use Wsmallnews\Member\Models\Member as BaseMember;
use Wsmallnews\Preference\Models\Concerns\HasFullPreferences;
use Wsmallnews\Profile\Models\Concerns\Addressable;

class Member extends BaseMember
{
    use Addressable;
    use BeReplyer;
    use Commenter;
    use HasFullPreferences;
}
```

```php
// config/sn/member.php
return [
    'models' => [
        'member' => App\Models\Member::class,
    ],
];
```

Only install `wsmallnews/comment`, `wsmallnews/preference` or `wsmallnews/profile` when your app uses those capabilities. The member package resolves the configured model through `Utils::getMemberModel()` in auth projection, middleware, helpers and the admin resource; `current_member()` also checks the configured model.

## Helpers

- `current_member()` — current site auth member, or `null`
- `has_member()` — whether a current member exists

## Testing

```bash
composer test
```

## Changelog

Please see [CHANGELOG](CHANGELOG.md) for more information on what has changed recently.

## License

MIT
