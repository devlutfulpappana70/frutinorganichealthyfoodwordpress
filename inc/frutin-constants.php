<?php
/**
 * @Packge     : Frutin
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// Block direct access
if ( !defined( 'ABSPATH' ) ) {
    exit;
}

/**
 *
 * Define constant 
 *
 */

// Base URI
if ( ! defined( 'FRUTIN_DIR_URI' ) ) {
    define('FRUTIN_DIR_URI', get_parent_theme_file_uri().'/' );
}

// Assist URI
if ( ! defined( 'FRUTIN_DIR_ASSIST_URI' ) ) {
    define( 'FRUTIN_DIR_ASSIST_URI', get_theme_file_uri('/assets/') );
}


// Css File URI
if ( ! defined( 'FRUTIN_DIR_CSS_URI' ) ) {
    define( 'FRUTIN_DIR_CSS_URI', get_theme_file_uri('/assets/css/') );
}

// Js File URI
if (!defined('FRUTIN_DIR_JS_URI')) {
    define('FRUTIN_DIR_JS_URI', get_theme_file_uri('/assets/js/'));
}


// Base Directory
if (!defined('FRUTIN_DIR_PATH')) {
    define('FRUTIN_DIR_PATH', get_parent_theme_file_path() . '/');
}

//Inc Folder Directory
if (!defined('FRUTIN_DIR_PATH_INC')) {
    define('FRUTIN_DIR_PATH_INC', FRUTIN_DIR_PATH . 'inc/');
}

//FRUTIN framework Folder Directory
if (!defined('FRUTIN_DIR_PATH_FRAM')) {
    define('FRUTIN_DIR_PATH_FRAM', FRUTIN_DIR_PATH_INC . 'frutin-framework/');
}

//Hooks Folder Directory
if (!defined('FRUTIN_DIR_PATH_HOOKS')) {
    define('FRUTIN_DIR_PATH_HOOKS', FRUTIN_DIR_PATH_INC . 'hooks/');
}

//Demo Data Folder Directory Path
if( !defined( 'FRUTIN_DEMO_DIR_PATH' ) ){
    define( 'FRUTIN_DEMO_DIR_PATH', FRUTIN_DIR_PATH_INC.'demo-data/' );
}
    
//Demo Data Folder Directory URI
if( !defined( 'FRUTIN_DEMO_DIR_URI' ) ){
    define( 'FRUTIN_DEMO_DIR_URI', FRUTIN_DIR_URI.'inc/demo-data/' );
}