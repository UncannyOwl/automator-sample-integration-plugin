<?php

namespace Uncanny_Automator\Integrations\Sample;

/**
 * Class Sample_Tokens
 *
 * Provides static token definitions for Sample Integration triggers and actions.
 * Centralizing token definitions keeps triggers and actions clean.
 */
class Sample_Tokens {

	/**
	 * Get token definitions for post-related data.
	 *
	 * @return array
	 */
	public static function get_post_token_definitions() {
		return array(
			array(
				'tokenId'   => 'POST_TITLE',
				'tokenName' => esc_html_x( 'Post title', 'Sample Integration', 'uncanny-automator' ),
				'tokenType' => 'text',
			),
			array(
				'tokenId'   => 'POST_URL',
				'tokenName' => esc_html_x( 'Post URL', 'Sample Integration', 'uncanny-automator' ),
				'tokenType' => 'url',
			),
			array(
				'tokenId'   => 'POST_ID',
				'tokenName' => esc_html_x( 'Post ID', 'Sample Integration', 'uncanny-automator' ),
				'tokenType' => 'int',
			),
		);
	}

	/**
	 * Get token definitions for comment-related data.
	 *
	 * @return array
	 */
	public static function get_comment_token_definitions() {
		return array(
			array(
				'tokenId'   => 'COMMENT_AUTHOR',
				'tokenName' => esc_html_x( 'Comment author', 'Sample Integration', 'uncanny-automator' ),
				'tokenType' => 'text',
			),
			array(
				'tokenId'   => 'COMMENT_EMAIL',
				'tokenName' => esc_html_x( 'Comment email', 'Sample Integration', 'uncanny-automator' ),
				'tokenType' => 'email',
			),
			array(
				'tokenId'   => 'COMMENT_TEXT',
				'tokenName' => esc_html_x( 'Comment text', 'Sample Integration', 'uncanny-automator' ),
				'tokenType' => 'text',
			),
		);
	}

	/**
	 * Get token definitions for the email action.
	 *
	 * @return array
	 */
	public static function get_email_action_token_definitions() {
		return array(
			'STATUS' => array(
				'name' => esc_html_x( 'Send status', 'Sample Integration', 'uncanny-automator' ),
				'type' => 'text',
			),
		);
	}
}
