<?php

namespace App\Kernel;

final class SiteTypeProfiles
{
    public const TYPES = ['ecommerce', 'magazine', 'cafe', 'coffee', 'resume', 'blog', 'corporate'];

    /**
     * The full ERP ledger, on every site type.
     *
     * Accounting is not shop-only: a magazine selling subscriptions, a corporate site
     * invoicing clients, or a blog with paid posts all need journals, persons and
     * invoices. The module is standalone (`acc_*` tables, no commerce dependency), so
     * it ships everywhere instead of only where a till exists. Mirrors
     * `modules/Accounting/manifest.json` submodules.
     *
     * @return array<string, list<string>>
     */
    public static function accountingModules(): array
    {
        return [
            'accounting' => ['dashboard', 'persons', 'products', 'invoices', 'journals', 'ledger', 'reports', 'cash', 'checks', 'receipts', 'warehouses', 'settings'],
        ];
    }

    /** @return array<string, array{name_fa: string, name_en: string, theme: string, modules: array<string, list<string>>}> */
    public static function all(): array
    {
        return [
            'ecommerce' => [
                'name_fa' => 'فروشگاه اینترنتی',
                'name_en' => 'E-commerce',
                // Kept in sync with ThemeCatalog::suggestedDefaultForSiteType(),
                // which is the resolver; this is only the last-resort fallback.
                'theme' => 'shop-classic',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'corporate' => ['testimonials'],
                    'commerce' => ['catalog', 'brands', 'attributes', 'variants', 'pricing', 'marketplace', 'cart', 'checkout', 'orders', 'c2c', 'wallet', 'pos', 'inventory', 'accounting'],
                    'users' => ['customers', 'staff', 'rbac'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'blog' => ['posts', 'categories'],
                    'marketing' => ['coupons', 'bot-broadcast', 'bot-campaigns', 'sms', 'newsletter'],
                    'bots' => ['hub', 'bale', 'telegram'],
                    'sms-panel' => ['panel'],
                    'analytics' => ['overview', 'reports'],
                    'ai-content' => ['studio'],
                    'link-hub' => ['home', 'page', 'profiles', 'inbox', 'settings'],
                ]),
            ],
            'magazine' => [
                'name_fa' => 'مجله آموزشی',
                'name_en' => 'Educational Magazine',
                'theme' => 'magazine-default',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'corporate' => ['testimonials'],
                    'magazine' => ['issues', 'articles', 'series', 'authors'],
                    'academy' => ['courses', 'lessons'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'blog' => ['posts', 'categories'],
                    'users' => ['subscribers', 'rbac'],
                    'marketing' => ['newsletter'],
                    'analytics' => ['overview', 'reports'],
                    'ai-content' => ['studio'],
                ]),
            ],
            'cafe' => [
                'name_fa' => 'کافه و رستوران',
                'name_en' => 'Cafe & Restaurant',
                'theme' => 'cafe-starter',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'corporate' => ['testimonials'],
                    'cafe' => ['menu', 'reservations', 'hours', 'gallery', 'venue', 'qr', 'engagement'],
                    'commerce' => ['catalog', 'brands', 'attributes', 'variants', 'pricing', 'cart', 'checkout', 'orders', 'pos', 'accounting'],
                    'users' => ['customers', 'staff', 'rbac'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'marketing' => ['coupons', 'bot-broadcast', 'bot-campaigns', 'sms'],
                    'bots' => ['hub', 'bale', 'telegram'],
                    'sms-panel' => ['panel'],
                    'blog' => ['posts', 'categories'],
                    'analytics' => ['overview', 'reports'],
                    'ai-content' => ['studio'],
                    'link-hub' => ['home', 'page', 'profiles', 'inbox', 'settings'],
                ]),
            ],
            'coffee' => [
                'name_fa' => 'قهوه',
                'name_en' => 'Coffee',
                // «coffee» is a *shop* vertical (coffee-profile module + full
                // commerce), not a café: it builds the «کلاسیک» storefront, not
                // the café theme. Was 'ecommerce-starter', contradicting
                // ThemeCatalog and the setup API.
                'theme' => 'shop-classic',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'corporate' => ['testimonials'],
                    'commerce' => ['catalog', 'brands', 'attributes', 'variants', 'pricing', 'marketplace', 'cart', 'checkout', 'orders', 'c2c', 'wallet', 'pos', 'inventory', 'accounting'],
                    'coffee-profile' => ['profile'],
                    'users' => ['customers', 'staff', 'rbac'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'blog' => ['posts', 'categories'],
                    'marketing' => ['coupons', 'bot-broadcast', 'bot-campaigns', 'sms', 'newsletter'],
                    'bots' => ['hub', 'bale', 'telegram'],
                    'sms-panel' => ['panel'],
                    'analytics' => ['overview', 'reports'],
                    'ai-content' => ['studio'],
                    'link-hub' => ['home', 'page', 'profiles', 'inbox', 'settings'],
                ]),
            ],
            'resume' => [
                'name_fa' => 'رزومه',
                'name_en' => 'Resume',
                'theme' => 'resume-default',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'resume' => ['profile', 'experience', 'education', 'skills', 'projects', 'contact'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'link-hub' => ['home', 'page', 'profiles', 'inbox', 'settings'],
                ]),
            ],
            'blog' => [
                'name_fa' => 'وبلاگ',
                'name_en' => 'Blog',
                'theme' => 'magazine-default',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'corporate' => ['testimonials'],
                    'blog' => ['posts', 'categories'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'users' => ['subscribers', 'rbac'],
                    'marketing' => ['newsletter'],
                    'analytics' => ['overview', 'reports'],
                    'link-hub' => ['home', 'page', 'profiles', 'inbox', 'settings'],
                ]),
            ],
            'corporate' => [
                'name_fa' => 'شرکتی',
                'name_en' => 'Corporate',
                'theme' => 'corporate-default',
                'modules' => array_merge(self::coreModules(), self::accountingModules(), [
                    'corporate' => ['portfolio', 'team', 'testimonials', 'announcements', 'consultations'],
                    'academy' => ['courses', 'lessons'],
                    'cms' => ['pages', 'menus', 'seo'],
                    'blog' => ['posts', 'categories'],
                    'users' => ['rbac'],
                    'marketing' => ['coupons', 'bot-broadcast', 'bot-campaigns', 'sms'],
                    'bots' => ['hub', 'bale', 'telegram'],
                    'sms-panel' => ['panel'],
                    'analytics' => ['overview', 'reports'],
                    'ai-content' => ['studio'],
                    'link-hub' => ['home', 'page', 'profiles', 'inbox', 'settings'],
                ]),
            ],
        ];
    }

    /** @return array<string, list<string>> */
    public static function coreModules(): array
    {
        return [
            'core' => ['auth', 'setup', 'tenant', 'dashboard', 'settings', 'media', 'i18n', 'modules', 'themes'],
        ];
    }

    /** @return list<string> */
    public static function coreSubmoduleKeys(): array
    {
        $keys = [];
        foreach (self::coreModules() as $module => $subs) {
            foreach ($subs as $sub) {
                $keys[] = "{$module}.{$sub}";
            }
        }

        return $keys;
    }

    public static function isValid(string $slug): bool
    {
        return in_array($slug, self::TYPES, true);
    }

    /** @return array<string, list<string>>|null */
    public static function modulesFor(string $siteType): ?array
    {
        return self::all()[$siteType]['modules'] ?? null;
    }
}
