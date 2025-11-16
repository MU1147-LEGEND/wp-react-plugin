<?php

/**
 * Plugin Name: WP Quick Notes
 * Plugin URI: https://github.com/mu1147-legend
 * Description: A WordPress plugin that integrates a React application.
 * Version: 1.0.0
 * Author: Mohammad Ullah
 * Author URI: https://mohammad-frontend-dev.vercel.app
 * Text Domain: wp-react-plugin
 * 
 */

// @codeCoverageIgnoreStart
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}
// @codeCoverageIgnoreEnd

class WP_REACT_Plugin
{
    function __construct()
    {
        add_action('admin_menu', [$this, 'admin_menu_callback']);
        add_action('admin_enqueue_scripts', [$this, 'admin_enqueue']);
        add_action('init', [$this, 'register_quick_note_post_type']);

        // nonce for CRUD
        add_action('admin_enqueue_scripts', [$this, 'wrp_enqueue_admin_script']);

        // auto update enable
        add_filter('auto_update_plugin', '__return_true');

        // create note button under the plugin name
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'wpdf_manage_notes_link']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'wpdf_add_notes_link']);
    }

    // buttons under plugin list
    function wpdf_add_notes_link($links)
    {
        $notes_link = '<a href="admin.php?page=wp-react-plugin">Create note</a>';
        array_unshift($links, $notes_link);
        return $links;
    }

    function wpdf_manage_notes_link($links)
    {
        $manage_notes = '<a href="edit.php?post_type=quick_note">Manage notes</a>';
        array_unshift($links, $manage_notes);
        return $links;
    }


    public function admin_enqueue()
    {
        wp_enqueue_script('admin-js', plugins_url('spa/build/admin.js', __FILE__), [], '1.0', true);
    }

    public function admin_menu_callback()
    {
        add_menu_page(
            __('WP Note', 'wp-react-plugin'), // browser tab title
            __('Quick Notes Custom', 'wp-react-plugin'), // admin menu title
            'manage_options',
            'wp-react-plugin',
            [$this, 'admin_menu_page_callback'],
            '',
            5
        );
    }
    // creating post type
    public function register_quick_note_post_type()
    {
        register_post_type('quick_note', [
            'labels' => [
                'name' => __('Quick Notes Custom', 'wp-react-plugin'),
                'singular_name' => __('Quick Note Custom', 'wp-react-plugin'),
            ],
            'public' => true, // show in wp frontend
            'show_in_rest' => true, // rest api
            'show_ui' => true, // show in admin dashboard side menu
            'supports' => ['title', 'editor'],
            'capability_type' => 'post',
        ]);
    }

    // using nonce
    function wrp_enqueue_admin_script()
    {
        wp_enqueue_script('wrp-admin-react', plugin_dir_url('spa/build/admin.js', __FILE__), ['wp-element'], '1.0', true);

        wp_localize_script('wrp-admin-react', 'wrpApi', [
            'root'  => esc_url_raw(rest_url()),
            'nonce' => wp_create_nonce('wp_rest'),
        ]);
    }


    public function admin_menu_page_callback()
    {
?>
        <div class="wrap">
            <div id="wp-react-plugin-id"></div>
        </div>
<?php
    }
}


new WP_REACT_Plugin();
