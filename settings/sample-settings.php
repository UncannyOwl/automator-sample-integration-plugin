<?php

namespace Uncanny_Automator\Integrations\Sample;

use Uncanny_Automator\Settings\App_Integration_Settings;
use Uncanny_Automator\Settings\OAuth_App_Integration;

/**
 * Class Sample_Settings
 *
 * Settings page for the Sample Integration, demonstrating the
 * App Integration Settings framework with OAuth support.
 *
 * @property Sample_App_Helpers $helpers
 */
class Sample_Settings extends App_Integration_Settings {

	use OAuth_App_Integration;

	/**
	 * Get the formatted account info for the connected user display.
	 *
	 * This is required by App_Integration_Settings. It provides the data
	 * shown in the bottom-left panel when the integration is connected.
	 *
	 * @return array {
	 *     @type string $avatar_type  Either 'text' (first letter) or 'image' (URL).
	 *     @type string $avatar_value The letter or image URL.
	 *     @type string $main_info    Primary display text (e.g., user name).
	 *     @type string $additional   Secondary display text (e.g., email).
	 * }
	 */
	protected function get_formatted_account_info() {

		$account = $this->helpers->get_account_info();

		$name = $account['name'] ?? '';

		return array(
			'avatar_type'  => 'text',
			'avatar_value' => ! empty( $name ) ? mb_substr( $name, 0, 1 ) : 'S',
			'main_info'    => ! empty( $name )
				? sprintf(
					/* translators: %s: Connected account name */
					esc_html_x( 'Connected as: %s', 'Sample Integration', 'uncanny-automator' ),
					esc_html( $name )
				)
				: esc_html_x( 'Connected', 'Sample Integration', 'uncanny-automator' ),
			'additional'   => $account['email'] ?? '',
		);
	}

	/**
	 * Cleanup before disconnecting.
	 *
	 * Called automatically before credentials are deleted.
	 * Use this to clean up any cached data, transients, or options
	 * specific to the connected account.
	 *
	 * @param array $response The response array.
	 * @param array $data     The request data.
	 *
	 * @return array The modified response.
	 */
	protected function before_disconnect( $response, $data ) {

		// Clean up any cached data for this integration.
		delete_option( 'automator_sample_cached_data' );

		return $response;
	}
}
