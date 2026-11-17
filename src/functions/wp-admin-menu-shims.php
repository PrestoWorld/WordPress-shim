<?php

declare(strict_types=1);

/*
 * WordPress admin menu shims backed by PrestoWorld's standardized menu stack.
 *
 * Uses the wp-bridge WordPressCoreMenu builder when available so menu
 * registrations target the same structure as the classic wp-admin render.
 */

use PrestoWorld\Bridge\WordPress\Admin\Menu\WordPressCoreMenu;

if (!function_exists('presto_wp_admin_menu_repository')) {
    function presto_wp_admin_menu_repository(): ?\PrestoWorld\Contracts\Admin\Menu\MenuContextRepository
    {
        try {
            $app = function_exists('app') ? app() : null;
            if ($app === null || !method_exists($app, 'has') || !$app->has(\PrestoWorld\Contracts\Admin\Menu\MenuContextRepository::class)) {
                return null;
            }
            $repo = $app->make(\PrestoWorld\Contracts\Admin\Menu\MenuContextRepository::class);
            return $repo instanceof \PrestoWorld\Contracts\Admin\Menu\MenuContextRepository ? $repo : null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}

if (!function_exists('presto_wp_admin_menu_ensure_core')) {
    function presto_wp_admin_menu_ensure_core(\PrestoWorld\Contracts\Admin\Menu\MenuContextRepository $menu): void
    {
        try {
            if (class_exists(WordPressCoreMenu::class)) {
                WordPressCoreMenu::register($menu);
                return;
            }
        } catch (\Throwable $e) {
        }
    }
}

if (!function_exists('add_menu_page')) {
    function add_menu_page(
        string $page_title,
        string $menu_title,
        string $capability,
        string $menu_slug,
        $callback = '',
        string $icon_url = '',
        $position = null
    ): string {
        $menu = presto_wp_admin_menu_repository();
        if ($menu === null) {
            return $menu_slug;
        }

        presto_wp_admin_menu_ensure_core($menu);

        $groupId = 'menu-' . sanitize_key($menu_slug !== '' ? $menu_slug : $menu_title);
        $priority = is_numeric($position) ? (int) $position : 100;
        $url = $menu_slug;
        $screenId = $menu_slug;

        $menu->registerGroup(
            $groupId,
            $menu_title,
            $icon_url !== '' ? $icon_url : 'dashicons-admin-generic',
            null,
            [
                'section' => 'wp-plugins',
                'url' => $url,
                'source' => 'wp-shim',
                'page_title' => $page_title,
                'capability' => $capability,
            ],
            $priority
        );

        $menu->registerItem(
            $groupId,
            $menu_title,
            $url,
            $icon_url !== '' ? $icon_url : 'dashicons-admin-generic',
            null,
            [
                'page_title' => $page_title,
                'capability' => $capability,
                'callback' => is_callable($callback) ? $callback : null,
            ],
            0,
            $groupId . '-primary',
            $screenId
        );

        return $menu_slug;
    }
}

if (!function_exists('add_submenu_page')) {
    function add_submenu_page(
        string $parent_slug,
        string $page_title,
        string $menu_title,
        string $capability,
        string $menu_slug,
        $callback = null,
        $position = null
    ): string|false {
        $menu = presto_wp_admin_menu_repository();
        if ($menu === null) {
            return $menu_slug;
        }

        presto_wp_admin_menu_ensure_core($menu);

        $parentGroup = $parent_slug;
        if (!$menu->has($parentGroup)) {
            $parentGroup = 'menu-' . sanitize_key($parent_slug);
        }
        if (!$menu->has($parentGroup)) {
            // Fallback: create minimal parent group in plugins section
            add_menu_page($parent_slug, $parent_slug, $capability, $parent_slug);
            $parentGroup = 'menu-' . sanitize_key($parent_slug);
        }

        $menu->registerItem(
            $parentGroup,
            $menu_title,
            $menu_slug,
            null,
            null,
            [
                'page_title' => $page_title,
                'capability' => $capability,
                'callback' => is_callable($callback) ? $callback : null,
            ],
            is_numeric($position) ? (int) $position : 10,
            'submenu-' . sanitize_key($menu_slug),
            $menu_slug
        );

        return $menu_slug;
    }
}

if (!function_exists('remove_submenu_page')) {
    function remove_submenu_page(string $menu_slug, string $submenu_slug): array|false
    {
        $menu = presto_wp_admin_menu_repository();
        if ($menu === null) {
            return false;
        }
        $id = 'submenu-' . sanitize_key($submenu_slug);
        if ($menu->has($id)) {
            $menu->remove($id);
            return ['menu_slug' => $menu_slug, 'submenu_slug' => $submenu_slug];
        }
        return false;
    }
}

if (!function_exists('remove_menu_page')) {
    function remove_menu_page(string $menu_slug): array|false
    {
        $menu = presto_wp_admin_menu_repository();
        if ($menu === null) {
            return false;
        }
        $id = 'menu-' . sanitize_key($menu_slug);
        if ($menu->has($id)) {
            $menu->remove($id);
            return ['menu_slug' => $menu_slug];
        }
        return false;
    }
}
