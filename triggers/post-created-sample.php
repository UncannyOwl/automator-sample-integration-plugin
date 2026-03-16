<?php

namespace Uncanny_Automator\Integrations\Sample;

/**
 * Class Post_Created_Sample_Trigger
 *
 * Demonstrates a logged-in App Trigger that fires when a post is published.
 * Logged-in triggers require a user and allow counting/limiting how many times
 * a user can trigger the recipe. They also allow multiple triggers per recipe.
 *
 * @method Sample_App_Helpers get_item_helpers()
 * @property Sample_App_Helpers $helpers
 * @property Sample_Api_Caller $api
 */
class Post_Created_Sample_Trigger extends \Uncanny_Automator\Recipe\App_Trigger {

	/**
	 * Setup the trigger configuration.
	 *
	 * @return void
	 */
	protected function setup_trigger() {

		$this->set_integration( 'SAMPLE_INTEGRATION' );
		$this->set_trigger_code( 'POST_CREATED_SAMPLE' );
		$this->set_trigger_meta( 'POST_TYPE' );

		/* translators: %1$s: Post type token */
		$this->set_sentence(
			sprintf(
				esc_html_x( '{{A post type:%1$s}} is created', 'Sample Integration', 'uncanny-automator' ),
				'POST_TYPE'
			)
		);

		$this->set_readable_sentence(
			esc_html_x( '{{A post type}} is created', 'Sample Integration', 'uncanny-automator' )
		);

		$this->add_action( 'wp_after_insert_post', 90, 4 );
	}

	/**
	 * Define the trigger's form options.
	 *
	 * @return array
	 */
	public function options() {
		return array(
			$this->helpers->get_post_type_option_config( 'POST_TYPE' ),
		);
	}

	/**
	 * Validate whether the trigger should fire.
	 *
	 * @param array $trigger  The trigger configuration including meta values.
	 * @param array $hook_args The arguments passed by the WordPress hook.
	 *
	 * @return bool
	 */
	public function validate( $trigger, $hook_args ) {

		if ( ! isset( $trigger['meta']['POST_TYPE'] ) ) {
			return false;
		}

		$selected_post_type = $trigger['meta']['POST_TYPE'];

		list( $post_id, $post, $update, $post_before ) = $hook_args;

		// Check if a specific post type was selected and it matches.
		if ( '-1' !== $selected_post_type && $selected_post_type !== $post->post_type ) {
			return false;
		}

		// Make sure the post is being published for the first time.
		if ( ! $this->helpers->post_is_being_published( $post, $post_before ) ) {
			return false;
		}

		return true;
	}

	/**
	 * Define additional tokens for this trigger.
	 *
	 * @param array $trigger The trigger configuration.
	 * @param array $tokens  Existing tokens.
	 *
	 * @return array
	 */
	public function define_tokens( $trigger, $tokens ) {
		return array_merge( $tokens, Sample_Tokens::get_post_token_definitions() );
	}

	/**
	 * Hydrate token values when the trigger fires.
	 *
	 * @param array $trigger  The trigger configuration.
	 * @param array $hook_args The arguments passed by the WordPress hook.
	 *
	 * @return array
	 */
	public function hydrate_tokens( $trigger, $hook_args ) {

		list( $post_id, $post ) = $hook_args;

		return array(
			'POST_TYPE'  => $post->post_type,
			'POST_TITLE' => $post->post_title,
			'POST_URL'   => get_permalink( $post->ID ),
			'POST_ID'    => $post->ID,
		);
	}
}
