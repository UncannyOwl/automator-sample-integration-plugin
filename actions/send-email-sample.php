<?php

namespace Uncanny_Automator\Integrations\Sample;

/**
 * Class Send_Email_Sample
 *
 * Demonstrates an App Action that sends an email.
 *
 * @method Sample_App_Helpers get_item_helpers()
 * @property Sample_App_Helpers $helpers
 * @property Sample_Api_Caller $api
 */
class Send_Email_Sample extends \Uncanny_Automator\Recipe\App_Action {

	/**
	 * Setup the action configuration.
	 *
	 * @return void
	 */
	protected function setup_action() {

		$this->set_integration( 'SAMPLE_INTEGRATION' );
		$this->set_action_code( 'SEND_EMAIL_SAMPLE' );
		$this->set_action_meta( 'EMAIL_TO' );
		$this->set_is_pro( false );
		$this->set_requires_user( false );

		/* translators: %1$s: Email address token */
		$this->set_sentence(
			sprintf(
				esc_html_x( 'Send an email to {{an email address:%1$s}}', 'Sample Integration', 'uncanny-automator' ),
				$this->get_action_meta()
			)
		);

		$this->set_readable_sentence(
			esc_html_x( 'Send an {{email}} from Sample Integration', 'Sample Integration', 'uncanny-automator' )
		);

		$this->set_action_tokens(
			Sample_Tokens::get_email_action_token_definitions()
		);
	}

	/**
	 * Define the action's form options.
	 *
	 * @return array
	 */
	public function options() {

		return array(
			Automator()->helpers->recipe->field->text(
				array(
					'option_code' => 'EMAIL_FROM',
					'label'       => esc_html_x( 'From', 'Sample Integration', 'uncanny-automator' ),
					'description' => esc_html_x( 'The sender email address.', 'Sample Integration', 'uncanny-automator' ),
					'placeholder' => esc_html_x( 'Enter from email', 'Sample Integration', 'uncanny-automator' ),
					'input_type'  => 'email',
					'default'     => 'john@doe.com',
				)
			),
			Automator()->helpers->recipe->field->text(
				array(
					'option_code' => 'EMAIL_TO',
					'label'       => esc_html_x( 'To', 'Sample Integration', 'uncanny-automator' ),
					'input_type'  => 'email',
				)
			),
			Automator()->helpers->recipe->field->text(
				array(
					'option_code' => 'EMAIL_SUBJECT',
					'label'       => esc_html_x( 'Subject', 'Sample Integration', 'uncanny-automator' ),
					'input_type'  => 'text',
				)
			),
			Automator()->helpers->recipe->field->text(
				array(
					'option_code' => 'EMAIL_BODY',
					'label'       => esc_html_x( 'Body', 'Sample Integration', 'uncanny-automator' ),
					'input_type'  => 'textarea',
				)
			),
		);
	}

	/**
	 * Process the action.
	 *
	 * @param int   $user_id     The user ID.
	 * @param array $action_data The action data.
	 * @param int   $recipe_id   The recipe ID.
	 * @param array $args        Additional arguments.
	 * @param array $parsed      The parsed meta values.
	 *
	 * @return bool
	 */
	protected function process_action( $user_id, $action_data, $recipe_id, $args, $parsed ) {

		$action_meta = $action_data['meta'];

		$to      = sanitize_email( Automator()->parse->text( $action_meta['EMAIL_TO'], $recipe_id, $user_id, $args ) );
		$from    = sanitize_email( Automator()->parse->text( $action_meta['EMAIL_FROM'], $recipe_id, $user_id, $args ) );
		$subject = sanitize_text_field( Automator()->parse->text( $action_meta['EMAIL_SUBJECT'], $recipe_id, $user_id, $args ) );
		$body    = wp_filter_post_kses( stripslashes( Automator()->parse->text( $action_meta['EMAIL_BODY'], $recipe_id, $user_id, $args ) ) );

		$headers = array(
			'Content-Type: text/html; charset=utf-8',
			'From: ' . get_bloginfo( 'name' ) . ' <' . $from . '>',
			'Reply-To: ' . get_bloginfo( 'name' ) . ' <' . $from . '>',
		);

		$status = wp_mail( $to, $subject, $body, $headers );

		$status_string = $status
			? esc_html__( 'Email was sent', 'uncanny-automator' )
			: esc_html__( 'Email was not sent', 'uncanny-automator' );

		$this->hydrate_tokens(
			array(
				'STATUS' => $status_string,
			)
		);

		if ( ! $status ) {
			$this->add_log_error( $status_string );
			return false;
		}

		return true;
	}
}
