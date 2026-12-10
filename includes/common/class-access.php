<?php namespace um_ext\um_jobboardwp\common;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Access
 *
 * Keeps the real job titles in the JobBoardWP job expiration reminder emails when the jobs are restricted
 * by Ultimate Member.
 *
 * @package um_ext\um_jobboardwp\common
 */
class Access {

	/**
	 * Access constructor.
	 */
	public function __construct() {
		add_action( 'jb_before_check_for_reminder_expired_jobs', array( &$this, 'before_check_for_reminder_expired_jobs' ) );
	}

	/**
	 * Disables the restricted content title replacement for jobs while JobBoardWP checks the jobs for the expiration
	 * reminder.
	 *
	 * @since 1.1.0
	 */
	public function before_check_for_reminder_expired_jobs() {
		add_filter( 'um_ignore_restricted_title', array( &$this, 'ignore_job_restricted_title' ), 10, 2 );
		add_action( 'jb_after_check_for_reminder_expired_jobs', array( &$this, 'after_check_for_reminder_expired_jobs' ) );
	}

	/**
	 * Ignores the restricted content title for jobs.
	 *
	 * @since 1.1.0
	 *
	 * @param bool $ignore_title Whether to ignore the restricted content title.
	 * @param int  $id           Post ID.
	 *
	 * @return bool
	 */
	public function ignore_job_restricted_title( $ignore_title, $id ) {
		$maybe_job = get_post( $id );
		if ( ! $maybe_job || 'jb-job' !== $maybe_job->post_type ) {
			return $ignore_title;
		}

		return true;
	}

	/**
	 * Restores the restricted content title replacement after the expiration reminder check.
	 *
	 * @since 1.1.0
	 */
	public function after_check_for_reminder_expired_jobs() {
		remove_filter( 'um_ignore_restricted_title', array( &$this, 'ignore_job_restricted_title' ) );
	}
}
