<?php

namespace Uncanny_Automator\Integrations\Sample;

/**
 * Class User_Email_Contains_Text
 *
 * Demonstrates a condition that checks if the user's email contains specific text.
 * Conditions require Automator Pro installed and active.
 */
class User_Email_Contains_Text extends \Uncanny_Automator_Pro\Action_Condition {

	/**
	 * Define the condition configuration.
	 *
	 * @return void
	 */
	public function define_condition() {

		$this->integration   = 'SAMPLE_INTEGRATION';
		$this->name          = esc_html_x( 'User email contains text', 'Sample Integration', 'uncanny-automator' );
		$this->code          = 'USER_EMAIL_CONTAINS_TEXT';
		$this->requires_user = true;

		/* translators: %s: Text token */
		$this->dynamic_name = sprintf(
			esc_html_x( 'User email contains {{text:%s}}', 'Sample Integration', 'uncanny-automator' ),
			'TEXT'
		);
	}

	/**
	 * Define the condition's form fields.
	 *
	 * @return array
	 */
	public function fields() {

		return array(
			$this->field->text(
				array(
					'option_code'            => 'TEXT',
					'label'                  => esc_html_x( 'Text', 'Sample Integration', 'uncanny-automator' ),
					'show_label_in_sentence' => true,
					'placeholder'            => esc_html_x( 'Text', 'Sample Integration', 'uncanny-automator' ),
					'input_type'             => 'text',
					'required'               => true,
				)
			),
		);
	}

	/**
	 * Evaluate the condition.
	 *
	 * Must call $this->condition_failed() if the condition is not met.
	 * If the condition is met, do nothing and let the action run.
	 *
	 * @return void
	 */
	public function evaluate_condition() {

		$text       = mb_strtolower( $this->get_parsed_option( 'TEXT' ) );
		$user_data  = get_userdata( $this->user_id );
		$user_email = mb_strtolower( $user_data->user_email );

		if ( false === strpos( $user_email, $text ) ) {

			$log_error = sprintf(
				/* translators: 1: User email, 2: Search text */
				esc_html__( 'User email "%1$s" doesn\'t contain "%2$s"', 'uncanny-automator' ),
				$user_email,
				$text
			);

			$this->condition_failed( $log_error );
		}
	}
}
