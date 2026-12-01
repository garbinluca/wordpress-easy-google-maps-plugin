<?php
/*
Plugin Name: Easy Google Maps
Plugin URI: 
Description: Inserisce mappe Google negli elementi con classe easy-google-maps.
Version: 0.2.0
Requires at least: 6.3
Requires PHP: 7.4
Author: Luca Garbin
Author URI: https://www.lucagarbin.it
License: GPL-2.0-or-later
*/

if( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

if( ! class_exists('EasyGoogleMaps') ) :

class EasyGoogleMaps {

    public $version = '0.2.0';
    private $pluginPath;

    public function __construct() {

        $this->pluginPath = plugin_dir_url(__FILE__);

    }

    public function initialize() {

        if(!$this->isRegisteredKey()) {
            add_action('admin_notices', array($this, 'showKeyAlert'));
        } else {
            add_action( 'wp_enqueue_scripts', array( $this, 'registerAssets' ) );
        }

    }

    public function registerAssets() {

        $apiUrl = add_query_arg(
            array(
                'key'      => rawurlencode( $this->getKey() ),
                'loading'  => 'async',
                'callback' => 'easyGoogleMapsInitCallback',
            ),
            'https://maps.googleapis.com/maps/api/js'
        );

        wp_register_script( 'easy-google-maps-js', $this->pluginPath . 'assets/scripts.js', array(), $this->version, array( 'in_footer' => true ) );
        // La callback è definita in scripts.js, che deve quindi essere eseguito prima dell'API.
        wp_register_script( 'google-maps-api', $apiUrl, array( 'easy-google-maps-js' ), null, array( 'in_footer' => true, 'strategy' => 'async' ) );

        wp_enqueue_script('easy-google-maps-js');
        wp_enqueue_script('google-maps-api');

    }

    private function isRegisteredKey() {
        return !(!defined('EASY_GOOGLE_MAPS_KEY') || !EASY_GOOGLE_MAPS_KEY || trim(EASY_GOOGLE_MAPS_KEY) == '');
    }

    private function getKey() {
        return EASY_GOOGLE_MAPS_KEY;
    }

    public function showKeyAlert() {

        echo '
            <div class="notice notice-warning is-dismissible">
                <p><strong>Easy Google Maps</strong>: <i>EASY_GOOGLE_MAPS_KEY</i> non impostata in wp-config.php.</p>
            </div>
        ';

    }

}


function easyGoogleMapsInstanceInit() {
    global $easeGoogleMapsInstance;

    // Instantiate only once.
    if( !isset($easeGoogleMapsInstance) ) {
        $easeGoogleMapsInstance = new EasyGoogleMaps();
        $easeGoogleMapsInstance->initialize();
    }
    return $easeGoogleMapsInstance;
}

easyGoogleMapsInstanceInit();

endif;
