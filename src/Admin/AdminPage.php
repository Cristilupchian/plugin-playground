<?php

declare(strict_types=1);

namespace Cristi\PluginPlayground\Admin;

final class AdminPage {

	public static function init(): void {
		\add_action( 'admin_menu', array( self::class, 'register_menu' ) );
	}

	public static function register_menu(): void {
		\add_menu_page(
			'Plugin Playground',
			'Plugin Playground',
			'manage_options',
			'plugin-playground',
			array( self::class, 'render_page' ),
			'dashicons-admin-generic',
			80
		);
	}

	public static function render_page(): void {
		$template = self::get_template_path( 'admin/dashboard.php' );

		if ( file_exists( $template ) ) {
			require $template;
		}
	}

	private static function get_template_path( string $relative_path ): string {
		return PLUGIN_PLAYGROUND_PATH . 'templates/' . $relative_path;
	}
}