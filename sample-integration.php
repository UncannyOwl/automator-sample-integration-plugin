<?php

namespace Uncanny_Automator\Integrations\Sample;

use Exception;
use Uncanny_Automator\App_Integrations\App_Integration;

/**
 * Class Sample_Integration
 *
 * Demonstrates the App Integration framework for Uncanny Automator.
 *
 * @property Sample_App_Helpers $helpers
 */
class Sample_Integration extends App_Integration {

	/**
	 * Get the integration configuration.
	 *
	 * @return array
	 */
	public static function get_config() {
		return array(
			'integration'  => 'SAMPLE_INTEGRATION',
			'name'         => 'Sample Integration',
			'api_endpoint' => 'v2/sample',
			'settings_id'  => 'sample-integration',
		);
	}

	/**
	 * Setup the integration.
	 *
	 * @return void
	 */
	protected function setup() {
		$this->helpers = new Sample_App_Helpers( self::get_config() );
		$this->set_icon_url( plugin_dir_url( __FILE__ ) . 'img/sample-icon.svg' );
		$this->setup_app_integration( self::get_config() );
	}

	/**
	 * Load all recipe parts and settings.
	 *
	 * @return void
	 */
	public function load() {

		// Settings page.
		new Sample_Settings( $this->dependencies, $this->get_settings_config() );

		// Actions.
		new Send_Email_Sample( $this->dependencies );

		// Triggers.
		new Post_Created_Sample_Trigger( $this->dependencies );
		new Comment_Submitted_Sample( $this->dependencies );

		// Conditions require Automator Pro installed and active.
		if ( class_exists( '\Uncanny_Automator_Pro\Action_Condition' ) ) {
			new User_Email_Contains_Text( $this->helpers );
		}
	}

	/**
	 * Check if the app is connected.
	 *
	 * @return bool
	 */
	protected function is_app_connected() {
		try {
			$this->helpers->get_credentials();
			return true;
		} catch ( Exception $e ) {
			return false;
		}
	}

	/**
	 * Register AJAX hooks for recipe builder UI fields.
	 *
	 * @return void
	 */
	public function register_hooks() {
		add_action( 'wp_ajax_automator_sample_get_posts', array( $this->helpers, 'ajax_get_posts' ) );
	}
}
