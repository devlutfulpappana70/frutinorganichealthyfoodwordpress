<?php
/**
 * @Packge     : Frutin
 * @Version    : 1.0
 * @Author     : Themeholy
 * @Author URI : https://themeforest.net/user/themeholy
 *
 */


// Block direct access
if( ! defined( 'ABSPATH' ) ){
    exit;
}

 // theme option callback
function frutin_opt( $id = null, $url = null ){
    global $frutin_opt;

    if( $id && $url ){

        if( isset( $frutin_opt[$id][$url] ) && $frutin_opt[$id][$url] ){
            return $frutin_opt[$id][$url];
        }
    }else{
        if( isset( $frutin_opt[$id] )  && $frutin_opt[$id] ){
            return $frutin_opt[$id];
        }
    }
}


// theme logo
function frutin_theme_logo() {
    // escaping allow html
    $allowhtml = array(
        'a'    => array(
            'href' => array()
        ),
        'span' => array(),
        'i'    => array(
            'class' => array()
        )
    );
    $siteUrl = home_url('/');
    if( has_custom_logo() ) {
        $custom_logo_id = get_theme_mod( 'custom_logo' );
        $siteLogo = '';
        $siteLogo .= '<a class="logo" href="'.esc_url( $siteUrl ).'">';
        $siteLogo .= frutin_img_tag( array(
            "class" => "img-fluid",
            "url"   => esc_url( wp_get_attachment_image_url( $custom_logo_id, 'full') )
        ) );
        $siteLogo .= '</a>';

        return $siteLogo;
    } elseif( !frutin_opt('frutin_text_title') && frutin_opt('frutin_site_logo', 'url' )  ){

        $siteLogo = '<img class="img-fluid" src="'.esc_url( frutin_opt('frutin_site_logo', 'url' ) ).'" alt="'.esc_attr__( 'logo', 'frutin' ).'" />';
        return '<a class="logo" href="'.esc_url( $siteUrl ).'">'.$siteLogo.'</a>';


    }elseif( frutin_opt('frutin_text_title') ){
        return '<h2 class="mb-0"><a class="logo" href="'.esc_url( $siteUrl ).'">'.wp_kses( frutin_opt('frutin_text_title'), $allowhtml ).'</a></h2>';
    }else{
        return '<h2 class="mb-0"><a class="logo" href="'.esc_url( $siteUrl ).'">'.esc_html( get_bloginfo('name') ).'</a></h2>';
    }
}

// custom meta id callback
function frutin_meta( $id = '' ){
    $value = get_post_meta( get_the_ID(), '_frutin_'.$id, true );
    return $value;
}


// Blog Date Permalink
function frutin_blog_date_permalink() {
    $year  = get_the_time('Y');
    $month_link = get_the_time('m');
    $day   = get_the_time('d');
    $link = get_day_link( $year, $month_link, $day);
    return $link;
}

//audio format iframe match
function frutin_iframe_match() {
    $audio_content = frutin_embedded_media( array('audio', 'iframe') );
    $iframe_match = preg_match("/\iframe\b/i",$audio_content, $match);
    return $iframe_match;
}


//Post embedded media
function frutin_embedded_media( $type = array() ){
    $content = do_shortcode( apply_filters( 'the_content', get_the_content() ) );
    $embed   = get_media_embedded_in_content( $content, $type );


    if( in_array( 'audio' , $type) ){
        if( count( $embed ) > 0 ){
            $output = str_replace( '?visual=true', '?visual=false', $embed[0] );
        }else{
           $output = '';
        }

    }else{
        if( count( $embed ) > 0 ){
            $output = $embed[0];
        }else{
           $output = '';
        }
    }
    return $output;
}


// WP post link pages
function frutin_link_pages(){
    wp_link_pages( array(
        'before'      => '<div class="page-links"><span class="page-links-title">' . esc_html__( 'Pages:', 'frutin' ) . '</span>',
        'after'       => '</div>',
        'link_before' => '<span>',
        'link_after'  => '</span>',
        'pagelink'    => '<span class="screen-reader-text">' . esc_html__( 'Page', 'frutin' ) . ' </span>%',
        'separator'   => '<span class="screen-reader-text">, </span>',
    ) );
}


// Data Background image attr
function frutin_data_bg_attr( $imgUrl = '' ){
    return 'data-bg-img="'.esc_url( $imgUrl ).'"';
}

// image alt tag
function frutin_image_alt( $url = '' ){
    if( $url != '' ){
        // attachment id by url
        $attachmentid = attachment_url_to_postid( esc_url( $url ) );
       // attachment alt tag
        $image_alt = get_post_meta( esc_html( $attachmentid ) , '_wp_attachment_image_alt', true );
        if( $image_alt ){
            return $image_alt ;
        }else{
            $filename = pathinfo( esc_url( $url ) );
            $alt = str_replace( '-', ' ', $filename['filename'] );
            return $alt;
        }
    }else{
       return;
    }
}


// Flat Content wysiwyg output with meta key and post id

function frutin_get_textareahtml_output( $content ) {
    global $wp_embed;

    $content = $wp_embed->autoembed( $content );
    $content = $wp_embed->run_shortcode( $content );
    $content = wpautop( $content );
    $content = do_shortcode( $content );

    return $content;
}

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */

function frutin_pingback_header() {
    if ( is_singular() && pings_open() ) {
        echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
    }
}
add_action( 'wp_head', 'frutin_pingback_header' );


// Excerpt More
function frutin_excerpt_more( $more ) {
    return '...';
}

add_filter( 'excerpt_more', 'frutin_excerpt_more' );


// frutin comment template callback
function frutin_comment_callback( $comment, $args, $depth ) {
        $add_below = 'comment';
    ?>
    <li <?php comment_class( array('th-comment-item') ); ?>>
        <div id="comment-<?php comment_ID() ?>" class="th-post-comment">
            <?php
                if( get_avatar( $comment, 100 )  ) :
            ?>
            <!-- Author Image -->
            <div class="comment-avater">
                <?php
                    if ( $args['avatar_size'] != 0 ) {
                        echo get_avatar( $comment, 110 );
                    }
                ?>
            </div>
            <!-- Author Image -->
            <?php endif; ?>
            <!-- Comment Content -->
            <div class="comment-content">
                <span class="commented-on"><i class="far fa-calendar"></i><?php printf( esc_html__('%1$s  %2$s', 'frutin'), get_comment_date(), get_the_time() ); ?></span>
                <h3 class="name"><?php echo esc_html( ucwords( get_comment_author() ) ); ?></h3>
                <p class="text"><?php echo get_comment_text(); ?></p>
                <div class="reply_and_edit">
                    <?php
                        $reply_text = wp_kses_post( '<i class="fas fa-reply"></i> Reply', 'frutin' );

                        $edit_reply_text = wp_kses_post( '<i class="fas fa-pencil-alt"></i> Edit', 'frutin' );

                        comment_reply_link(array_merge( $args, array( 'add_below' => $add_below, 'depth' => 3, 'max_depth' => 5, 'reply_text' => $reply_text ) ) );
                    ?>  
                </div>
                <?php if ( $comment->comment_approved == '0' ) : ?>
                <p class="comment-awaiting-moderation"><?php esc_html_e( 'Your comment is awaiting moderation.', 'frutin' ); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <!-- Comment Content -->
<?php
}

//body class
add_filter( 'body_class', 'frutin_body_class' );
function frutin_body_class( $classes ) {
    if( class_exists('ReduxFramework') ) {
        $frutin_blog_single_sidebar = frutin_opt('frutin_blog_single_sidebar');
        if( ($frutin_blog_single_sidebar != '2' && $frutin_blog_single_sidebar != '3' ) || ! is_active_sidebar('frutin-blog-sidebar') ) {
            $classes[] = 'no-sidebar';
        }
        $new_class = is_page() ? frutin_meta('custom_body_class') : null;

        if ( $new_class ) {
            $classes[] = $new_class;
        }
    } else {
        if( !is_active_sidebar('frutin-blog-sidebar') ) {
            $classes[] = 'no-sidebar';
        }
    }
    $classes[] = 'dark-theme';
    return $classes;
}

//Global Footer
function frutin_footer_global_option(){
    // Frutin Widget Enable Disable
    if( class_exists( 'ReduxFramework' ) ){
        $frutin_footer_widget_enable = frutin_opt( 'frutin_footerwidget_enable' );
        $frutin_footer_bottom_active = frutin_opt( 'frutin_disable_footer_bottom' );
    }else{
        $frutin_footer_widget_enable = '';
        $frutin_footer_bottom_active = '1';
    }
    $allowhtml = array(
        'p'         => array(
            'class'     => array()
        ),
        'i'         => array(
            'class'     => array()
        ),
        'span'      => array(
            'class'     => array(),
        ),
        'a'         => array(
            'href'      => array(),
            'title'     => array(),
            'class'     => array(),
        ),
        'br'        => array(),
        'em'        => array(),
        'strong'    => array(),
        'b'         => array(),
    );
    if( $frutin_footer_widget_enable == '1' || $frutin_footer_bottom_active == '1' ){
        $bg = frutin_opt('frutin_footer_background', 'background-image' );
        $footer_bg = $bg ? $bg : '#';
        
        echo '<!---footer-wrapper start-->';
        echo '<footer class="footer-wrapper prebuilt-foo" data-bg-src="'.esc_url(  $footer_bg ).'">';
            if( $frutin_footer_widget_enable == '1' ){
                if( ( is_active_sidebar( 'frutin-footer-1' ) || is_active_sidebar( 'frutin-footer-2' ) || is_active_sidebar( 'frutin-footer-3' ) || is_active_sidebar( 'frutin-footer-4' ) )) {
                    echo '<div class="widget-area">';
                        echo '<div class="container">';
                            echo '<div class="row justify-content-between">';
                                if( is_active_sidebar( 'frutin-footer-1' )){
                                dynamic_sidebar( 'frutin-footer-1' ); 
                                }
                                if( is_active_sidebar( 'frutin-footer-2' )){
                                dynamic_sidebar( 'frutin-footer-2' ); 
                                }
                                if( is_active_sidebar( 'frutin-footer-3' )){
                                dynamic_sidebar( 'frutin-footer-3' ); 
                                } 
                                if( is_active_sidebar( 'frutin-footer-4' )){
                                dynamic_sidebar( 'frutin-footer-4' ); 
                                }  
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                }
            }

            if( $frutin_footer_bottom_active == '1' ){
                echo '<div class="copyright-wrap">';
                    echo '<div class="container">';
                        echo '<div class="row align-items-center">';
                            echo '<div class="col-12">';
                                echo '<p class="copyright-text text-white text-center">'.wp_kses_post( frutin_opt( 'frutin_copyright_text' ) ).'</p>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            }

        echo '</footer>';
        echo '<!---footer-wrapper end-->';
    }
}

// Social link
function frutin_social_icon(){
    $frutin_social_icons = frutin_opt( 'frutin_social_icons' );
    if( ! empty( $frutin_social_icons ) && isset( $frutin_social_icons ) ){
        foreach( $frutin_social_icons as $social_icon ){
            echo '<a href="'.esc_url( $social_icon['url'] ).'"><i class="'.esc_attr( $social_icon['title'] ).'"></i></a>';
        }
    }
}


// global header
function frutin_global_header_option() {

    if( class_exists( 'ReduxFramework' ) ){ 
        echo frutin_header_cart_offcanvas();
        echo frutin_mobile_menu();
        echo frutin_search_box();

        global $woocommerce;
        if( ! empty( $woocommerce->cart->cart_contents_count ) ){
          $count = $woocommerce->cart->cart_contents_count;
        }else{
          $count = "0";
        }

        echo '<header class="th-header header-layout1 prebuilt">';
            echo frutin_header_menu_topbar();

            echo '<div class="sticky-wrapper">';
                echo '<div class="menu-area">';
                    echo '<div class="container">';
                        echo '<div class="row align-items-center justify-content-between">';
                            echo '<div class="col-auto">';
                                echo '<div class="header-logo">';
                                    echo frutin_theme_logo();
                                echo '</div>';
                            echo '</div>';
                            echo '<div class="col-auto">';
                                echo '<nav class="main-menu d-none d-lg-block">';
                                    wp_nav_menu( array(
                                        "theme_location"    => 'primary-menu',
                                        "container"         => '',
                                        "menu_class"        => ''
                                    ) ); 
                                echo '</nav>';
                                echo '<button type="button" class="th-menu-toggle d-block d-lg-none"><i class="far fa-bars"></i></button>';
                            echo '</div>';
                            echo '<div class="col-auto d-none d-xl-block">';
                                echo '<div class="header-button">';
                                    if(!empty(frutin_opt( 'frutin_header_search_switcher' )) ){
                                        echo '<button type="button" class="simple-icon searchBoxToggler"><i class="far fa-search"></i></button>';
                                    }
                                    if(!empty(frutin_opt( 'frutin_header_cart_switcher' )) ){
                                        echo '<button type="button" class="simple-icon sideMenuCart">';
                                            echo '<span class="badge">'.esc_html( $count ).'</span>';
                                            echo '<i class="fa-regular fa-cart-shopping"></i>';
                                        echo '</button>';
                                    }
                                    if(!empty(frutin_opt( 'frutin_btn_switcher' )) && !empty(frutin_opt( 'frutin_btn_text' )) ){
                                        echo '<a href="'.esc_url(frutin_opt( 'frutin_btn_url' )).'" class="th-btn th_btn style4">'.wp_kses_post(frutin_opt( 'frutin_btn_text' )).'<i class="fas fa-chevrons-right ms-2"></i></a>';
                                    }
                                echo '</div>';
                            echo '</div>';
                        echo '</div>';
                    echo '</div>';
                echo '</div>';
            echo '</div>';

        echo '</header>';
    }else{
        echo frutin_global_header();
    }
}

if( ! function_exists( 'frutin_header_menu_topbar' ) ){
    function frutin_header_menu_topbar(){
        if( class_exists( 'ReduxFramework' ) ){
            $frutin_header_topbar_switcher  = frutin_opt( 'frutin_header_topbar_switcher' );
            $frutin_show_social_switcher      = frutin_opt( 'frutin_header_social_switcher' );
        }else{
            $frutin_header_topbar_switcher  = '';
            $frutin_show_social_switcher        = '';
        }

        if( $frutin_header_topbar_switcher ){
            
            $location     = frutin_opt( 'frutin_topbar_location' );
            $header_top_slogan     = frutin_opt( 'header_top_slogan' );
            $location_icon = !empty(frutin_opt( 'frutin_topbar_location_icon' )) ? frutin_opt( 'frutin_topbar_location_icon' ): '';

            echo '<div class="header-top">';
                echo '<div class="container">';
                    echo '<div class="row justify-content-center justify-content-lg-between align-items-center">';
                        echo '<div class="col-auto d-none d-lg-block">';
                            if(!empty($header_top_slogan) ) {
                                echo '<p class="header-notice">'.wp_kses_post($header_top_slogan).'</p>';
                            }
                        echo '</div>';

                        if(!empty($frutin_show_social_switcher) ){
                        echo '<div class="col-auto">';
                            echo '<div class="header-links">';
                                echo '<ul>';
                                    echo '<li class="d-none d-sm-inline-block">'. wp_kses_post( $location_icon . $location ) .'</li>';
                                    echo '<li>';
                                        echo '<div class="social-links">';
                                            if(!empty(frutin_opt( 'frutin_header_social_text' ))){
                                                echo '<span class="social-title">'.esc_html(frutin_opt( 'frutin_header_social_text' )).'</span>';
                                            }
                                            echo frutin_social_icon();
                                        echo '</div>';
                                    echo '</li>';
                                echo '</ul>';
                            echo '</div>';
                        echo '</div>';
                        }

                    echo '</div>';
                echo '</div>';
            echo '</div>';

        }
    }
}

// frutin woocommerce breadcrumb
function frutin_woo_breadcrumb( $args ) {
    return array(
        'delimiter'   => '',
        'wrap_before' => '<ul class="breadcumb-menu">',
        'wrap_after'  => '</ul>',
        'before'      => '<li>',
        'after'       => '</li>',
        'home'        => _x( 'Home', 'breadcrumb', 'frutin' ),
    );
}

add_filter( 'woocommerce_breadcrumb_defaults', 'frutin_woo_breadcrumb' );

function frutin_custom_search_form( $class ) {
    echo '<!-- Search Form -->';

    echo '<form role="search" method="get" action="'.esc_url( home_url( '/' ) ).'" class="'.esc_attr( $class ).'">';
        echo '<label class="searchIcon">';
            echo frutin_img_tag( array(
                "url"   => esc_url( get_theme_file_uri( '/assets/img/search-2.svg' ) ),
                "class" => "svg"
            ) );
            echo '<input value="'.esc_html( get_search_query() ).'" name="s" required type="search" placeholder="'.esc_attr__('What are you looking for?', 'frutin').'">';
        echo '</label>';
    echo '</form>';
    echo '<!-- End Search Form -->';
}



//Fire the wp_body_open action.
if ( ! function_exists( 'wp_body_open' ) ) {
    function wp_body_open() {
        do_action( 'wp_body_open' );
    }
}

//Remove Tag-Clouds inline style
add_filter( 'wp_generate_tag_cloud', 'frutin_remove_tagcloud_inline_style',10,1 );
function frutin_remove_tagcloud_inline_style( $input ){
   return preg_replace('/ style=("|\')(.*?)("|\')/','',$input );
}

/* This code filters the Categories archive widget to include the post count inside the link */
add_filter( 'wp_list_categories', 'frutin_cat_count_span' );
function frutin_cat_count_span( $links ) {
    $links = str_replace('</a> (', '</a> <span class="category-number">', $links);
    $links = str_replace(')', '</span>', $links);
    return $links;
}

/* This code filters the Archive widget to include the post count inside the link */
add_filter( 'get_archives_link', 'frutin_archive_count_span' );
function frutin_archive_count_span( $links ) {
    $links = str_replace('</a>&nbsp;(', '</a> <span class="category-number">', $links);
    $links = str_replace(')', '</span>', $links);
    return $links;
}

//header search box
if(! function_exists('frutin_search_box')){
    function frutin_search_box(){
        echo '<div class="popup-search-box d-none d-lg-block">';
            echo '<button class="searchClose"><i class="fal fa-times"></i></button>';
            echo '<form role="search" method="get" action="'.esc_url( home_url( '/' ) ).'">';
                echo '<input value="'.esc_html( get_search_query() ).'" name="s" required type="search" placeholder="'.esc_attr__('What are you looking for?', 'frutin').'">';
                echo '<button type="submit"><i class="fal fa-search"></i></button>';
            echo '</form>';
        echo '</div>';
    }
}


// Frutin Default Header
if( ! function_exists( 'frutin_global_header' ) ){
    function frutin_global_header(){ ?>

        <!--Mobile menu & Search box-->
        <?php 
        echo frutin_search_box(); 
        echo frutin_mobile_menu(); 
        
        ?>

        <!--======== Header ========-->
        <header class="th-header header-layout1 unittest-header">
            <div class="sticky-wrapper">
                <div class="sticky-active">
                    <div class="menu-area">
                        <div class="container">
                            <div class="row gx-20 align-items-center justify-content-between">

                                <div class="col-auto">
                                    <div class="header-logo">
                                       <?php echo frutin_theme_logo(); ?>
                                    </div>
                                </div>

                                <div class="col-auto">
                                    <?php
                                    if( has_nav_menu( 'primary-menu' ) ) { ?>
                                        <nav class="main-menu d-none d-lg-inline-block">
                                            <?php
                                            wp_nav_menu( array(
                                                "theme_location"    => 'primary-menu',
                                                "container"         => '',
                                                "menu_class"        => ''
                                            ) ); ?>
                                        </nav>
                                    <?php } ?>                                   
                                    </nav>
                                    <button type="button" class="th-menu-toggle d-inline-block d-lg-none"><i class="far fa-bars"></i></button>
                                </div>
                                <div class="col-auto d-none d-xl-block">
                                    <div class="header-button">
                                        <button type="button" class="icon-btn searchBoxToggler"><i class="far fa-search"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="menu-bg"></div>
                </div>
            </div>
        </header>
    <?php
    }
}


//header Offcanvas
if( ! function_exists( 'frutin_header_offcanvas' ) ){
    function frutin_header_offcanvas(){
    ?>
    <div class="sidemenu-wrapper sidemenu-info d-none d-md-block">
        <div class="sidemenu-content">
            <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
            <?php 
                if(is_active_sidebar('frutin-offcanvas')){
                    dynamic_sidebar( 'frutin-offcanvas' );
                }else{
                    echo '<h4 class="widget_title">No Widget Added </h4>';
                    echo '<p class="widget_title_desc">Please add some widget in Offcanvs Sidebar</p>';
                }
            ?>
        </div>
    </div>
    
<?php
    }
}

//header Cart Offcanvas
if( ! function_exists( 'frutin_header_cart_offcanvas' ) ){
    function frutin_header_cart_offcanvas(){
        ?>
        <div class="sidemenu-wrapper sidemenu-cart d-none d-md-block">
            <div class="sidemenu-content">
                <button class="closeButton sideMenuCls"><i class="far fa-times"></i></button>
                <div class="widget woocommerce widget_shopping_cart">
                    <h3 class="widget_title"><?php echo esc_html__( 'Shopping cart', 'frutin' ); ?></h3>
                    <div class="widget_shopping_cart_content">
                        <?php if( class_exists( 'woocommerce' ) ){
                            echo woocommerce_mini_cart();
                        } ?>
                    </div> 
                </div>
            </div>
        </div>

    <?php
    }
}

// mobile logo
function frutin_mobile_logo() {
    $logo_url = frutin_opt('frutin_mobile_logo', 'url' );
    $mobile_menu = '';
    if( !empty($logo_url )){
        $mobile_menu = '<div class="mobile-logo"><a href="'.home_url('/').'"><img src="'.esc_url($logo_url).'" alt="'.esc_attr__( 'logo', 'frutin' ).'"></a></div>';
    }else{
        $mobile_menu .= '<div class="mobile-logo">';
        $mobile_menu .= frutin_theme_logo();
        $mobile_menu .= '</div>';
    }

    return $mobile_menu;
 }

//header Mobile Menu
if( ! function_exists( 'frutin_mobile_menu' ) ){
    function frutin_mobile_menu(){
    ?>
    <div class="th-menu-wrapper">
        <div class="th-menu-area text-center">
            <button class="th-menu-toggle"><i class="fal fa-times"></i></button>
            <?php  if( class_exists('ReduxFramework') ):?>
                <?php 
                    if(!empty(frutin_opt('frutin_menu_menu_show') )){
                        echo frutin_mobile_logo(); 
                    }
                ?>
            <?php else: ?>
                <div class="mobile-logo">
                    <?php echo frutin_theme_logo(); ?>
                </div>
            <?php endif; ?>
            <div class="th-mobile-menu">
                <?php 
                    if( has_nav_menu( 'primary-menu' ) ){
                        wp_nav_menu( array(
                            "theme_location"    => 'primary-menu',
                            "container"         => '',
                            "menu_class"        => ''
                        ) );
                    }
                ?>
            </div>
        </div>
    </div>

<?php
    }
}



// Blog post views function
function frutin_setPostViews( $postID ) {
    $count_key  = 'post_views_count';
    $count      = get_post_meta( $postID, $count_key, true );
    if( $count == '' ){
        $count = 0;
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
    }else{
        $count++;
        update_post_meta( $postID, $count_key, $count );
    }
}

function frutin_getPostViews( $postID ){
    $count_key  = 'post_views_count';
    $count      = get_post_meta( $postID, $count_key, true );
    if( $count == '' ){
        delete_post_meta( $postID, $count_key );
        add_post_meta( $postID, $count_key, '0' );
        return __( '0', 'frutin' );
    }
    return $count;
}


// Add Extra Class On Comment Reply Button
function frutin_custom_comment_reply_link( $content ) {
    $extra_classes = 'reply-btn';
    return preg_replace( '/comment-reply-link/', 'comment-reply-link ' . $extra_classes, $content);
}

add_filter('comment_reply_link', 'frutin_custom_comment_reply_link', 99);

// Add Extra Class On Edit Comment Link
function frutin_custom_edit_comment_link( $content ) {
    $extra_classes = 'reply-btn';
    return preg_replace( '/comment-edit-link/', 'comment-edit-link ' . $extra_classes, $content);
}

add_filter('edit_comment_link', 'frutin_custom_edit_comment_link', 99);


function frutin_post_classes( $classes, $class, $post_id ) {
    if ( get_post_type() === 'post' ) {
        $classes[] = "th-blog blog-single has-post-thumbnail";
    }elseif( get_post_type() === 'product' ){
        // Return Class
    }elseif( get_post_type() === 'page' ){
        $classes[] = "page--item";
    }
    
    return $classes;
}
add_filter( 'post_class', 'frutin_post_classes', 10, 3 );

// Contact form 7
add_filter('wpcf7_autop_or_not', '__return_false');