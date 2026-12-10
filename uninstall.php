<?php
/**
 * Uninstall UM JobBoardWP
 *
 */

// Exit if accessed directly.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

if ( ! defined( 'UM_JOBBOARDWP_PATH' ) ) {
	define( 'UM_JOBBOARDWP_PATH', plugin_dir_path( __FILE__ ) );
}

if ( ! defined( 'UM_JOBBOARDWP_URL' ) ) {
	define( 'UM_JOBBOARDWP_URL', plugin_dir_url( __FILE__ ) );
}

if ( ! defined( 'UM_JOBBOARDWP_PLUGIN' ) ) {
	define( 'UM_JOBBOARDWP_PLUGIN', plugin_basename( __FILE__ ) );
}

$options = get_option( 'um_options', array() );

if ( ! empty( $options['uninstall_on_delete'] ) ) {
	if ( ! class_exists( 'um_ext\um_jobboardwp\common\Setup' ) ) {
		require_once UM_JOBBOARDWP_PATH . 'includes/common/class-setup.php';
	}

	$jb_setup = new um_ext\um_jobboardwp\common\Setup();

	//remove settings
	foreach ( $jb_setup->settings_defaults as $k => $v ) {
		unset( $options[ $k ] );
	}

	update_option( 'um_options', $options );

	// Remove the extension settings from the user roles settings.
	$um_jobboardwp_role_meta_keys = array( '_um_disable_jobs_tab', '_um_disable_job_dashboard_tab' );
	$um_jobboardwp_roles          = wp_roles()->roles;
	foreach ( array_keys( $um_jobboardwp_roles ) as $um_jobboardwp_role_key ) {
		// Ultimate Member custom roles are stored with the `um_` prefix, their settings - without it.
		if ( 0 === strpos( $um_jobboardwp_role_key, 'um_' ) ) {
			$um_jobboardwp_role_key = substr( $um_jobboardwp_role_key, 3 );
		}

		$um_jobboardwp_role_meta = get_option( "um_role_{$um_jobboardwp_role_key}_meta" );
		if ( empty( $um_jobboardwp_role_meta ) || ! is_array( $um_jobboardwp_role_meta ) ) {
			continue;
		}

		$um_jobboardwp_role_meta_updated = array_diff_key( $um_jobboardwp_role_meta, array_flip( $um_jobboardwp_role_meta_keys ) );
		if ( count( $um_jobboardwp_role_meta_updated ) !== count( $um_jobboardwp_role_meta ) ) {
			update_option( "um_role_{$um_jobboardwp_role_key}_meta", $um_jobboardwp_role_meta_updated );
		}
	}

	delete_option( 'um_jobboardwp_last_version_upgrade' );
	delete_option( 'um_jobboardwp_version' );
}
