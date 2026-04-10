<?php
add_action('after_setup_theme', 'auregon_setup_option', 1);
function auregon_setup_option()
{
    if (!class_exists('ReduxFramework')) {
        return;
    }
    if (class_exists('ReduxFrameworkPlugin')) {
        remove_action('admin_notices', array(ReduxFrameworkPlugin::instance(), 'admin_notices'));
    }

    $opt_name = auregon()->get_option_name();
    $version = auregon()->get_version();

    $args = array(
        // TYPICAL -> Change these values as you need/desire
        'opt_name'             => $opt_name,
        // This is where your data is stored in the database and also becomes your global variable name.
        'display_name'         => '', //$theme->get('Name'),
        // Name that appears at the top of your panel
        'display_version'      => $version,
        // Version that appears at the top of your panel
        'menu_type'            => 'submenu', //class_exists('Pxltheme_Core') ? 'submenu' : '',
        //Specify if the admin menu should appear or not. Options: menu or submenu (Under appearance only)
        'allow_sub_menu'       => true,
        // Show the sections below the admin menu item or not
        'menu_title'           => esc_html__('Theme Options', 'auregon'),
        'page_title'           => esc_html__('Theme Options', 'auregon'),
        // You will need to generate a Google API key to use this feature.
        // Please visit: https://developers.google.com/fonts/docs/developer_api#Auth
        'google_api_key'       => '',
        // Set it you want google fonts to update weekly. A google_api_key value is required.
        'google_update_weekly' => false,
        // Must be defined to add google fonts to the typography module
        'async_typography'     => false,
        // Use a asynchronous font on the front end or font string
        //'disable_google_fonts_link' => true,                    // Disable this in case you want to create your own google fonts loader
        'admin_bar'            => false,
        // Show the panel pages on the admin bar
        'admin_bar_icon'       => 'dashicons-admin-generic',
        // Choose an icon for the admin bar menu
        'admin_bar_priority'   => 50,
        // Choose an priority for the admin bar menu
        'global_variable'      => '',
        // Set a different name for your global variable other than the opt_name
        'dev_mode'             => true,
        // Show the time the page took to load, etc
        'update_notice'        => true,
        // If dev_mode is enabled, will notify developer of updated versions available in the GitHub Repo
        'customizer'           => true,
        // Enable basic customizer support
        //'open_expanded'     => true,                    // Allow you to start the panel in an expanded way initially.
        //'disable_save_warn' => true,                    // Disable the save warning when a user changes a field
        'show_options_object' => false,
        // OPTIONAL -> Give you extra features
        'page_priority'        => 80,
        // Order where the menu appears in the admin area. If there is any conflict, something will not show. Warning.
        'page_parent'          => 'pxlart', //class_exists('Auregon_Admin_Page') ? 'case' : '',
        // For a full list of options, visit: //codex.wordpress.org/Function_Reference/add_submenu_page#Parameters
        'page_permissions'     => 'manage_options',
        // Permissions needed to access the options panel.
        'menu_icon'            => '',
        // Specify a custom URL to an icon
        'last_tab'             => '',
        // Force your panel to always open to a specific tab (by id)
        'page_icon'            => 'icon-themes',
        // Icon displayed in the admin panel next to your menu_title
        'page_slug'            => 'pxlart-theme-options',
        // Page slug used to denote the panel, will be based off page title then menu title then opt_name if not provided
        'save_defaults'        => true,
        // On load save the defaults to DB before user clicks save or not
        'default_show'         => false,
        // If true, shows the default value next to each field that is not the default value.
        'default_mark'         => '',
        // What to print by the field's title if the value shown is default. Suggested: *
        'show_import_export'   => true,
        // Shows the Import/Export panel when not used as a field.

        // CAREFUL -> These options are for advanced use only
        'transient_time'       => 60 * MINUTE_IN_SECONDS,
        'output'               => true,
        // Global shut-off for dynamic CSS output by the framework. Will also disable google fonts output
        'output_tag'           => true,
        // Allows dynamic CSS to be generated for customizer and google fonts, but stops the dynamic CSS from going to the head
        // 'footer_credit'     => '',                   // Disable the footer credit of Redux. Please leave if you can help it.

        // FUTURE -> Not in use yet, but reserved or partially implemented. Use at your own risk.
        'database'             => '',
        // possible: options, theme_mods, theme_mods_expanded, transient. Not fully functional, warning!
        'use_cdn'              => true,
        // If you prefer not to use the CDN for Select2, Ace Editor, and others, you may download the Redux Vendor Support plugin yourself and run locally or embed it in your code.

        // HINTS
        'hints'                => array(
            'icon'          => 'el el-question-sign',
            'icon_position' => 'right',
            'icon_color'    => 'lightgray',
            'icon_size'     => 'normal',
            'tip_style'     => array(
                'color'   => 'red',
                'shadow'  => true,
                'rounded' => false,
                'style'   => '',
            ),
            'tip_position'  => array(
                'my' => 'top left',
                'at' => 'bottom right',
            ),
            'tip_effect'    => array(
                'show' => array(
                    'effect'   => 'slide',
                    'duration' => '500',
                    'event'    => 'mouseover',
                ),
                'hide' => array(
                    'effect'   => 'slide',
                    'duration' => '500',
                    'event'    => 'click mouseleave',
                ),
            ),
        ),
    );

    Redux::SetArgs($opt_name, $args);

    /*--------------------------------------------------------------
# General
--------------------------------------------------------------*/

    Redux::setSection($opt_name, array(
        'title'  => esc_html__('General', 'auregon'),
        'icon'   => 'el-icon-home',
        'fields' => array()
    ));

    Redux::setSection($opt_name, array(
        'title'  => esc_html__('Colors', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields' => array(
            array(
                'id'          => 'primary_color',
                'type'        => 'color',
                'title'       => esc_html__('Primary Color', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
            array(
                'id'          => 'secondary_color',
                'type'        => 'color',
                'title'       => esc_html__('Secondary Color', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
            array(
                'id'          => 'third_color',
                'type'        => 'color',
                'title'       => esc_html__('Third Color', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
            array(
                'id'          => 'four_color',
                'type'        => 'color',
                'title'       => esc_html__('Four Color', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
            array(
                'id'       => 'body_bg_color',
                'type'     => 'color',
                'title'    => esc_html__('Body Background Color', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
            array(
                'id'          => 'gradient_color',
                'type'        => 'color_gradient',
                'title'       => esc_html__('Gradient Color One', 'auregon'),
                'transparent' => false,
                'default'  => array(
                    'from' => '',
                    'to'   => '',
                ),
            ),
            array(
                'id'          => 'gradient_color_center',
                'type'        => 'color',
                'title'       => esc_html__('Gradient Color Center', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
            array(
                'id'          => 'gradient_color_two',
                'type'        => 'color_gradient',
                'title'       => esc_html__('Gradient Color Two', 'auregon'),
                'transparent' => false,
                'default'  => array(
                    'from' => '',
                    'to'   => '',
                ),
            ),
            array(
                'id'          => 'gradient_color_two_center',
                'type'        => 'color',
                'title'       => esc_html__('Gradient Color Two Center', 'auregon'),
                'transparent' => false,
                'default'     => ''
            ),
        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Favicon', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'favicon',
                'type'     => 'media',
                'title'    => esc_html__('Favicon', 'auregon'),
                'default'  => '',
                'url'      => false
            ),
        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Mouse', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'mouse_move_animation',
                'type'     => 'switch',
                'title'    => esc_html__('Mouse Move Animation', 'auregon'),
                'default'  => false
            ),
        )
    ));
    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Search Popup', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'logo_s_p',
                'type'     => 'media',
                'title'    => esc_html__('Logo Search Popup', 'auregon'),
                'default' => array(
                    'url' => get_template_directory_uri() . '/assets/img/logo.png'
                ),
            ),
            array(
                'id'      => 'placeholder_search_pu',
                'type'    => 'text',
                'title'   => esc_html__('Placeholder', 'auregon'),
                'default' => 'Type Your Search Words...',
            )
        )
    ));
    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Loader', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'site_loader',
                'type'     => 'switch',
                'title'    => esc_html__('Loader', 'auregon'),
                'default'  => false
            ),
            array(
                'id'    => 'loader_style',
                'type'  => 'select',
                'title' => esc_html__('Loader Style', 'auregon'),
                'options' => [
                    'style-text'           => esc_html__('Text', 'auregon'),
                    'style-logo'     => esc_html__('Logo', 'auregon'),
                ],
                'default' => 'style-text',
                'required' => array(0 => 'site_loader', 1 => 'equals', 2 => true),
            ),
            array(
                'id'             => 'loading_text',
                'type'           => 'text',
                'title'          => esc_html__('Loading Text', 'auregon'),
                'default'        => '',
                'desc'           => esc_html__('Enter the text displayed on load.', 'auregon'),
                'force_output'   => true,
                'required'       => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-text')),
            ),
            array(
                'id'       => 'percentage_intro',
                'type'     => 'text',
                'title'    => esc_html__('Percentage Intro', 'auregon'),
                'default'  => esc_html__('Please wait, content is loading...', 'auregon'),
                'desc'     => esc_html__('Enter the text displayed on load.', 'auregon'),
                'force_output' => true,
                'required' => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-text')),
            ),
            array(
                'id'       => 'loader_logo',
                'type'     => 'media',
                'title'    => esc_html__('Logo', 'auregon'),
                'url'      => false,
                'required' => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-logo')),
            ),
            array(
                'id'       => 'loader_logo_height',
                'type'     => 'dimensions',
                'title'    => esc_html__('Logo Height', 'auregon'),
                'width'    => false,
                'unit'     => 'px',
                'output'    => array('.pxl-loader .loader-logo img'),
                'required' => array(0 => 'loader_style', 1 => 'equals', 2 => array('style-logo')),
            ),
        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Cookie Policy', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'cookie_policy',
                'type'     => 'button_set',
                'title'    => esc_html__('Cookie Policy', 'auregon'),
                'options'  => array(
                    'show' => esc_html__('Show', 'auregon'),
                    'hide' => esc_html__('Hide', 'auregon'),
                ),
                'default'  => 'hide',
            ),
            array(
                'id'      => 'cookie_policy_description',
                'type'    => 'text',
                'title'   => esc_html__('Description', 'auregon'),
                'default' => '',
                'required' => array(0 => 'cookie_policy', 1 => 'equals', 2 => 'show'),
            ),
            array(
                'id'          => 'cookie_policy_description_typo',
                'type'        => 'typography',
                'title'       => esc_html__('Description Font', 'auregon'),
                'google'      => true,
                'font-backup' => false,
                'all_styles'  => true,
                'line-height'  => true,
                'font-size'  => true,
                'text-align'  => false,
                'color'  => false,
                'output'      => array('.pxl-cookie-policy .pxl-item--description'),
                'units'       => 'px',
                'required' => array(0 => 'cookie_policy', 1 => 'equals', 2 => 'show'),
            ),
            array(
                'id'      => 'cookie_policy_btntext',
                'type'    => 'text',
                'title'   => esc_html__('Button Text', 'auregon'),
                'default' => '',
                'required' => array(0 => 'cookie_policy', 1 => 'equals', 2 => 'show'),
            ),
            array(
                'id'    => 'cookie_policy_link',
                'type'  => 'select',
                'title' => esc_html__('Button Link', 'auregon'),
                'data'  => 'page',
                'args'  => array(
                    'post_type'      => 'page',
                    'posts_per_page' => -1,
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                ),
                'required' => array(0 => 'cookie_policy', 1 => 'equals', 2 => 'show'),
            ),
        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Smooth Scroll', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array(
            array(
                'id'       => 'smooth_scroll',
                'type'     => 'button_set',
                'title'    => esc_html__('Smooth Scroll', 'auregon'),
                'options'  => array(
                    'on' => esc_html__('On', 'auregon'),
                    'off' => esc_html__('Off', 'auregon'),
                ),
                'default'  => 'off',
            ),
        )
    ));

    /*--------------------------------------------------------------
# Header
--------------------------------------------------------------*/

    Redux::setSection($opt_name, array(
        'title'  => esc_html__('Header', 'auregon'),
        'icon'   => 'el el-indent-left',
        'fields' => array_merge(
            auregon_header_opts(),
            array(
                array(
                    'id'       => 'sticky_scroll',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Sticky Scroll', 'auregon'),
                    'options'  => array(
                        'pxl-sticky-stt' => esc_html__('Scroll To Top', 'auregon'),
                        'pxl-sticky-stb'  => esc_html__('Scroll To Bottom', 'auregon'),
                    ),
                    'default'  => 'pxl-sticky-stb',
                ),
                array(
                    'id'       => 'logo_s',
                    'type'     => 'media',
                    'title'    => esc_html__('Logo Search Popup', 'auregon'),
                    'default' => array(
                        'url' => get_template_directory_uri() . '/assets/img/logo.png'
                    ),
                    'url'      => false,
                    'required' => array(0 => 'mobile_display', 1 => 'equals', 2 => 'show'),
                ),
            )
        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Mobile', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array_merge(
            auregon_header_mobile_opts(),
            array(
                array(
                    'id'       => 'mobile_display',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Display', 'auregon'),
                    'options'  => array(
                        'show'  => esc_html__('Show', 'auregon'),
                        'hide'  => esc_html__('Hide', 'auregon'),
                    ),
                    'default'  => 'show'
                ),
                array(
                    'id'       => 'pm_menu',
                    'type'     => 'select',
                    'title'    => esc_html__('Select Menu Mobile', 'auregon'),
                    'options'  => auregon_get_nav_menu_slug(),
                    'default' => '-1',
                ),
                array(
                    'id'       => 'opt_mobile_style',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Style', 'auregon'),
                    'options'  => array(
                        'light'  => esc_html__('Light', 'auregon'),
                        'dark'  => esc_html__('Dark', 'auregon'),
                    ),
                    'default'  => 'light',
                    'required' => array(0 => 'mobile_display', 1 => 'equals', 2 => 'show'),
                ),
                array(
                    'id'       => 'logo_m',
                    'type'     => 'media',
                    'title'    => esc_html__('Logo', 'auregon'),
                    'default' => array(
                        'url' => get_template_directory_uri() . '/assets/img/logo.png'
                    ),
                    'url'      => false,
                    'required' => array(0 => 'mobile_display', 1 => 'equals', 2 => 'show'),
                ),
                array(
                    'id'       => 'logo_height',
                    'type'     => 'dimensions',
                    'title'    => esc_html__('Logo Height', 'auregon'),
                    'width'    => false,
                    'unit'     => 'px',
                    'output'    => array('#pxl-header-default .pxl-header-branding img, #pxl-header-default #pxl-header-mobile .pxl-header-branding img, #pxl-header-elementor #pxl-header-mobile .pxl-header-branding img, .pxl-logo-mobile img'),
                    'required' => array(0 => 'mobile_display', 1 => 'equals', 2 => 'show'),
                ),
                array(
                    'id'       => 'search_mobile',
                    'type'     => 'switch',
                    'title'    => esc_html__('Search Form', 'auregon'),
                    'default'  => true,
                    'required' => array(0 => 'mobile_display', 1 => 'equals', 2 => 'show'),
                ),
                array(
                    'id'      => 'search_placeholder_mobile',
                    'type'    => 'text',
                    'title'   => esc_html__('Search Text Placeholder', 'auregon'),
                    'default' => '',
                    'subtitle' => esc_html__('Default: Search...', 'auregon'),
                    'required' => array(0 => 'search_mobile', 1 => 'equals', 2 => true),
                )
            )
        )
    ));

    /*--------------------------------------------------------------
# Page Title area
--------------------------------------------------------------*/

    Redux::setSection($opt_name, array(
        'title'  => esc_html__('Page Title', 'auregon'),
        'icon'   => 'el-icon-map-marker',
        'fields' => array_merge(
            auregon_page_title_opts(),
            array(
                array(
                    'id'       => 'ptitle_scroll_opacity',
                    'title'    => esc_html__('Scroll Opacity', 'auregon'),
                    'type'     => 'switch',
                    'default'  => false,
                ),
                array(
                    'id'       => 'ptitle_breadcrumb_on',
                    'title'    => esc_html__('Show Breadcrumb', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
            )
        )
    ));


    /*--------------------------------------------------------------
# Footer
--------------------------------------------------------------*/

    Redux::setSection($opt_name, array(
        'title'  => esc_html__('Footer', 'auregon'),
        'icon'   => 'el el-website',
        'fields' => array_merge(
            auregon_footer_opts(),
            array(
                array(
                    'id'       => 'back_totop_on',
                    'type'     => 'switch',
                    'title'    => esc_html__('Button Back to Top', 'auregon'),
                    'default'  => false,
                ),
                array(
                    'id'       => 'footer_fixed',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Footer Fixed', 'auregon'),
                    'options'  => array(
                        'on' => esc_html__('On', 'auregon'),
                        'off' => esc_html__('Off', 'auregon'),
                    ),
                    'default'  => 'off',
                ),
            )
        )

    ));

    /*--------------------------------------------------------------
# WordPress default content
--------------------------------------------------------------*/

    Redux::setSection($opt_name, array(
        'title' => esc_html__('Blog', 'auregon'),
        'icon'  => 'el-icon-pencil',
        'fields'     => array()
    ));

    Redux::setSection($opt_name, array(
        'title' => esc_html__('Blog Archive', 'auregon'),
        'icon'  => 'el-icon-pencil',
        'subsection' => true,
        'fields'     => array_merge(
            auregon_sidebar_pos_opts(['prefix' => 'blog_']),
            array(
                array(
                    'id'       => 'archive_date',
                    'title'    => esc_html__('Date', 'auregon'),
                    'subtitle' => esc_html__('Display the Date for each blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
                array(
                    'id'       => 'archive_social',
                    'title'    => esc_html__('Social', 'auregon'),
                    'subtitle' => esc_html__('Display the Social for each blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
                array(
                    'id'       => 'archive_author',
                    'title'    => esc_html__('Author', 'auregon'),
                    'subtitle' => esc_html__('Display the Author for each blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
                array(
                    'id'       => 'archive_category',
                    'title'    => esc_html__('Categorie', 'auregon'),
                    'subtitle' => esc_html__('Display the Categorie for each blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
                array(
                    'id'       => 'archive_comment',
                    'title'    => esc_html__('Comment', 'auregon'),
                    'subtitle' => esc_html__('Display the Comment for each blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
                array(
                    'id'      => 'featured_img_size',
                    'type'    => 'text',
                    'title'   => esc_html__('Featured Image Size', 'auregon'),
                    'default' => '',
                    'subtitle' => 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Default: 370x300 (Width x Height)).',
                ),
                array(
                    'id'      => 'archive_excerpt_length',
                    'type'    => 'text',
                    'title'   => esc_html__('Excerpt Length', 'auregon'),
                    'default' => '',
                    'subtitle' => esc_html__('Default: 50', 'auregon'),
                ),
                array(
                    'id'      => 'archive_readmore_text',
                    'type'    => 'text',
                    'title'   => esc_html__('Read More Text', 'auregon'),
                    'default' => '',
                    'subtitle' => esc_html__('Default: Read more', 'auregon'),
                ),
            )
        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Single Post', 'auregon'),
        'icon'       => 'el el-circle-arrow-right',
        'subsection' => true,
        'fields'     => array_merge(
            auregon_sidebar_pos_opts(['prefix' => 'post_']),
            array(
                array(
                    'id'       => 'feature_image_display',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Feature Image', 'auregon'),
                    'subtitle' => esc_html__('Display Feature Image', 'auregon'),
                    'options'  => array(
                        'hide' => esc_html__('Hide', 'auregon'),
                        'show' => esc_html__('Show', 'auregon'),
                    ),
                    'default'  => 'hide',
                ),
                array(
                    'id'       => 'sg_post_title',
                    'type'     => 'button_set',
                    'title'    => esc_html__('Page Title Type', 'auregon'),
                    'options'  => array(
                        'default' => esc_html__('Default', 'auregon'),
                        'custom_text' => esc_html__('Custom Text', 'auregon'),
                    ),
                    'default'  => 'default',
                ),
                array(
                    'id'      => 'sg_post_title_text',
                    'type'    => 'text',
                    'title'   => esc_html__('Page Title Text', 'auregon'),
                    'default' => 'Blog Details',
                    'required' => array(0 => 'sg_post_title', 1 => 'equals', 2 => 'custom_text'),
                ),
                array(
                    'id'      => 'custom_ptitle_desc',
                    'type'    => 'textarea',
                    'title'   => esc_html__('Page Title Description', 'auregon'),
                    'default' => 'Description Details',
                    'required' => array(0 => 'sg_post_title', 1 => 'equals', 2 => 'custom_text'),
                ),
                array(
                    'id'      => 'sg_featured_img_size',
                    'type'    => 'text',
                    'title'   => esc_html__('Featured Image Size', 'auregon'),
                    'default' => '',
                    'subtitle' => 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Default: 370x300 (Width x Height)).',
                ),
                array(
                    'id'       => 'post_title_on',
                    'title'    => esc_html__('Title', 'auregon'),
                    'subtitle' => esc_html__('Display the Title for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true
                ),
                array(
                    'id'       => 'post_date',
                    'title'    => esc_html__('Date', 'auregon'),
                    'subtitle' => esc_html__('Display the Date for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true
                ),
                array(
                    'id'       => 'post_author',
                    'title'    => esc_html__('Author', 'auregon'),
                    'subtitle' => esc_html__('Display the Author for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true
                ),
                array(
                    'id'       => 'post_navigation',
                    'title'    => esc_html__('Navigation', 'auregon'),
                    'subtitle' => esc_html__('Display Navigation for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true
                ),
                array(
                    'id'       => 'post_tag_on',
                    'title'    => esc_html__('Tags', 'auregon'),
                    'subtitle' => esc_html__('Display the Tags for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true
                ),
                array(
                    'id'       => 'post_related_on',
                    'title'    => esc_html__('Related Post', 'auregon'),
                    'subtitle' => esc_html__('Display the related post for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true
                ),
                array(
                    'id'       => 'post_breadcrumb_on',
                    'title'    => esc_html__('Show Breadcrumb', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                ),
                array(
                    'title' => esc_html__('Social', 'auregon'),
                    'type'  => 'section',
                    'id' => 'social_section',
                    'indent' => true,
                ),
                array(
                    'id'       => 'post_social_share',
                    'title'    => esc_html__('Social', 'auregon'),
                    'subtitle' => esc_html__('Display the Social Share for blog post.', 'auregon'),
                    'type'     => 'switch',
                    'default'  => false,
                ),
                array(
                    'id'       => 'social_facebook',
                    'title'    => esc_html__('Facebook', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                    'indent' => true,
                    'required' => array(0 => 'post_social_share', 1 => 'equals', 2 => '1'),
                ),
                array(
                    'id'       => 'social_twitter',
                    'title'    => esc_html__('Twitter', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                    'indent' => true,
                    'required' => array(0 => 'post_social_share', 1 => 'equals', 2 => '1'),
                ),
                array(
                    'id'       => 'social_pinterest',
                    'title'    => esc_html__('Pinterest', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                    'indent' => true,
                    'required' => array(0 => 'post_social_share', 1 => 'equals', 2 => '1'),
                ),
                array(
                    'id'       => 'social_linkedin',
                    'title'    => esc_html__('LinkedIn', 'auregon'),
                    'type'     => 'switch',
                    'default'  => true,
                    'indent' => true,
                    'required' => array(0 => 'post_social_share', 1 => 'equals', 2 => '1'),
                ),
            )
        )
    ));

    /*--------------------------------------------------------------
# Shop
--------------------------------------------------------------*/
    if (class_exists('Woocommerce')) {
        Redux::setSection($opt_name, array(
            'title'  => esc_html__('Shop', 'auregon'),
            'icon'   => 'el el-shopping-cart',
            'fields'     => array_merge(
                array()
            )
        ));

        Redux::setSection($opt_name, array(
            'title' => esc_html__('Product Archive', 'auregon'),
            'icon'  => 'el-icon-pencil',
            'subsection' => true,
            'fields'     => array_merge(
                auregon_sidebar_pos_opts(['prefix' => 'shop_']),
                array(
                    array(
                        'id'      => 'shop_featured_img_size',
                        'type'    => 'text',
                        'title'   => esc_html__('Featured Image Size', 'auregon'),
                        'default' => '',
                        'subtitle' => 'Enter image size (Example: "thumbnail", "medium", "large", "full" or other sizes defined by theme). Alternatively enter size in pixels (Default: 370x300 (Width x Height)).',
                    ),
                    array(
                        'title'         => esc_html__('Products displayed per row', 'auregon'),
                        'id'            => 'products_columns',
                        'type'          => 'slider',
                        'subtitle'      => esc_html__('Number product to show per row', 'auregon'),
                        'default'       => 4,
                        'min'           => 2,
                        'step'          => 1,
                        'max'           => 5,
                        'display_value' => 'text',
                    ),
                    array(
                        'title'         => esc_html__('Products displayed per page', 'auregon'),
                        'id'            => 'product_per_page',
                        'type'          => 'slider',
                        'subtitle'      => esc_html__('Number product to show', 'auregon'),
                        'default'       => 12,
                        'min'           => 3,
                        'step'          => 1,
                        'max'           => 50,
                        'display_value' => 'text'
                    ),
                    array(
                        'id'       => 'cart_payment_methods_text',
                        'type'     => 'text',
                        'title'    => esc_html__('Payment Methods Text', 'auregon'),
                        'default' => 'Accept Payment Methods',
                    ),
                    array(
                        'id'       => 'cart_payment_methods_logo',
                        'type'     => 'media',
                        'title'    => esc_html__('Payment Methods Logo', 'auregon'),
                        'default' => array(
                            'url' => ''
                        ),
                    ),
                )
            )
        ));

        Redux::setSection($opt_name, array(
            'title' => esc_html__('Single Product', 'auregon'),
            'icon'  => 'el-icon-pencil',
            'subsection' => true,
            'fields'     => array_merge(
                array(
                    array(
                        'id'       => 'single_img_size',
                        'type'     => 'dimensions',
                        'title'    => esc_html__('Image Size', 'auregon'),
                        'unit'     => 'px',
                    ),
                    array(
                        'id'       => 'sg_product_ptitle',
                        'type'     => 'button_set',
                        'title'    => esc_html__('Page Title Type', 'auregon'),
                        'options'  => array(
                            'default' => esc_html__('Default', 'auregon'),
                            'custom_text' => esc_html__('Custom Text', 'auregon'),
                        ),
                        'default'  => 'default',
                    ),
                    array(
                        'id'      => 'sg_product_ptitle_text',
                        'type'    => 'text',
                        'title'   => esc_html__('Page Title Text', 'auregon'),
                        'default' => 'Shop Details',
                        'required' => array(0 => 'sg_product_ptitle', 1 => 'equals', 2 => 'custom_text'),
                    ),
                    array(
                        'id'       => 'product_title',
                        'type'     => 'switch',
                        'title'    => esc_html__('Product Title', 'auregon'),
                        'default'  => false
                    ),
                    array(
                        'id'       => 'product_social_share',
                        'type'     => 'switch',
                        'title'    => esc_html__('Social Share', 'auregon'),
                        'default'  => false
                    ),
                )
            )
        ));
    }


    /*--------------------------------------------------------------
# Typography
--------------------------------------------------------------*/
    Redux::setSection($opt_name, array(
        'title'  => esc_html__('Typography', 'auregon'),
        'icon'   => 'el-icon-text-width',
        'fields' => array(
            array(
                'id'       => 'pxl_body_typography',
                'type'     => 'select',
                'title'    => esc_html__('Body Font Type', 'auregon'),
                'options'  => array(
                    'default-font'  => esc_html__('Default Font', 'auregon'),
                    'google-font'  => esc_html__('Google Font', 'auregon'),
                ),
                'default'  => 'default-font',
            ),

            array(
                'id'          => 'font_body',
                'type'        => 'typography',
                'title'       => esc_html__('Body Google Font', 'auregon'),
                'google'      => true,
                'font-backup' => false,
                'all_styles'  => true,
                'line-height'  => true,
                'font-size'  => true,
                'text-align'  => false,
                'output'      => array('body'),
                'units'       => 'px',
                'required' => array(0 => 'pxl_body_typography', 1 => 'equals', 2 => 'google-font'),
                'force_output' => true
            ),

            array(
                'id'       => 'pxl_heading_typography',
                'type'     => 'select',
                'title'    => esc_html__('Heading Font Type', 'auregon'),
                'options'  => array(
                    'default-font'  => esc_html__('Default Font', 'auregon'),
                    'google-font'  => esc_html__('Google Font', 'auregon'),
                ),
                'default'  => 'default-font',
            ),

            array(
                'id'          => 'font_heading',
                'type'        => 'typography',
                'title'       => esc_html__('Heading Google Font', 'auregon'),
                'google'      => true,
                'font-backup' => true,
                'all_styles'  => true,
                'text-align'  => false,
                'line-height'  => false,
                'font-size'  => false,
                'font-backup'  => false,
                'font-style'  => false,
                'output'      => array('h1,h2,h3,h4,h5,h6,.ft-theme-default-default'),
                'units'       => 'px',
                'required' => array(0 => 'pxl_heading_typography', 1 => 'equals', 2 => 'google-font'),
                'force_output' => true
            ),

            array(
                'id'          => 'theme_default',
                'type'        => 'typography',
                'title'       => esc_html__('Theme Default', 'auregon'),
                'google'      => true,
                'font-backup' => false,
                'all_styles'  => false,
                'line-height'  => false,
                'font-size'  => false,
                'color'  => false,
                'font-style'  => false,
                'font-weight'  => false,
                'text-align'  => false,
                'units'       => 'px',
                'required' => array(0 => 'pxl_heading_typography', 1 => 'equals', 2 => 'google-font'),
                'force_output' => true
            ),

        )
    ));

    Redux::setSection($opt_name, array(
        'title'      => esc_html__('Extra Post Type', 'auregon'),
        'icon'       => 'el el-briefcase',
        'fields'     => array(

            array(
                'title' => esc_html__('Portfolio', 'auregon'),
                'type'  => 'section',
                'id' => 'post_portfolio',
                'indent' => true,
            ),
            array(
                'id'      => 'link_grid',
                'type'    => 'text',
                'title'   => esc_html__('Grid Page Link At A Project Page', 'auregon'),
            ),
            array(
                'id'       => 'portfolio_display',
                'type'     => 'switch',
                'title'    => esc_html__('Portfolio', 'auregon'),
                'default'  => true
            ),
            array(
                'id'       => 'sg_portfolio_title',
                'type'     => 'button_set',
                'title'    => esc_html__('Page Title Type', 'auregon'),
                'options'  => array(
                    'default' => esc_html__('Default', 'auregon'),
                    'custom_text' => esc_html__('Custom Text', 'auregon'),
                ),
                'default'  => 'default',
                'required' => array(0 => 'portfolio_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
            array(
                'id'      => 'sg_portfolio_title_text',
                'type'    => 'text',
                'title'   => esc_html__('Page Title Text', 'auregon'),
                'default' => 'Single Portfolio',
                'required' => array(0 => 'sg_portfolio_title', 1 => 'equals', 2 => 'custom_text'),
            ),
            array(
                'id'      => 'portfolio_slug',
                'type'    => 'text',
                'title'   => esc_html__('Portfolio Slug', 'auregon'),
                'default' => '',
                'desc'     => 'Default: portfolio',
                'required' => array(0 => 'portfolio_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
            array(
                'id'      => 'portfolio_name',
                'type'    => 'text',
                'title'   => esc_html__('Portfolio Name', 'auregon'),
                'default' => '',
                'desc'     => 'Default: Portfolio',
                'required' => array(0 => 'portfolio_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),

            array(
                'id'    => 'archive_portfolio_link',
                'type'  => 'select',
                'title' => esc_html__('Custom Archive Page Link', 'auregon'),
                'data'  => 'page',
                'args'  => array(
                    'post_type'      => 'page',
                    'posts_per_page' => -1,
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                ),
                'required' => array(0 => 'portfolio_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
            array(
                'title' => esc_html__('Service', 'auregon'),
                'type'  => 'section',
                'id' => 'post_service',
                'indent' => true,
            ),
            array(
                'id'       => 'service_display',
                'type'     => 'switch',
                'title'    => esc_html__('Service', 'auregon'),
                'default'  => true
            ),
            array(
                'id'       => 'sg_service_title',
                'type'     => 'button_set',
                'title'    => esc_html__('Page Title Type', 'auregon'),
                'options'  => array(
                    'default' => esc_html__('Default', 'auregon'),
                    'custom_text' => esc_html__('Custom Text', 'auregon'),
                ),
                'default'  => 'default',
                'required' => array(0 => 'service_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
            array(
                'id'      => 'sg_service_title_text',
                'type'    => 'text',
                'title'   => esc_html__('Page Title Text', 'auregon'),
                'default' => 'Single Service',
                'required' => array(0 => 'sg_service_title', 1 => 'equals', 2 => 'custom_text'),
            ),
            array(
                'id'      => 'service_slug',
                'type'    => 'text',
                'title'   => esc_html__('Service Slug', 'auregon'),
                'default' => '',
                'desc'     => 'Default: service',
                'required' => array(0 => 'service_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
            array(
                'id'      => 'service_name',
                'type'    => 'text',
                'title'   => esc_html__('Service Name', 'auregon'),
                'default' => '',
                'desc'     => 'Default: Services',
                'required' => array(0 => 'service_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
            array(
                'id'    => 'archive_service_link',
                'type'  => 'select',
                'title' => esc_html__('Custom Archive Page Link', 'auregon'),
                'data'  => 'page',
                'args'  => array(
                    'post_type'      => 'page',
                    'posts_per_page' => -1,
                    'orderby'        => 'title',
                    'order'          => 'ASC',
                ),
                'required' => array(0 => 'service_display', 1 => 'equals', 2 => 'true'),
                'force_output' => true
            ),
        )
    ));
    Redux::setSection($opt_name, array(
        'title'      => esc_html__('404 Page', 'auregon'),
        'icon'       => 'el el-error',
        'fields'     => array(
            array(
                'id'       => 'img_404',
                'type'     => 'media',
                'title'    => esc_html__('Image 404', 'auregon'),
                'default' => array(
                    'url' => get_template_directory_uri() . '/assets/img/404-image.webp'
                ),
            ),
            array(
                'id'      => 'title_404',
                'type'    => 'text',
                'title'   => esc_html__('Title', 'auregon'),
            ),
            array(
                'id'      => 'des_404',
                'type'    => 'text',
                'title'   => esc_html__('Description', 'auregon'),
            ),
            array(
                'id'      => 'button_404',
                'type'    => 'text',
                'title'   => esc_html__('Button Text', 'auregon'),
            ),
        )
    ));
}
