<?php
namespace SecureWP\Sentinel\Core;

/**
 * Autoloader class.
 */
class Autoloader {
	public function register() {
		spl_autoload_register( array( $this, 'autoload' ) );
	}

	public function autoload( $class ) {
		$prefix = 'SecureWP\\Sentinel\\';
		$len = strlen( $prefix );

		if ( strncmp( $prefix, $class, $len ) !== 0 ) {
			return;
		}

		$relative_class = substr( $class, $len );
		$file = SECUREWP_SENTINEL_PATH . 'src/' . str_replace( '\\', '/', $relative_class ) . '.php';

		if ( file_exists( $file ) ) {
			require $file;
		}
	}
}
