<?php

/**
 * Define the internationalization functionality
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @link       https://kabeeralvi18@gmail.com
 * @since      1.0.0
 *
 * @package    Devfolio_contact_form
 * @subpackage Devfolio_contact_form/includes
 */

/**
 * Define the internationalization functionality.
 *
 * Loads and defines the internationalization files for this plugin
 * so that it is ready for translation.
 *
 * @since      1.0.0
 * @package    Devfolio_contact_form
 * @subpackage Devfolio_contact_form/includes
 * @author     Kabeer Ali Alvi <kabeeralvi18@gmail.com>
 */
class Devfolio_contact_form_i18n {


	/**
	 * Load the plugin text domain for translation.
	 *
	 * @since    1.0.0
	 */
	public function load_plugin_textdomain() {

		load_plugin_textdomain(
			'devfolio_contact_form',
			false,
			dirname( dirname( plugin_basename( __FILE__ ) ) ) . '/languages/'
		);

	}



}
