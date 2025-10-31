
<?php 



if( !defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly
}

class ASFS_Form {

     //constructor
     public function __construct() {
          add_shortcode('asfs_form', array($this, 'render_form_shortcode'));
          add_action('wp_enqueue_scripts', array($this, 'asfs_enqueue_scripts'));
     }

     /**
      * asfs_enqueue_scripts
     */
    public function asfs_enqueue_scripts() {
          wp_enqueue_script('asfs-ajax-script', ASFS_URL . 'assets/js/ajax-form.js', array('jquery'), '1.0.0', true );

          wp_localize_script('asfs-ajax-script', 'asfs_ajax', array(
               'ajax_url' => admin_url('admin-ajax.php'),
               'nonce'    => wp_create_nonce('asfs_nonce')
     ) );

    }


     /**
      * render_form_shortcode
     */
    public function render_form_shortcode() {
          ob_start();

          ?>
               <form id="asfs-form">
                    <input type="text" name="name" placeholder="Enter Your Name..." required> <br> <br>
                    <input type="email" name="email" placeholder="Enter Your Email..." required> <br> <br>

                    <button type="submit">Submit</button>
               </form>
               <div id="asfs-message"></div>

          <?php 

          return ob_get_clean();
    }

}



?>