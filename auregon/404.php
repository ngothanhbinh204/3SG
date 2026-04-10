<?php
/**
 * @package Bravis-Themes
 */
$subtitle_404 = auregon()->get_theme_opt('subtitle_404');
$title_404 = auregon()->get_theme_opt('title_404');
$des_404 = auregon()->get_theme_opt('des_404');
$button_404 = auregon()->get_theme_opt('button_404');
$img_404 = auregon()->get_opt( 'img_404', ['url' => get_template_directory_uri().'/assets/img/404-image.webp', 'id' => '' ] );
$img_404_bg = auregon()->get_opt( 'img_404_bg', ['url' => get_template_directory_uri().'/assets/img/404-bg.webp', 'id' => '' ] );
get_header(); ?>
<div class="wrap-content-404 container" >
    <img class="pxl-error-bg-404" src="<?php echo esc_url($img_404_bg['url']); ?>" alt="404">
    <div class="content row">
        <div class="pxl-error-image col-12 col-lg-6">
            <img src="<?php echo esc_url($img_404['url']); ?>" alt="404">
        </div>
        <div class="col-12 col-lg-6">
            <div class="pxl-error-404 wow fadeInUp" data-text="404">
               404
            </div>
            <h3 class="pxl-error-title wow fadeInUp">
                <?php if (!empty($title_404)) {
                    echo pxl_print_html($title_404);
                } else{
                    echo esc_html__('Oops! Page not found!', 'auregon'); 
                } ?>

            </h3>
            <p class="pxl-error-description wow fadeInUp">
                <?php if (!empty($des_404)) {
                    echo pxl_print_html($des_404);
                } else{
                    echo esc_html__('You are here because you entered the address of a page that no longer exists or has been moved to a different address', 'auregon');
                } ?>
            </p>
            <a class="btn-sm" href="<?php echo esc_url(home_url('/')); ?>" >
                <span>
                    <?php if (!empty($button_404)) {
                        echo pxl_print_html($button_404);
                    } else{
                       echo esc_html__('Home page', 'auregon'); 
                   } ?>
               </span>
               <span class="btn--icon">
                   <svg xmlns="http://www.w3.org/2000/svg" width="7" height="12" viewBox="0 0 7 12" fill="none">
                    <path d="M4.29788 5.6061L-0.000131277 1.30809L1.30796 -2.45051e-07L6.91406 5.6061L1.30796 11.2122L-0.000131652 9.90412L4.29788 5.6061Z" fill="white"/>
                    </svg>
               </span>
           </a>
       </div>
</div>
</div>
<?php get_footer();
