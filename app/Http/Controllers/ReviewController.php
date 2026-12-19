<?php
/**
 * Records that the review request was answered or closed.
 *
 * @package WPIntegrations\KlaviyoConnector
 */

namespace WPIntegrations\KlaviyoConnector\Http\Controllers;

use WPIntegrations\KlaviyoConnector\Services\ReviewPrompt;

defined( 'ABSPATH' ) || exit;

final class ReviewController extends Controller {

	/** @var ReviewPrompt */
	private $prompt;

	public function __construct( ReviewPrompt $prompt ) {
		$this->prompt = $prompt;
	}

	public function dismiss( \WP_REST_Request $request ): \WP_REST_Response {
		$this->prompt->dismiss();
		return $this->ok();
	}
}
