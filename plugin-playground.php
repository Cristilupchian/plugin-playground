<?php
/**
 * Plugin Name: Plugin Playground
 * Description: Professional WordPress plugin development playground.
 * Version: 0.1.0
 * Author: WpFixIt
 * URL: https://wpfixit.org
 * Requires at least: 6.0
 * Requires PHP: 8.1
 * Text Domain: plugin-playground
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
	exit;
}

if ( ! defined( 'PLUGIN_PLAYGROUND_PATH' ) ) {
	define( 'PLUGIN_PLAYGROUND_PATH', plugin_dir_path( __FILE__ ) );
}

$autoload = __DIR__ . '/vendor/autoload.php';

if (file_exists($autoload)) {
	require_once $autoload;
}

if (class_exists(\Cristi\PluginPlayground\Core\Plugin::class)) {
	\Cristi\PluginPlayground\Core\Plugin::init();
}
