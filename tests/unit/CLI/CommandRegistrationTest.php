<?php
/**
 * Tests for WP-CLI command registration.
 *
 * @package VmfaMediaCleanup\Tests
 */

declare(strict_types=1);

namespace VirtualMediaFolders\Addon {
	if ( ! class_exists( AbstractPlugin::class ) ) {
		// phpcs:ignore
		abstract class AbstractPlugin {
			private static array $instances = array();

			private function __construct() {}

			final public static function get_instance(): static {
				return self::$instances[ static::class ] ??= new static();
			}

			protected function init_cli(): void {}

			abstract protected function get_text_domain(): string;

			abstract protected function get_plugin_file(): string;
		}
	}
}

namespace {
	use VmfaMediaCleanup\CLI\Commands;
	use VmfaMediaCleanup\Plugin;

	if ( ! defined( 'WP_CLI' ) ) {
		define( 'WP_CLI', true );
	}

	if ( ! class_exists( 'WP_CLI' ) ) {
		// phpcs:ignore
		class WP_CLI {
			public static array $commands = array();

			public static function add_command( string $name, $callable ): void {
				self::$commands[ $name ] = $callable;
			}
		}
	}

	it( 'registers vmfa-cleanup as a Commands instance bound to the plugin', function () {
		WP_CLI::$commands = array();

		$plugin   = Plugin::get_instance();
		$init_cli = new ReflectionMethod( Plugin::class, 'init_cli' );
		$init_cli->invoke( $plugin );

		$command = WP_CLI::$commands['vmfa-cleanup'] ?? null;

		// A class-name registration makes WP-CLI call `new Commands()`, which fatals.
		expect( $command )->toBeInstanceOf( Commands::class );

		$bound = ( new ReflectionProperty( Commands::class, 'plugin' ) )->getValue( $command );
		expect( $bound )->toBe( $plugin );
	} );

	it( 'exposes list_() as the "list" subcommand', function () {
		$doc = ( new ReflectionMethod( Commands::class, 'list_' ) )->getDocComment();

		expect( $doc )->toMatch( '/@subcommand\s+list\b/' );
	} );
}
