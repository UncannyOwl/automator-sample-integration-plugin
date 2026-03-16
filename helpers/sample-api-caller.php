<?php

namespace Uncanny_Automator\Integrations\Sample;

use Uncanny_Automator\App_Integrations\Api_Caller;

/**
 * Class Sample_Api_Caller
 *
 * Handles API requests for the Sample Integration.
 *
 * In a real integration, this class would handle communication with
 * an external API through Automator's API server.
 */
class Sample_Api_Caller extends Api_Caller {

	/**
	 * Prepare the credentials for inclusion in API requests.
	 *
	 * @param array $credentials The stored credentials.
	 * @param array $args        Optional arguments.
	 *
	 * @return string JSON-encoded credentials.
	 */
	public function prepare_request_credentials( $credentials, $args = array() ) {

		return wp_json_encode(
			array(
				'api_key' => $credentials['api_key'] ?? '',
			)
		);
	}
}
