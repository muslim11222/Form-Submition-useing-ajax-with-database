





<?php

/** 
 * Plugin Name: Ajax Simple From Project with database
 * Description: this is a simple ajax form with database plugin
 * Author: Muslim khan
 * Version: 1.0.0
 * 
 */

  if( ! defined('ABSPATH'))  {
     exit; // Exit if accessed directly
 }

 define('ASFS_PATH', plugin_dir_path(__FILE__));
 define('ASFS_URL', plugin_dir_url(__FILE__));

 //include classes
 require_once ASFS_PATH . 'includes/class-ajax-form.php';
 require_once ASFS_PATH . 'includes/class-ajax-handler.php';

 // initialize the all class
new ASFS_Form();
new ASFS_Ajax_Handler();

?>