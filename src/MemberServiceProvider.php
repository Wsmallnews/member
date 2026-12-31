<?php

namespace Wsmallnews\Member;

use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentIcon;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;
use Wsmallnews\Member\Commands\MemberInstallCommand;
use Wsmallnews\Member\Http\Middleware\EnsureMemberIsActive;
use Wsmallnews\Member\Support\Utils;
use Wsmallnews\Support\Concerns\RegistersSnConfig;
use Wsmallnews\Support\Features\Modules\Module;
use Wsmallnews\Support\Features\Modules\ModuleRegistry;
use Wsmallnews\Support\Features\Permission\PermissionGroup;
use Wsmallnews\Support\Features\Permission\PermissionRegistry;
use Wsmallnews\Support\Features\Site\Site;
use Wsmallnews\Support\Features\Site\SiteContext;

class MemberServiceProvider extends PackageServiceProvider
{
    use RegistersSnConfig;

    public static string $name = 'sn-member';

    public static string $viewNamespace = 'sn-member';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasCommands($this->getCommands())
            ->hasMigrations($this->getMigrations())
            ->hasTranslations()
            ->hasViews(static::$viewNamespace);
    }

    public function packageRegistered(): void
    {
        $this->registerSnConfig();
        // 模块身份登记（ModuleRegistry 单一事实源：类反查/存在性校验/插件实例）
        ModuleRegistry::register(new Module(
            id: static::$name,
            namespace: 'Wsmallnews\\Member',
            plugin: null,
        ));
    }

    public function packageBooted(): void
    {
        // 注册模型别名
        Relation::enforceMorphMap([
            'sn-member' => Utils::getMemberModel(),
        ]);

        $registry = $this->app->make(PermissionRegistry::class);

        $registry->register(PermissionGroup::crud(
            module: static::$name,
            key: 'member',
            label: fn (): string => __('sn-member::member.member_resource.plural_model_label'),
            abilities: ['viewAny', 'view', 'update'],
        ));

        // Asset Registration
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );

        FilamentAsset::registerScriptData(
            $this->getScriptData(),
            $this->getAssetPackageName()
        );

        // Icon Registration
        FilamentIcon::register($this->getIcons());

        // Handle Stubs
        if (app()->runningInConsole()) {
            foreach (app(Filesystem::class)->files(__DIR__ . '/../stubs/') as $file) {
                $this->publishes([
                    $file->getRealPath() => base_path("stubs/member/{$file->getFilename()}"),
                ], 'member-stubs');
            }
        }

        // 站点的 auth.user_type = member 时，SiteContext 用它把 guard 用户投影成 Member
        SiteContext::registerAuthUser('member', function (Site $site, string $guard) {
            $user = Auth::guard($guard)->user();

            if ($user === null) {
                return null;
            }

            $memberModel = Utils::getMemberModel();

            return $memberModel::findOrCreate($user);
        });

        $this->app['router']->aliasMiddleware('sn-ensure-member-active', EnsureMemberIsActive::class);

        // 注册 Livewire 持久化中间件
        Livewire::addPersistentMiddleware([
            EnsureMemberIsActive::class,
        ]);

        // 注册 livewire 命名空间
        Livewire::addNamespace(
            namespace: 'sn-member',
            classNamespace: 'Wsmallnews\\Member\\Livewire'
        );
    }

    protected function getAssetPackageName(): ?string
    {
        return 'wsmallnews/member';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        return [
            // AlpineComponent::make('member', __DIR__ . '/../resources/dist/components/member.js'),
            // Css::make('member-styles', __DIR__ . '/../resources/dist/member.css'),
            // Js::make('member-scripts', __DIR__ . '/../resources/dist/member.js'),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands(): array
    {
        return [
            MemberInstallCommand::class,
        ];
    }

    /**
     * @return array<string>
     */
    protected function getIcons(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getRoutes(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getScriptData(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getMigrations(): array
    {
        return [
            'create_sn_members_table',
        ];
    }
}
