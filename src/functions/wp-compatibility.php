<?php

declare(strict_types=1);

/*
 * WordPress compatibility shims — hooks group (spec 06 §6.2.1, 10 §10.4.11).
 *
 * Compile output mode-s giữ nguyên lời gọi \add_action(...); các hàm dưới đây
 * là đường runtime chính, delegate qua LegacyRegistry/LegacyInvoker (IoC).
 */

use PrestoWorld\Core\Legacy\LegacyRegistry;
use PrestoWorld\Core\Legacy\LegacyState;

if (!function_exists('add_action')) {
    /**
     * @param callable $callback
     */
    function add_action(string $tag, callable $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        LegacyState::registry()->recordHook($tag, $callback, $priority, $acceptedArgs, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('add_filter')) {
    /**
     * @param callable $callback
     */
    function add_filter(string $tag, callable $callback, int $priority = 10, int $acceptedArgs = 1): void
    {
        LegacyState::registry()->recordHook($tag, $callback, $priority, $acceptedArgs, LegacyRegistry::HOOK_FILTER);
    }
}

if (!function_exists('do_action')) {
    function do_action(string $tag, mixed ...$args): void
    {
        LegacyState::invoker()->trigger($tag, $args, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('do_action_ref_array')) {
    /**
     * @param array<int, mixed> $args
     */
    function do_action_ref_array(string $tag, array $args): void
    {
        LegacyState::invoker()->trigger($tag, $args, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('apply_filters')) {
    function apply_filters(string $tag, mixed $value, mixed ...$args): mixed
    {
        return LegacyState::invoker()->trigger($tag, array_merge([$value], $args), LegacyRegistry::HOOK_FILTER);
    }
}

if (!function_exists('apply_filters_ref_array')) {
    /**
     * @param array<int, mixed> $args
     */
    function apply_filters_ref_array(string $tag, array $args): mixed
    {
        return LegacyState::invoker()->trigger($tag, $args, LegacyRegistry::HOOK_FILTER);
    }
}

if (!function_exists('remove_action')) {
    /**
     * @param callable|null $callback
     */
    function remove_action(string $tag, ?callable $callback = null, ?int $priority = null): bool
    {
        return LegacyState::registry()->removeHook($tag, $callback, $priority, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('remove_filter')) {
    /**
     * @param callable|null $callback
     */
    function remove_filter(string $tag, ?callable $callback = null, ?int $priority = null): bool
    {
        return LegacyState::registry()->removeHook($tag, $callback, $priority, LegacyRegistry::HOOK_FILTER);
    }
}

if (!function_exists('remove_all_actions')) {
    function remove_all_actions(string $tag, ?int $priority = null): bool
    {
        return LegacyState::registry()->removeAll($tag, $priority, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('remove_all_filters')) {
    function remove_all_filters(string $tag, ?int $priority = null): bool
    {
        return LegacyState::registry()->removeAll($tag, $priority, LegacyRegistry::HOOK_FILTER);
    }
}

if (!function_exists('has_action')) {
    /**
     * @param callable|null $callback
     * @return int|false
     */
    function has_action(string $tag, ?callable $callback = null): int|false
    {
        return LegacyState::registry()->has($tag, $callback, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('has_filter')) {
    /**
     * @param callable|null $callback
     * @return int|false
     */
    function has_filter(string $tag, ?callable $callback = null): int|false
    {
        return LegacyState::registry()->has($tag, $callback, LegacyRegistry::HOOK_FILTER);
    }
}

if (!function_exists('did_action')) {
    function did_action(string $tag): int
    {
        return LegacyState::invoker()->did($tag);
    }
}

if (!function_exists('current_action')) {
    function current_action(): ?string
    {
        return LegacyState::invoker()->current();
    }
}

if (!function_exists('current_filter')) {
    function current_filter(): ?string
    {
        return LegacyState::invoker()->current();
    }
}

if (!function_exists('doing_action')) {
    function doing_action(?string $tag = null): bool
    {
        $invoker = LegacyState::invoker();

        if ($tag === null) {
            return $invoker->current() !== null;
        }

        return $invoker->isDoing($tag);
    }
}

if (!function_exists('doing_filter')) {
    function doing_filter(?string $tag = null): bool
    {
        return doing_action($tag);
    }
}

if (!function_exists('did_filter')) {
    function did_filter(string $tag): int
    {
        return LegacyState::invoker()->did($tag);
    }
}

if (!function_exists('wp_reset_postdata')) {
    function wp_reset_postdata(): void
    {
        \PrestoWorld\Core\Legacy\LegacyState::resetQuery();
    }
}

if (!function_exists('wp_reset_query')) {
    function wp_reset_query(): void
    {
        \PrestoWorld\Core\Legacy\LegacyState::resetQuery();
    }
}

if (!function_exists('get_current_screen')) {
    function get_current_screen(): ?\PrestoWorld\Core\ScreenRegistry
    {
        $screen = \PrestoWorld\Core\ScreenRegistry::current();
        return $screen;
    }
}

if (!function_exists('wp_die')) {
    function wp_die(string $message = '', string $title = '', array|int $args = []): never
    {
        $status = 500;
        if (is_int($args)) {
            $status = $args;
        } elseif (is_array($args) && isset($args['response']) && is_int($args['response'])) {
            $status = $args['response'];
        }

        throw new \PrestoWorld\Core\Legacy\LegacyTerminationException($message, $status);
    }
}

if (!function_exists('register_activation_hook')) {
    function register_activation_hook(string $file, callable $callback): void
    {
        LegacyState::registry()->recordHook('presto:activate:' . md5($file), $callback, 10, 0, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('register_deactivation_hook')) {
    function register_deactivation_hook(string $file, callable $callback): void
    {
        LegacyState::registry()->recordHook('presto:deactivate:' . md5($file), $callback, 10, 0, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('register_uninstall_hook')) {
    function register_uninstall_hook(string $file, callable $callback): void
    {
        LegacyState::registry()->recordHook('presto:uninstall:' . md5($file), $callback, 10, 0, LegacyRegistry::HOOK_ACTION);
    }
}

if (!function_exists('plugin_basename')) {
    function plugin_basename(string $file): string
    {
        return \PrestoWorld\Core\PluginInfo::basename($file);
    }
}

if (!function_exists('plugin_dir_url')) {
    function plugin_dir_url(string $file): string
    {
        return rtrim(\PrestoWorld\Core\PluginInfo::url($file), '/') . '/';
    }
}

if (!function_exists('plugin_dir_path')) {
    function plugin_dir_path(string $file): string
    {
        return rtrim(\PrestoWorld\Core\PluginInfo::path($file), '/') . '/';
    }
}

if (!function_exists('plugins_url')) {
    function plugins_url(string $path = '', string $plugin = ''): string
    {
        return \PrestoWorld\Core\Url::content($path) . '/' . ltrim($path, '/');
    }
}

if (!function_exists('wp_installing')) {
    function wp_installing(): bool {
        return defined('WP_INSTALLING') && WP_INSTALLING;
    }
}

if (!function_exists('is_plugin_active_for_network')) {
    function is_plugin_active_for_network(string $plugin): bool {
        return false;
    }
}

if (!function_exists('is_multisite')) {
    function is_multisite(): bool {
        return false;
    }
}

if (!function_exists('get_plugins')) {
    function get_plugins($plugin_folder = ''): array {
        return array();
    }
}

if (!function_exists('get_mu_plugins')) {
    function get_mu_plugins(): array {
        return array();
    }
}

if (!function_exists('wp_get_active_and_valid_plugins')) {
    function wp_get_active_and_valid_plugins(): array {
        return array();
    }
}

if (!function_exists('wp_get_active_network_plugins')) {
    function wp_get_active_network_plugins(): array {
        return array();
    }
}

if (!function_exists('activate_plugins')) {
    function activate_plugins($plugins, $redirect = '', $network_wide = false, $silent = false) {
        return null;
    }
}

if (!function_exists('deactivate_plugins')) {
    function deactivate_plugins($plugins, $silent = false, $network_wide = null) {
        return null;
    }
}

if (!class_exists('WP_Error')) {
    class WP_Error {
        public function __construct(public $code = '', public $message = '', public $data = null) {}
        public function get_error_message() { return $this->message; }
        public function get_error_code() { return $this->code; }
    }
}


if (!function_exists('is_plugin_active')) {
    function is_plugin_active($plugin): bool {
        if (class_exists('PrestoWorld\Core\PluginState')) {
            return \PrestoWorld\Core\PluginState::isActive($plugin);
        }
        return false;
    }
}


if (!defined('WP_DEBUG')) {
    define('WP_DEBUG', (bool)(getenv('WP_DEBUG') ?: (getenv('APP_DEBUG') ?: false)));
}

if (!defined('WP_CONTENT_DIR')) {
    $contentDir = null;
    if (class_exists('PrestoWorld\Core\Filesystem\Filesystem')) {
        try {
            $fs = app('files') ?? null;
            if ($fs && method_exists($fs, 'wp_content_dir')) {
                $contentDir = $fs->wp_content_dir();
            }
        } catch (Throwable $e) {
        }
    }
    if ($contentDir === null && function_exists('storage_path')) {
        $contentDir = storage_path('wp-content');
    }
    if ($contentDir === null) {
        $contentDir = dirname(__DIR__, 6) . '/content';
    }
    define('WP_CONTENT_DIR', rtrim($contentDir, '/'));
}

if (!defined('WP_PLUGIN_DIR')) {
    $pluginDir = WP_CONTENT_DIR . '/plugins';
    if (class_exists('PrestoWorld\Core\Filesystem\Filesystem')) {
        try {
            $fs = app('files') ?? null;
            if ($fs && method_exists($fs, 'wp_plugin_dir')) {
                $pluginDir = $fs->wp_plugin_dir();
            }
        } catch (Throwable $e) {
        }
    }
    define('WP_PLUGIN_DIR', rtrim($pluginDir, '/'));
}

if (!defined('WP_THEME_DIR')) {
    $themeDir = WP_CONTENT_DIR . '/themes';
    if (class_exists('PrestoWorld\Core\Filesystem\Filesystem')) {
        try {
            $fs = app('files') ?? null;
            if ($fs && method_exists($fs, 'wp_theme_dir')) {
                $themeDir = $fs->wp_theme_dir();
            }
        } catch (Throwable $e) {
        }
    }
    define('WP_THEME_DIR', rtrim($themeDir, '/'));
}

if (!defined('ABSPATH')) {
    if (class_exists('PrestoWorld\Core\Filesystem\Filesystem')) {
        try {
            $fs = app('files') ?? null;
            if ($fs && method_exists($fs, 'abspath')) {
                define('ABSPATH', rtrim($fs->abspath(), '/\\') . '/');
            } else {
                define('ABSPATH', dirname(__DIR__, 6) . '/');
            }
        } catch (Throwable $e) {
            define('ABSPATH', dirname(__DIR__, 6) . '/');
        }
    } else {
        define('ABSPATH', dirname(__DIR__, 6) . '/');
    }
}
