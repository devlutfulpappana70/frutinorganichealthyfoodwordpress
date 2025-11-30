<?php
// Block direct access
if( !defined( 'ABSPATH' ) ){
    exit();
}
/**
 * @Packge     : Frutin
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */

// enqueue css
function frutin_common_custom_css(){
	wp_enqueue_style( 'frutin-color-schemes', get_template_directory_uri().'/assets/css/color.schemes.css' );

    $CustomCssOpt  = frutin_opt( 'frutin_css_editor' );
	if( $CustomCssOpt ){
		$CustomCssOpt = $CustomCssOpt;
	}else{
		$CustomCssOpt = '';
	}

    $customcss = "";
    
    if( get_header_image() ){
        $frutin_header_bg =  get_header_image();
    }else{
        if( frutin_meta( 'page_breadcrumb_settings' ) == 'page' ){
            if( ! empty( frutin_meta( 'breadcumb_image' ) ) ){
                $frutin_header_bg = frutin_meta( 'breadcumb_image' );
            }
        }
    }
    
    if( !empty( $frutin_header_bg ) ){
        $customcss .= ".breadcumb-wrapper{
            background-image:url('{$frutin_header_bg}')!important;
        }";
    }
    
	// theme color
	$frutinthemecolor = frutin_opt('frutin_theme_color');

    if( !empty( $frutinthemecolor ) ){
        list($r, $g, $b) = sscanf( $frutinthemecolor, "#%02x%02x%02x");

        $frutin_real_color = $r.','.$g.','.$b;
        if( !empty( $frutinthemecolor ) ) {
            $customcss .= ":root {
                --theme-color: rgb({$frutin_real_color});
            }";
        }
    }

    // Theme color 2
	$frutinthemecolor2 = frutin_opt('frutin_theme_color2'); 
    if( !empty( $frutinthemecolor2 ) ){
        list($r, $g, $b) = sscanf( $frutinthemecolor2, "#%02x%02x%02x");

        $frutin_real_color = $r.','.$g.','.$b;
        if( !empty( $frutinthemecolor2 ) ) {
            $customcss .= ":root {
            --theme-color2: rgb({$frutin_real_color});
            }";
        }
    }

     // Heading  color
	$frutinheadingcolor = frutin_opt('frutin_heading_color');
    if( !empty( $frutinheadingcolor ) ){
        list($r, $g, $b) = sscanf( $frutinheadingcolor, "#%02x%02x%02x");

        $frutin_real_color = $r.','.$g.','.$b;
        if( !empty( $frutinheadingcolor ) ) {
            $customcss .= ":root {
                --title-color: rgb({$frutin_real_color});
            }";
        }
    }
    // Body color
	$frutinbodycolor = frutin_opt('frutin_body_color');
    if( !empty( $frutinbodycolor ) ){
        list($r, $g, $b) = sscanf( $frutinbodycolor, "#%02x%02x%02x");

        $frutin_real_color = $r.','.$g.','.$b;
        if( !empty( $frutinbodycolor ) ) {
            $customcss .= ":root {
                --body-color: rgb({$frutin_real_color});
            }";
        }
    }

     // Body font
     $frutinbodyfont = frutin_opt('frutin_theme_body_font', 'font-family');
     if( !empty( $frutinbodyfont ) ) {
         $customcss .= ":root {
             --body-font: $frutinbodyfont ;
         }";
     }
 
     // Heading font
     $frutinheadingfont = frutin_opt('frutin_theme_heading_font', 'font-family');
     if( !empty( $frutinheadingfont ) ) {
         $customcss .= ":root {
             --title-font: $frutinheadingfont ;
         }";
     }

	if( !empty( $CustomCssOpt ) ){
		$customcss .= $CustomCssOpt;
	}

    wp_add_inline_style( 'frutin-color-schemes', $customcss );
}
add_action( 'wp_enqueue_scripts', 'frutin_common_custom_css', 100 );