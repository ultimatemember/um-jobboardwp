<?php namespace um_ext\um_jobboardwp\common;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
} // Exit if accessed directly

/**
 * Class Setup
 *
 * @package um_ext\um_jobboardwp\common
 */
class Setup {

	/**
	 * @var array
	 *
	 * @since 1.0
	 */
	public $settings_defaults;

	/**
	 * Setup constructor.
	 */
	public function __construct() {
		//settings defaults
		$this->settings_defaults = array(
			'profile_tab_jobboardwp'           => 1,
			'profile_tab_jobboardwp_privacy'   => 0,
			'account_tab_jobboardwp'           => 1,
			'profile_tab_jobboardwp_dashboard' => 1,
		);
	}

	/**
	 * @since 1.0
	 */
	public function set_default_settings() {
		$options = get_option( 'um_options', array() );
		$options = is_array( $options ) ? $options : array();

		$missing = array();
		foreach ( $this->settings_defaults as $key => $value ) {
			// Set new options to default.
			if ( ! isset( $options[ $key ] ) ) {
				$missing[ $key ] = $value;
			}
		}

		if ( empty( $missing ) ) {
			return;
		}

		if ( function_exists( 'UM' ) ) {
			// Update through the UM API to keep the options cached in the current request in sync:
			// a later `UM()->options()->update()` in the same request would overwrite a direct `update_option()`.
			foreach ( $missing as $key => $value ) {
				UM()->options()->update( $key, $value );
			}
			return;
		}

		update_option( 'um_options', array_merge( $options, $missing ) );
	}

	/**
	 * @since 1.0
	 */
	public function run_setup() {
		$this->set_default_settings();
	}
}
