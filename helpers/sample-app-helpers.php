<?php

namespace Uncanny_Automator\Integrations\Sample;

use Exception;
use Uncanny_Automator\App_Integrations\App_Helpers;

/**
 * Class Sample_App_Helpers
 *
 * Provides helper methods for the Sample Integration including
 * credentials management, AJAX handlers, and recipe field configurations.
 */
class Sample_App_Helpers extends App_Helpers {

	/**
	 * Meta key used for the post type select field.
	 */
	const ACTION_POST_TYPE_META_KEY = 'POST_TYPE';

	/**
	 * Meta key used for the post select field.
	 */
	const ACTION_POST_META_KEY = 'POST';

	/**
	 * Set custom option names for credential storage.
	 *
	 * @return void
	 */
	public function set_properties() {
		$this->set_credentials_option_name( 'automator_sample_credentials' );
		$this->set_account_option_name( 'automator_sample_account' );
	}

	/**
	 * Validate credentials before use.
	 *
	 * @param mixed $credentials The credentials to validate.
	 * @param array $args        Optional arguments.
	 *
	 * @return mixed
	 * @throws Exception If credentials are empty.
	 */
	public function validate_credentials( $credentials, $args = array() ) {

		if ( empty( $credentials ) ) {
			throw new Exception( esc_html__( 'Sample Integration is not connected.', 'uncanny-automator' ) );
		}

		return $credentials;
	}

	/**
	 * Get account info for the settings page display.
	 *
	 * @return array
	 */
	public function get_account_info() {

		try {
			$credentials = $this->get_credentials();
		} catch ( Exception $e ) {
			return array();
		}

		return array(
			'name'  => $credentials['name'] ?? '',
			'email' => $credentials['email'] ?? '',
		);
	}

	/**
	 * Get post types as dropdown options.
	 *
	 * @return array
	 */
	public function get_post_types() {

		$options   = array();
		$options[] = array(
			'text'  => esc_html__( 'Any post type', 'uncanny-automator' ),
			'value' => '-1',
		);

		$post_types = get_post_types( array(), 'objects' );

		foreach ( $post_types as $type ) {
			$options[] = array(
				'text'  => $type->labels->singular_name,
				'value' => $type->name,
			);
		}

		return $options;
	}

	/**
	 * Get the post type select field configuration.
	 *
	 * @param string $option_code The option code for the field.
	 *
	 * @return array
	 */
	public function get_post_type_option_config( $option_code = 'POST_TYPE' ) {
		return array(
			'input_type'  => 'select',
			'option_code' => $option_code,
			'label'       => esc_html_x( 'Post type', 'Sample Integration', 'uncanny-automator' ),
			'required'    => true,
			'options'     => $this->get_post_types(),
			'placeholder' => esc_html_x( 'Please select a post type', 'Sample Integration', 'uncanny-automator' ),
		);
	}

	/**
	 * Get the post select field configuration (depends on post type).
	 *
	 * @param string $option_code   The option code for the field.
	 * @param string $post_type_key The meta key of the parent post type field.
	 *
	 * @return array
	 */
	public function get_post_option_config( $option_code = 'POST', $post_type_key = 'POST_TYPE' ) {
		return array(
			'input_type'            => 'select',
			'option_code'           => $option_code,
			'label'                 => esc_html_x( 'Post', 'Sample Integration', 'uncanny-automator' ),
			'required'              => true,
			'supports_custom_value' => true,
			'ajax'                  => array(
				'endpoint'      => 'automator_sample_get_posts',
				'event'         => 'parent_fields_change',
				'listen_fields' => array( $post_type_key ),
			),
		);
	}

	/**
	 * AJAX handler for fetching posts based on selected post type.
	 *
	 * @return void
	 */
	public function ajax_get_posts() {

		Automator()->utilities->ajax_auth_check();

		$values = automator_filter_input_array( 'values', INPUT_POST );

		$options   = array();
		$options[] = array(
			'text'  => esc_html__( 'Any post', 'uncanny-automator' ),
			'value' => '-1',
		);

		if ( empty( $values[ self::ACTION_POST_TYPE_META_KEY ] ) ) {
			$this->ajax_error(
				esc_html__( 'Please select the post type first.', 'uncanny-automator' )
			);
		}

		$posts = get_posts(
			array(
				'post_type'   => sanitize_text_field( $values[ self::ACTION_POST_TYPE_META_KEY ] ),
				'numberposts' => -1,
			)
		);

		foreach ( $posts as $post ) {
			$options[] = array(
				'text'  => $post->post_title,
				'value' => $post->ID,
			);
		}

		$this->ajax_success( $options );
	}

	/**
	 * Check if a post is being published for the first time.
	 *
	 * @param \WP_Post $post        The post object.
	 * @param \WP_Post $post_before The post object before the update.
	 *
	 * @return bool
	 */
	public function post_is_being_published( $post, $post_before ) {

		// If this post is not published yet, bail.
		if ( 'publish' !== $post->post_status ) {
			return false;
		}

		// If this post was already published, bail.
		if ( ! empty( $post_before->post_status ) && 'publish' === $post_before->post_status ) {
			return false;
		}

		return true;
	}
}
