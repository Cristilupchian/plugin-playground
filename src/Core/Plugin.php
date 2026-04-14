<?php

declare(strict_types=1);

namespace Cristi\PluginPlayground\Core;

use Cristi\PluginPlayground\Admin\AdminPage;

final class Plugin {

	public static function init(): void {
		\add_action( 'init', array( self::class, 'on_init' ) );
	}

	public static function on_init(): void {
		AdminPage::init();
	}
}
