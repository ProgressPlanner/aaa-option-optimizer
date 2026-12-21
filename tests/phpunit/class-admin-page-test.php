<?php
/**
 * Tests for the admin page.
 *
 * @package Progress_Planner\OptionOptimizer
 */

namespace Progress_Planner\OptionOptimizer\Tests;

use Progress_Planner\OptionOptimizer\Admin_Page;

/**
 * @covers \Progress_Planner\OptionOptimizer\Admin_Page
 */
class Admin_Page_Test extends Test_Case {

	/**
	 * Missing activation data must not produce a fictitious comparison.
	 *
	 * @return void
	 */
	public function test_stats_without_starting_point() {
		\add_filter( 'pre_option_option_optimizer', '__return_empty_array' );
		\ob_start();
		try {
			$page = new Admin_Page();
			$page->render_admin_page_ajax();
			$html = \ob_get_contents();
		} finally {
			\ob_end_clean();
			\remove_filter( 'pre_option_option_optimizer', '__return_empty_array' );
		}

		$this->assertStringContainsString( 'You currently have', $html );
		$this->assertStringNotContainsString( 'When you started', $html );
	}
}
