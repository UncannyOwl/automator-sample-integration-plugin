<?php

namespace Uncanny_Automator\Integrations\Sample;

/**
 * Class Comment_Submitted_Sample
 *
 * Demonstrates an anonymous App Trigger that fires when a comment is submitted.
 * Anonymous triggers fire for any site visitor, including non-logged-in users.
 * Only one anonymous trigger per "Everyone" recipe can be used.
 *
 * @method Sample_App_Helpers get_item_helpers()
 * @property Sample_App_Helpers $helpers
 * @property Sample_Api_Caller $api
 */
class Comment_Submitted_Sample extends \Uncanny_Automator\Recipe\App_Trigger {

	/**
	 * Setup the trigger configuration.
	 *
	 * @return void
	 */
	protected function setup_trigger() {

		// Set as anonymous so it fires for non-logged-in visitors too.
		$this->set_trigger_type( 'anonymous' );
		$this->set_is_login_required( false );

		$this->set_integration( 'SAMPLE_INTEGRATION' );
		$this->set_trigger_code( 'COMMENT_SUBMITTED' );
		$this->set_trigger_meta( 'POST' );

		/* translators: %1$s: Post token */
		$this->set_sentence(
			sprintf(
				esc_html_x( 'A comment is submitted on {{a post:%1$s}}', 'Sample Integration', 'uncanny-automator' ),
				'POST'
			)
		);

		$this->set_readable_sentence(
			esc_html_x( 'A comment is submitted on {{a post}}', 'Sample Integration', 'uncanny-automator' )
		);

		$this->add_action( 'comment_post', 90, 3 );
	}

	/**
	 * Define the trigger's form options.
	 *
	 * @return array
	 */
	public function options() {
		return array(
			$this->helpers->get_post_type_option_config( 'POST_TYPE' ),
			$this->helpers->get_post_option_config( 'POST', 'POST_TYPE' ),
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

		if ( ! isset( $trigger['meta']['POST'] ) || ! isset( $trigger['meta']['POST_TYPE'] ) ) {
			return false;
		}

		$selected_post_type = $trigger['meta']['POST_TYPE'];
		$selected_post      = $trigger['meta']['POST'];

		list( $comment_id, $approved, $comment_data ) = $hook_args;

		// Check post type match.
		if ( '-1' !== $selected_post_type && $selected_post_type !== get_post_type( $comment_data['comment_post_ID'] ) ) {
			return false;
		}

		// Check specific post match.
		if ( '-1' !== $selected_post && (string) $selected_post !== (string) $comment_data['comment_post_ID'] ) {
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
		return array_merge( $tokens, Sample_Tokens::get_comment_token_definitions() );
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

		list( $comment_id, $approved, $comment_data ) = $hook_args;

		return array(
			'POST_TYPE'      => get_post_type( $comment_data['comment_post_ID'] ),
			'POST'           => get_the_title( $comment_data['comment_post_ID'] ),
			'COMMENT_AUTHOR' => $comment_data['comment_author'],
			'COMMENT_EMAIL'  => $comment_data['comment_author_email'],
			'COMMENT_TEXT'   => $comment_data['comment_content'],
		);
	}
}
