<?php
/**
 * DoorFall Marketing Studio module registry.
 *
 * @package DoorFallMarketingStudio
 */

if (!defined('ABSPATH')) {
    exit;
}

final class DFMS_Modules {

    /**
     * Return all available marketing modules.
     *
     * @return array
     */
    public static function all() {

        $modules = array(
            'popups' => array(
                'name'    => 'Popups',
                'tier'    => 'free',
                'enabled' => true,
            ),
            'announcement_bars' => array(
                'name'    => 'Announcement Bars',
                'tier'    => 'free',
                'enabled' => true,
            ),
            'countdown_timers' => array(
                'name'    => 'Countdown Timers',
                'tier'    => 'free',
                'enabled' => true,
            ),
        );

        // DFMS_EXPANDABLE_PRO_MODULES_V1
        // Allow extensions to register modules.
        $registered = apply_filters(
            'dfms_register_modules',
            array()
        );

        if (is_array($registered)) {
            foreach ($registered as $module_id => $module) {

                if (
                    !is_string($module_id) ||
                    sanitize_key($module_id) !== $module_id ||
                    isset($modules[$module_id]) ||
                    !is_array($module) ||
                    empty($module['name']) ||
                    !is_string($module['name'])
                ) {
                    continue;
                }

                // Extensions cannot override built-in modules
                // or replace the built-in tools.
                $modules[$module_id] = array(
                    'name' => sanitize_text_field(
                        $module['name']
                    ),
                    'tier' => 'free',
                    'enabled' => true,
                );
            }
        }

        return $modules;
    }

    // DFMS_EXTENSIBLE_CAMPAIGN_TYPES_V1

    /**
     * Return registered campaign types.
     *
     * The Free plugin owns the default types.
     * Additional plugins can register campaign types
     * through the dfms_campaign_types filter.
     *
     * Each type contains a label and module identifier.
     */
    public static function campaign_types() {

        $types = array(
            'popup' => array(
                'label'  => 'Popup',
                'module' => 'popups',
            ),
            'announcement_bar' => array(
                'label'  => 'Announcement Bar',
                'module' => 'announcement_bars',
            ),
            'countdown_timer' => array(
                'label'  => 'Countdown Timer',
                'module' => 'countdown_timers',
            ),
        );

        $registered = apply_filters(
            'dfms_campaign_types',
            $types
        );

        if (!is_array($registered)) {
            return $types;
        }

        foreach ($registered as $key => $definition) {

            if (
                !is_string($key) ||
                sanitize_key($key) !== $key ||
                !is_array($definition) ||
                empty($definition['label']) ||
                !is_string($definition['label']) ||
                empty($definition['module']) ||
                !is_string($definition['module'])
            ) {
                continue;
            }

            // Never allow extensions to replace the
            // built-in Free campaign type definitions.
            if (isset($types[$key])) {
                continue;
            }

            $module_id = sanitize_key(
                $definition['module']
            );

            if (!self::get($module_id)) {
                continue;
            }

            $types[$key] = array(
                'label'  => sanitize_text_field(
                    $definition['label']
                ),
                'module' => $module_id,
            );
        }

        return $types;
    }

    /**
     * Find the module responsible for a campaign type.
     */
    public static function module_for_type($type) {

        if (!is_string($type)) {
            return null;
        }

        $types = self::campaign_types();

        return isset($types[$type])
            ? $types[$type]['module']
            : null;
    }

    /**
     * Check whether a campaign type is registered
     * and its module is currently enabled.
     */
    public static function is_type_enabled($type) {

        $module_id = self::module_for_type($type);

        return $module_id !== null
            && self::is_enabled($module_id);
    }

    /**
     * Get module details.
     *
     * @param string $module_id Module identifier.
     * @return array|null
     */
    public static function get($module_id) {
        $modules = self::all();

        return isset($modules[$module_id])
            ? $modules[$module_id]
            : null;
    }

    /**
     * Check if a module is registered.
     *
     * @param string $module_id Module identifier.
     * @return bool
     */
    public static function is_available($module_id) {
        $module = self::get($module_id);

        if (!$module) {
            return false;
        }

        return true;
    }

    /**
     * Check if a module is enabled.
     *
     * @param string $module_id Module identifier.
     * @return bool
     */
    public static function is_enabled($module_id) {
        $module = self::get($module_id);

        if (!$module || !self::is_available($module_id)) {
            return false;
        }

        $settings = get_option('dfms_enabled_modules', array());

        if (isset($settings[$module_id])) {
            return (bool) $settings[$module_id];
        }

        return (bool) $module['enabled'];
    }
}
