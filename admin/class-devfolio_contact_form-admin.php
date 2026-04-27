<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://kabeeralvi18@gmail.com
 * @since      1.0.0
 *
 * @package    Devfolio_contact_form
 * @subpackage Devfolio_contact_form/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Devfolio_contact_form
 * @subpackage Devfolio_contact_form/admin
 * @author     Kabeer Ali Alvi <kabeeralvi18@gmail.com>
 */
class Devfolio_contact_form_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Devfolio_contact_form_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Devfolio_contact_form_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_style( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'css/devfolio_contact_form-admin.css', array(), $this->version, 'all' );

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Devfolio_contact_form_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Devfolio_contact_form_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		wp_enqueue_script( $this->plugin_name, plugin_dir_url( __FILE__ ) . 'js/devfolio_contact_form-admin.js', array( 'jquery' ), $this->version, false );

	}


	
  // Add admin menu page
  public function devfolio_contact_form_add_admin_menu() {
      add_menu_page(
          __('Contact Form', 'devfolio_contact_form'),
          __('Devfolio Contact Form', 'devfolio_contact_form'),
          'manage_options',
          'devfolio_contact_form-settings',
          [$this, 'devfolio_contact_form_options_page'],
          'dashicons-admin-appearance',
          25
      );
	  add_submenu_page(
		'devfolio_contact_form-settings',
        'Contact Form',
        'Contact Form',
        'manage_options',
        'devfolio_contact_form-contact',  // ← different slug
        [$this, 'devfolio_contact_form_options_page']
	  );
  }
//   add_action('admin_menu', 'devfolio_contact_form_add_admin_menu');
  
  // Register settings
  public function devfolio_contact_form_settings_init() {
      add_settings_section(
          'devfolio_contact_form_options_section',
          __('Contact Form', 'devfolio_contact_form'),
          function() {
              
          },
          'devfolio_contact_form-settings'
      );
  
      
  }
//   add_action('admin_init', 'devfolio_contact_form_settings_init');
  
  // Create the options page
  public function devfolio_contact_form_options_page() {
      ?>
      <div class="wrap">
          <h1><?php echo esc_html(get_admin_page_title()); ?></h1>
          <form action="options.php" method="post">
              <?php
              settings_fields('devfolio_contact_form_options');
              do_settings_sections('devfolio_contact_form-settings');
              submit_button();
              ?>
          </form>
      </div>
      <?php
  }


}



