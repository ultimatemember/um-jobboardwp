<?php
/**
 * Plugin Name: Ultimate Member - JobBoardWP integration
 * Plugin URI: https://ultimatemember.com/extensions/jobboardwp/
 * Description: Integrates Ultimate Member with JobBoardWP
 * Version: 1.1.0
 * Author: Ultimate Member
 * Author URI: https://ultimatemember.com/
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: um-jobboardwp
 * Domain Path: /languages
 * Requires at least: 6.9
 * Requires PHP: 7.2
 * UM version: 2.15.0
 * JobBoardWP version: 1.3.4
 * Requires Plugins: ultimate-member, jobboardwp
 * UM Cross Extensions: um-messaging, um-notifications, um-social-activity, um-user-bookmarks, um-verified-users
 *
 * @package UM_JobBoardWP
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once ABSPATH . 'wp-admin/includes/plugin.php';

$plugin_data = get_plugin_data( __FILE__, true, false );

// Lowercase constants are kept for backward compatibility only, use the uppercase ones.
// TODO: Remove the lowercase constants in the next major version.
// phpcs:disable Generic.NamingConventions.UpperCaseConstantName
define( 'um_jobboardwp_url', plugin_dir_url( __FILE__ ) );
define( 'um_jobboardwp_path', plugin_dir_path( __FILE__ ) );
define( 'um_jobboardwp_plugin', plugin_basename( __FILE__ ) );
define( 'um_jobboardwp_extension', $plugin_data['Name'] );
define( 'um_jobboardwp_version', $plugin_data['Version'] );
define( 'um_jobboardwp_textdomain', 'um-jobboardwp' );
define( 'um_jobboardwp_requires', '2.15.0' );
// phpcs:enable Generic.NamingConventions.UpperCaseConstantName

define( 'UM_JOBBOARDWP_URL', plugin_dir_url( __FILE__ ) );
define( 'UM_JOBBOARDWP_PATH', plugin_dir_path( __FILE__ ) );
define( 'UM_JOBBOARDWP_PLUGIN', plugin_basename( __FILE__ ) );
define( 'UM_JOBBOARDWP_EXTENSION', $plugin_data['Name'] );
define( 'UM_JOBBOARDWP_VERSION', $plugin_data['Version'] );
define( 'UM_JOBBOARDWP_TEXTDOMAIN', 'um-jobboardwp' );
define( 'UM_JOBBOARDWP_REQUIRES', '2.15.0' );
define( 'UM_JOBBOARDWP_REQUIRES_NEW_UI', '3.0.0-alpha-20260710' );
define( 'UM_JOBBOARDWP_JB_REQUIRES', '1.3.4' );

add_action( 'plugins_loaded', 'um_jobboardwp_check_dependencies', -20 );

if ( ! function_exists( 'um_jobboardwp_check_dependencies' ) ) {
	function um_jobboardwp_check_dependencies() {
		if ( ! defined( 'UM_PATH' ) || ! file_exists( UM_PATH . 'includes/class-dependencies.php' ) ) {
			//UM is not installed
			function um_jobboardwp_dependencies() {
				$allowed_html = array(
					'a'      => array(
						'href'   => array(),
						'target' => true,
					),
					'strong' => array(),
					'br'     => array(),
				);
				// translators: %s is the JobBoardWP extension name.
				echo '<div class="error"><p>' . wp_kses( sprintf( __( 'The <strong>%s</strong> extension requires the Ultimate Member plugin to be activated to work properly. You can download it <a href="https://wordpress.org/plugins/ultimate-member">here</a>', 'um-jobboardwp' ), UM_JOBBOARDWP_EXTENSION ), $allowed_html ) . '</p></div>';
			}

			add_action( 'admin_notices', 'um_jobboardwp_dependencies' );
		} else {

			if ( ! function_exists( 'UM' ) ) {
				require_once UM_PATH . 'includes/class-dependencies.php';
				$is_um_active = um\is_um_active();
			} else {
				$is_um_active = UM()->dependencies()->ultimatemember_active_check();
			}

			if ( ! $is_um_active ) {
				//UM is not active
				function um_jobboardwp_dependencies() {
					$allowed_html = array(
						'a'      => array(
							'href'   => array(),
							'target' => true,
						),
						'strong' => array(),
						'br'     => array(),
					);
					// translators: %s is the JobBoardWP extension name.
					echo '<div class="error"><p>' . wp_kses( sprintf( __( 'The <strong>%s</strong> extension requires the Ultimate Member plugin to be activated to work properly. You can download it <a href="https://wordpress.org/plugins/ultimate-member">here</a>', 'um-jobboardwp' ), UM_JOBBOARDWP_EXTENSION ), $allowed_html ) . '</p></div>';
				}

				add_action( 'admin_notices', 'um_jobboardwp_dependencies' );

			} elseif ( ! UM()->is_new_ui() && true !== UM()->dependencies()->compare_versions( UM_JOBBOARDWP_REQUIRES, UM_JOBBOARDWP_VERSION, 'jobboardwp', UM_JOBBOARDWP_EXTENSION, true ) ) {
				// UM old version is active
				function um_jobboardwp_dependencies() {
					$allowed_html = array(
						'a'      => array(
							'href'   => array(),
							'target' => true,
						),
						'strong' => array(),
						'br'     => array(),
					);
					echo '<div class="error"><p>' . wp_kses( UM()->dependencies()->compare_versions( UM_JOBBOARDWP_REQUIRES, UM_JOBBOARDWP_VERSION, 'jobboardwp', UM_JOBBOARDWP_EXTENSION ), $allowed_html ) . '</p></div>';
				}

				add_action( 'admin_notices', 'um_jobboardwp_dependencies' );
			} elseif ( UM()->is_new_ui() && true !== UM()->dependencies()->compare_versions( UM_JOBBOARDWP_REQUIRES_NEW_UI, UM_JOBBOARDWP_VERSION, 'jobboardwp', UM_JOBBOARDWP_EXTENSION, true ) ) {
				// UM old version is active
				function um_jobboardwp_dependencies() {
					$allowed_html = array(
						'a'      => array(
							'href'   => array(),
							'target' => true,
						),
						'strong' => array(),
						'br'     => array(),
					);
					echo '<div class="error"><p>' . wp_kses( UM()->dependencies()->compare_versions( UM_JOBBOARDWP_REQUIRES_NEW_UI, UM_JOBBOARDWP_VERSION, 'jobboardwp', UM_JOBBOARDWP_EXTENSION ), $allowed_html ) . '</p></div>';
				}

				add_action( 'admin_notices', 'um_jobboardwp_dependencies' );
			} elseif ( ! UM()->dependencies()->jobboardwp_active_check() || ! function_exists( 'JB' ) || ! defined( 'JB_VERSION' ) ) {
				// JobBoardWP plugin is not active, or it's marked as active but isn't loaded (e.g. its folder was removed).
				function um_jobboardwp_dependencies() {
					$allowed_html = array(
						'strong' => array(),
					);
					// translators: %s is the JobBoardWP extension name.
					echo '<div class="error"><p>' . wp_kses( sprintf( __( 'Sorry. You must activate the <strong>JobBoardWP</strong> plugin to use the %s.', 'um-jobboardwp' ), UM_JOBBOARDWP_EXTENSION ), $allowed_html ) . '</p></div>';
				}

				add_action( 'admin_notices', 'um_jobboardwp_dependencies' );
			} elseif ( version_compare( JB_VERSION, UM_JOBBOARDWP_JB_REQUIRES, '<' ) ) {
				// JobBoardWP old version is active.
				function um_jobboardwp_dependencies() {
					$allowed_html = array(
						'strong' => array(),
					);
					// translators: %1$s is the JobBoardWP extension name; %2$s is the required JobBoardWP version.
					echo '<div class="error"><p>' . wp_kses( sprintf( __( 'The <strong>%1$s</strong> extension requires the <strong>JobBoardWP</strong> plugin to be %2$s or higher. Please update JobBoardWP to the latest version.', 'um-jobboardwp' ), UM_JOBBOARDWP_EXTENSION, UM_JOBBOARDWP_JB_REQUIRES ), $allowed_html ) . '</p></div>';
				}

				add_action( 'admin_notices', 'um_jobboardwp_dependencies' );
			} else {
				require_once UM_JOBBOARDWP_PATH . 'includes/class-um-jobboardwp.php';
				UM()->set_class( 'JobBoardWP', true );
			}
		}
	}
}


if ( ! function_exists( 'um_jobboardwp_activation_hook' ) ) {
	function um_jobboardwp_activation_hook() {
		//first install
		$version = get_option( 'um_jobboardwp_version' );
		if ( ! $version ) {
			update_option( 'um_jobboardwp_last_version_upgrade', UM_JOBBOARDWP_VERSION );
		}

		if ( UM_JOBBOARDWP_VERSION !== $version ) {
			update_option( 'um_jobboardwp_version', UM_JOBBOARDWP_VERSION );
		}

		//run setup
		if ( ! class_exists( 'um_ext\um_jobboardwp\common\Setup' ) ) {
			require_once UM_JOBBOARDWP_PATH . 'includes/common/class-setup.php';
		}

		$fmwp_setup = new um_ext\um_jobboardwp\common\Setup();
		$fmwp_setup->run_setup();
	}
}
register_activation_hook( UM_JOBBOARDWP_PLUGIN, 'um_jobboardwp_activation_hook' );

if ( ! function_exists( 'um_jobboardwp_maybe_version_upgrade' ) ) {
	/**
	 * Runs the extension setup once after the extension files were updated.
	 *
	 * WordPress doesn't fire the activation hook on plugin update (the plugin is re-activated silently),
	 * so new default settings and other changes of the activation routine would never be applied on existing sites.
	 * The check compares the stored `um_jobboardwp_version` option with the current extension version and,
	 * on mismatch, re-runs the activation routine (only the missing default settings are added,
	 * the saved settings are not overwritten).
	 *
	 * The first install is handled by the activation hook, so an empty stored version is skipped here.
	 * Hooked on `init` because the setup uses translations and Ultimate Member options.
	 *
	 * @since 1.1.0
	 */
	function um_jobboardwp_maybe_version_upgrade() {
		if ( ! function_exists( 'UM' ) ) {
			return;
		}

		$version = get_option( 'um_jobboardwp_version' );
		if ( empty( $version ) || UM_JOBBOARDWP_VERSION === $version ) {
			return;
		}

		// Avoid parallel runs right after update when many requests come at the same time. The lock expires after 1 minute.
		if ( false !== get_transient( 'um_jobboardwp_version_upgrade_lock' ) ) {
			return;
		}
		set_transient( 'um_jobboardwp_version_upgrade_lock', 1, MINUTE_IN_SECONDS );

		um_jobboardwp_activation_hook();

		delete_transient( 'um_jobboardwp_version_upgrade_lock' );
	}
}
add_action( 'init', 'um_jobboardwp_maybe_version_upgrade', 1 );
