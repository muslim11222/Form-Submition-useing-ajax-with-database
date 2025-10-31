<?php 




if( !defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class ASFS_Ajax_Handler {

     //Constructor
     public function __construct(){
          register_activation_hook( __FILE__, array( $this, 'asfs_create_database_table' ) );

         
          

          add_action('wp_ajax_asfs_ajax', [$this, 'handle_form']);
          add_action('wp_ajax_nopriv_asfs_ajax', [$this, 'handle_form']);


     }

     /**
      * asfs_handle_form_submission
     */
    public function handle_form() {
          check_ajax_referer('asfs_nonce', 'nonce');

          global $wpdb;
          $table_name = $wpdb->prefix . 'asfs_submissions';

          $name = sanitize_text_field($_POST['name']);
          $email = sanitize_email($_POST['email']);

          $wpdb->insert( $table_name, array(
               'name' => $name,
               'email' => $email
          ));

           wp_send_json_success(['message' => 'Form submitted successfully!']);
    }


     /**
      * asfs_create_database_table
     */
     public function asfs_create_database_table() {
          global $wpdb;
          $table_name = $wpdb->prefix . 'asfs_submissions';
          $charset_collate = $wpdb->get_charset_collate();

          $sql = "CREATE TABLE $table_name (
               id mediumint(9) NOT NULL AUTO_INCREMENT,
               name VARCHAR(100) NOT NULL,
               email VARCHAR(100) NOT NULL,
               created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
               PRIMARY KEY  (id)


          )$charset_collate;";
          require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
          dbDelta($sql);
    }
}

?>