<?php
/**
 * Plugin Name: Automator Sample Integration
 * Description: Demonstrates how to build a custom Uncanny Automator App Integration.
 * Version: 2.0.0
 * Author: Uncanny Owl
 * Author URI: https://www.uncannyowl.com
 */

if ( ! defined( 'ABSPATH' ) ) {
	return;
}

add_action( 'automator_add_integration', 'sample_integration_load_files' );

/**
 * Load the integration files and bootstrap the integration.
 *
 * @return void
 */
function sample_integration_load_files() {

	// Bail if Uncanny Automator is not active or outdated.
	if ( ! class_exists( '\Uncanny_Automator\App_Integrations\App_Integration' ) ) {
		return;
	}

	$base_dir = __DIR__;

	// Core classes.
	require_once $base_dir . '/helpers/sample-app-helpers.php';
	require_once $base_dir . '/helpers/sample-api-caller.php';
	require_once $base_dir . '/tokens/sample-tokens.php';

	// Settings page.
	require_once $base_dir . '/settings/sample-settings.php';

	// Actions.
	require_once $base_dir . '/actions/send-email-sample.php';

	// Triggers.
	require_once $base_dir . '/triggers/post-created-sample.php';
	require_once $base_dir . '/triggers/anon-comment-submitted.php';

	// Conditions (require Automator Pro).
	if ( class_exists( '\Uncanny_Automator_Pro\Action_Condition' ) ) {
		require_once $base_dir . '/conditions/user-email-contains-text.php';
	}

	// Integration entry point.
	require_once $base_dir . '/sample-integration.php';

	// Bootstrap via load.php.
	require_once $base_dir . '/load.php';
}
