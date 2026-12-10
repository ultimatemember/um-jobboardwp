<?php namespace um_ext\um_jobboardwp\frontend;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Profile
 *
 * @package um_ext\um_jobboardwp\frontend
 */
class Profile {

	/**
	 * Profile constructor.
	 */
	public function __construct() {
		add_filter( 'um_user_profile_tabs', array( $this, 'check_profile_tab_privacy' ), 1000, 1 );

		add_action( 'um_profile_content_jobboardwp', array( &$this, 'profile_tab_content' ) );
		add_action( 'um_profile_content_jobboardwp_dashboard', array( &$this, 'profile_tab_dashboard_content' ) );

		// JS templates are printed outside the profile tabs content, because the content is escaped with wp_kses().
		add_action( 'um_pre_profile_shortcode', array( &$this, 'custom_js_template_profile' ), 11 );
	}

	/**
	 * Add tabs based on user
	 *
	 * @param array $tabs
	 *
	 * @return array
	 *
	 * @since 1.0
	 */
	public function check_profile_tab_privacy( $tabs ) {
		if ( empty( $tabs['jobboardwp'] ) && empty( $tabs['jobboardwp_dashboard'] ) ) {
			return $tabs;
		}

		$user_id = um_user( 'ID' );
		if ( ! $user_id ) {
			return $tabs;
		}

		if ( um_user( 'disable_jobs_tab' ) ) {
			unset( $tabs['jobboardwp'] );
		}

		if ( um_user( 'disable_job_dashboard_tab' ) || ! um_is_myprofile() ) {
			unset( $tabs['jobboardwp_dashboard'] );
		}

		return $tabs;
	}

	/**
	 *
	 * @since 1.0
	 */
	public function profile_tab_content() {
		echo wp_kses( $this->apply_shortcodes_without_js_templates( '[jb_jobs employer-id="' . um_profile_id() . '" hide-search="1" hide-location-search="1" hide-filters="1" hide-job-types="1" /]' ), UM()->get_allowed_html( 'templates' ) );
	}

	/**
	 *
	 * @since 1.0
	 */
	public function profile_tab_dashboard_content() {
		echo wp_kses( $this->apply_shortcodes_without_js_templates( '[jb_jobs_dashboard /]' ), UM()->get_allowed_html( 'templates' ) );
	}

	/**
	 * Prints the JS templates of the active JobBoardWP profile tab.
	 *
	 * Works for the predefined User page and for any other page with the profile shortcode.
	 *
	 * @since 1.1.0
	 */
	public function custom_js_template_profile() {
		$active_tab = UM()->profile()->active_tab();
		if ( 'jobboardwp' === $active_tab ) {
			// Must match the `[jb_jobs]` shortcode attributes in profile_tab_content(). The shortcode doesn't pass `no-logo`,
			// so JobBoardWP takes it from the "jobs-list-no-logo" option.
			$jb_jobs_list = array(
				'employer-id'          => um_profile_id(),
				'hide-search'          => true,
				'no-logo'              => (bool) JB()->options()->get( 'jobs-list-no-logo' ),
				'hide-location-search' => true,
				'hide-filters'         => true,
				'hide-job-types'       => true,
			);
			JB()->get_template_part( 'js/jobs-list', $jb_jobs_list );
		} elseif ( 'jobboardwp_dashboard' === $active_tab ) {
			JB()->get_template_part( 'js/jobs-dashboard' );
		}
	}

	/**
	 * Applies the JobBoardWP shortcode without its JS templates.
	 *
	 * The profile tabs content is escaped with wp_kses(), which strips `<script>` tags but keeps their content.
	 * The JS templates are printed separately in custom_js_template_profile().
	 *
	 * @since 1.1.0
	 *
	 * @param string $shortcode JobBoardWP shortcode.
	 *
	 * @return string
	 */
	private function apply_shortcodes_without_js_templates( $shortcode ) {
		add_action( 'jb_change_template_part', array( &$this, 'jb_change_template_part' ) );
		$content = apply_shortcodes( $shortcode );
		remove_action( 'jb_change_template_part', array( &$this, 'jb_change_template_part' ) );

		return $content;
	}

	/**
	 * Skips the JS templates of the jobs list and jobs dashboard.
	 *
	 * @since 1.1.0
	 *
	 * @param string $template_name Template name passed by reference.
	 */
	public function jb_change_template_part( &$template_name ) {
		if ( 'js/jobs-list' === $template_name || 'js/jobs-dashboard' === $template_name ) {
			$template_name = '';
		}
	}
}
