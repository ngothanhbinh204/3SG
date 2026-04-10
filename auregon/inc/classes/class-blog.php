<?php
if (!class_exists('Auregon_Blog')) {
    class Auregon_Blog
    {

        public function get_archive_meta($post_id = 0) {
            $post_author_on = auregon()->get_theme_opt('post_author_on', true);
            $post_date_on = auregon()->get_theme_opt('post_date_on', true);
            $post_comments_on = auregon()->get_theme_opt('post_comments_on', true);
            $postID = get_the_ID();
            $post = get_post($postID);
            $author_id = $post->post_author;
            $author = get_user_by('ID', get_post_field('post_author', $postID));
            if ($post_author_on || $post_date_on || $post_comments_on) : ?>
                <div class="post-metas">
                    <div class="meta-inner align-items-center">
                        <?php if($post_author_on) : ?>
                            <div class="pxl-item--author">
                                <?php echo get_avatar($author_id, 'thumbnail'); ?>
                                <?php echo esc_html__('Post by', 'auregon') . ' <span>' . esc_html(get_the_author_meta('display_name', $author_id)) . '</span>';?>
                            </div>
                        <?php endif; ?>

                        <?php if($post_date_on) : ?>
                            <span class="pxl-item--date">
                                <?php echo get_the_date('M d Y'); ?>
                            </span>
                        <?php endif; ?>

                        <?php if($post_comments_on) : ?>
                            <span class="post-comments  align-items-center">
                                <a href="<?php comments_link(); ?>">
                                    <span><?php comments_number(esc_html__('No Comments', 'auregon'), esc_html__(' 1 Comment', 'auregon'), esc_html__('%  Comments', 'auregon')); ?></span>
                                </a>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif;
        }

        public function get_all_categories_list() {
            $categories = get_categories();
            if (!empty($categories)) {
                echo '<div class="category-carousel">';
                foreach ($categories as $category) {
                    $bg_category = get_term_meta($category->term_id, 'bg_category', true);
                    $bg_url = !empty($bg_category['url']) ? esc_url($bg_category['url']) : '';
                    $category_link = get_category_link($category->term_id);

                    echo '<div class="category-item">';
                    if ($bg_url) {
                        echo '<div class="category-banner">
                        <a href="' . esc_url($category_link) . '">
                        <img src="' . $bg_url . '" alt="' . esc_attr($category->name) . '">
                        </a>
                        </div>';
                    }
                    echo '<a href="' . esc_url($category_link) . '" class="category-title">' . esc_html($category->name) . '</a> 
                    <span class="post-count">' . sprintf(__('%d posts', 'auregon'), $category->count) . '</span>';
                    echo '</div>';
                }
                echo '</div>';
            }
        }

        public function get_archive_meta_2($post_id = 0) { ?>
            <div class="post-metas-2">
                <div class="meta-inner ">
                    <span class="post-date-category">
                        <span class="post-date-post"><?php echo get_the_date('d M'); ?> </span>
                        <span><?php the_terms( $post_id, 'category', '', ', ', '' ); ?></span>
                    </span>
                </div>
            </div>
        <?php }

        public function get_post_title(){
            $post_title_on = auregon()->get_theme_opt('post_title_on','0');
            if( $post_title_on == '0' ) return;
            ?>
            <h3 class="post-title">
                <a href="<?php echo esc_url( get_permalink()); ?>" title="<?php the_title_attribute(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>
            <?php 
        }

        public function get_excerpt(){
            $archive_excerpt_length = auregon()->get_theme_opt('archive_excerpt_length', '20');
            $auregon_the_excerpt = get_the_excerpt();
            if(!empty($auregon_the_excerpt)) {
                echo wp_trim_words( $auregon_the_excerpt, $archive_excerpt_length, $more = null );
            } else {
                echo wp_kses_post($this->get_excerpt_more( $archive_excerpt_length ));
            }
        }

        public function get_excerpt_more( $length = 55, $post = null ) {
            $post = get_post( $post );

            if ( empty( $post ) || 0 >= $length ) {
                return ''; 
            }

            if ( post_password_required( $post ) ) {
                return esc_html__( 'Post password required.', 'auregon' );
            }

            $content = apply_filters( 'the_content', strip_shortcodes( $post->post_content ) );
            $content = str_replace( ']]>', ']]&gt;', $content );

            $excerpt_more = apply_filters( 'auregon_excerpt_more', '&hellip;' );
            $excerpt      = wp_trim_words( $content, $length, $excerpt_more );

            return $excerpt;
        }

        public function get_post_metas() {
            $post_author_on = (bool) auregon()->get_theme_opt('post_author_on', true);
            $post_date_on   = (bool) auregon()->get_theme_opt('post_date_on', true);
            $post_tag_on    = (bool) auregon()->get_theme_opt('post_tag_on', true);

            if ( ! $post_author_on && ! $post_date_on && ! $post_tag_on ) {
                return;
            }

            $post_id = get_the_ID();
            if ( ! $post_id ) {
                return;
            }

            $author_id = (int) get_post_field('post_author', $post_id);
            $author_name = $author_id ? get_the_author_meta('display_name', $author_id) : '';

    // Tag list (returns linked HTML)
            $tags_html = '';
            if ( $post_tag_on ) {
                $tags_html = get_the_tag_list('', ', ', '', $post_id); 
            }
            ?>
            <div class="post-metas">
                <div class="meta-inner align-items-center">
                    <?php if ( $post_author_on && $author_name ) : ?>
                        <span class="pxl-item--author">
                            <!-- SVG -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M19.8428 17.5437C21.1983 15.7151 22 13.4512 22 11C22 4.92482 17.0751 0 11 0C4.92482 0 0 4.92482 0 11C0 17.0751 4.92482 22 11 22C14.1873 22 17.058 20.6444 19.0671 18.4782C19.3422 18.1814 19.6013 17.8695 19.8428 17.5437ZM19.2329 16.5C20.2858 14.9269 20.8999 13.0351 20.8999 11C20.8999 5.53239 16.4676 1.09998 10.9999 1.09998C5.53239 1.09998 1.09998 5.53239 1.09998 11C1.09998 13.0352 1.71404 14.9269 2.76712 16.5C4.09566 14.5153 6.12289 13.0377 8.49696 12.4192C7.35067 11.6249 6.59998 10.3002 6.59998 8.79993C6.59998 6.3699 8.56997 4.39991 11 4.39991C13.43 4.39991 15.4 6.3699 15.4 8.79993C15.4 10.3 14.6492 11.6249 13.503 12.4191C15.877 13.0377 17.9043 14.5151 19.2329 16.5ZM18.5243 17.4341C16.9806 14.8955 14.1884 13.2 11.0001 13.2C7.81174 13.2 5.01943 14.8955 3.47568 17.4342C5.2914 19.5556 7.98864 20.9 11 20.9C14.0114 20.9 16.7086 19.5555 18.5243 17.4341ZM11 12.1C12.8226 12.1 14.3 10.6226 14.3 8.79993C14.3 6.97735 12.8227 5.49988 11 5.49988C9.17731 5.49988 7.69995 6.97747 7.69995 8.80005C7.69995 10.6226 9.17742 12.1 11 12.1Z" fill="#5B57E7"/>
                            </svg>
                            <?php echo ' <span>' . esc_html( $author_name ) . '</span>'; ?>
                        </span>
                    <?php endif; ?>

                    <?php if ( $post_date_on ) : ?>
                        <span class="pxl-item--date">
                            <!-- SVG -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                                <path d="M19.2553 2.92188H16.7253V2.57812C16.7253 2.39579 16.6496 2.22092 16.5148 2.09199C16.38 1.96306 16.1972 1.89063 16.0066 1.89062C15.8159 1.89063 15.6331 1.96306 15.4983 2.09199C15.3635 2.22092 15.2878 2.39579 15.2878 2.57812V2.92188H7.71219V2.57812C7.71219 2.39579 7.63646 2.22092 7.50167 2.09199C7.36688 1.96306 7.18406 1.89063 6.99344 1.89062C6.80281 1.89063 6.62 1.96306 6.4852 2.09199C6.35041 2.22092 6.27469 2.39579 6.27469 2.57812V2.92188H3.74469C2.94274 2.92369 2.17419 3.22922 1.60712 3.77162C1.04006 4.31403 0.720648 5.04917 0.71875 5.81625V17.875C0.720648 18.6421 1.04006 19.3772 1.60712 19.9196C2.17419 20.462 2.94274 20.7676 3.74469 20.7694H19.2553C20.0573 20.7676 20.8258 20.462 21.3929 19.9196C21.9599 19.3772 22.2794 18.6421 22.2812 17.875V5.81625C22.2794 5.04917 21.9599 4.31403 21.3929 3.77162C20.8258 3.22922 20.0573 2.92369 19.2553 2.92188ZM3.74469 4.29688H6.27469V4.64062C6.27469 4.82296 6.35041 4.99783 6.4852 5.12676C6.62 5.25569 6.80281 5.32812 6.99344 5.32812C7.18406 5.32812 7.36688 5.25569 7.50167 5.12676C7.63646 4.99783 7.71219 4.82296 7.71219 4.64062V4.29688H15.2878V4.64062C15.2878 4.82296 15.3635 4.99783 15.4983 5.12676C15.6331 5.25569 15.8159 5.32812 16.0066 5.32812C16.1972 5.32812 16.38 5.25569 16.5148 5.12676C16.6496 4.99783 16.7253 4.82296 16.7253 4.64062V4.29688H19.2553C19.6766 4.29688 20.0806 4.45695 20.3785 4.74189C20.6764 5.02683 20.8438 5.41329 20.8438 5.81625V7.44562H2.15625V5.81625C2.15625 5.41329 2.3236 5.02683 2.62149 4.74189C2.91938 4.45695 3.32341 4.29688 3.74469 4.29688ZM19.2553 19.4219H3.74469C3.53365 19.4219 3.32472 19.3817 3.1301 19.3036C2.93549 19.2256 2.75909 19.1112 2.6112 18.9672C2.46332 18.8232 2.34692 18.6524 2.26881 18.4649C2.1907 18.2774 2.15243 18.0768 2.15625 17.875V8.82062H20.8438V17.875C20.8476 18.0768 20.8093 18.2774 20.7312 18.4649C20.6531 18.6524 20.5367 18.8232 20.3888 18.9672C20.2409 19.1112 20.0645 19.2256 19.8699 19.3036C19.6753 19.3817 19.4664 19.4219 19.2553 19.4219Z" fill="#5B57E7"/>
                            </svg>
                            <?php echo esc_html( get_the_date('F d, Y', $post_id) ); ?>
                        </span>
                    <?php endif; ?>

                    <?php if ( $post_tag_on && $tags_html ) : ?>
                        <span class="post-tags align-items-center">
                            <!-- SVG -->
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="21" viewBox="0 0 20 21" fill="none">
                                <path d="M18.2144 2.90665V2.09012C18.2144 0.937617 17.2768 0 16.1243 0H10.3113C9.75294 0 9.22811 0.217424 8.83333 0.61224L0.61224 8.83337C0.217424 9.22815 0 9.75302 0 10.3113C0 10.8696 0.217424 11.3945 0.61224 11.7893L1.44761 12.6247C1.41221 12.7782 1.39346 12.9367 1.39346 13.0982C1.39346 13.6565 1.61089 14.1814 2.00571 14.5761L7.81856 20.3889C8.22601 20.7963 8.76127 21 9.29648 21C9.83169 21 10.3669 20.7963 10.7744 20.3888L18.9956 12.1676C19.3904 11.7728 19.6078 11.248 19.6078 10.6897V4.87692C19.6078 3.96867 19.0253 3.19426 18.2144 2.90665ZM1.59752 10.804C1.46594 10.6724 1.39342 10.4974 1.39342 10.3113C1.39342 10.1252 1.46594 9.95027 1.59752 9.81861L9.81865 1.59748C9.95027 1.46594 10.1252 1.39342 10.3113 1.39342H16.1242C16.5084 1.39342 16.8209 1.70596 16.8209 2.09012V2.78681H11.7047C11.1464 2.78681 10.6215 3.00423 10.2268 3.39905L2.20976 11.4161L1.59752 10.804ZM18.0103 11.1823L9.78912 19.4035C9.51739 19.6752 9.07545 19.6751 8.80384 19.4035L2.99094 13.5908C2.85936 13.4592 2.78685 13.2842 2.78685 13.0981C2.78685 12.912 2.85936 12.7371 2.99094 12.6054L11.2121 4.38424C11.3437 4.25271 11.5186 4.18019 11.7048 4.18019H17.5176C17.9018 4.18019 18.2143 4.49273 18.2143 4.87688V10.6896C18.2143 10.8757 18.1419 11.0507 18.0103 11.1823Z" fill="#5B57E7"/>
                            </svg>
                            <?php echo wp_kses_post( $tags_html ); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }

        public function auregon_set_post_views( $postID ) {
            $countKey = 'post_views_count';
            $count    = get_post_meta( $postID, $countKey, true );
            if ( $count == '' ) {
                $count = 0;
                delete_post_meta( $postID, $countKey );
                add_post_meta( $postID, $countKey, '0' );
            } else {
                $count ++;
                update_post_meta( $postID, $countKey, $count );
            }
        }

        public function get_post_tags(){
            $post_tag = auregon()->get_theme_opt( 'post_tag', true );
            if($post_tag != '1') return;
            $tags_list = get_the_tag_list();
            if ( $tags_list ){
                echo '<div class="post-tags ">';
                printf('%2$s', '', $tags_list);
                echo '</div>';
            }
        }

        public function get_post_category($post_id = 0) {
            $archive_category = auregon()->get_theme_opt('archive_category', true);

            $post_category = $archive_category && has_category('', $post_id);
            $post_date = true; 

            echo '<ul class="pxl-item--meta">';

            if ($post_category) {
                echo '<li class="item--category">';
                echo get_the_term_list($post_id, 'category', '', '');
                echo '</li>';
            }

            echo '</ul>';
        }

        public function get_post_share($post_id = 0) {
            $post_social_share = auregon()->get_theme_opt( 'post_social_share', false );
            $share_icons = auregon()->get_theme_opt( 'post_social_share_icon', [] );
            $social_facebook = auregon()->get_theme_opt( 'social_facebook', [] );
            $social_twitter = auregon()->get_theme_opt( 'social_twitter', [] );
            $social_pinterest = auregon()->get_theme_opt( 'social_pinterest', [] );
            $social_linkedin = auregon()->get_theme_opt( 'social_linkedin', [] );
            if($post_social_share != '1') return;
            $post = get_post($post_id);
            ?>
            <div class="post-shares align-items-center">
                <span class="label"><span class="share-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M6.9776 6.05853L9.08594 3.9502V12.7502C9.08594 13.3002 9.4526 13.6669 10.0026 13.6669C10.5526 13.6669 10.9193 13.3002 10.9193 12.7502V3.9502L13.0276 6.05853C13.3943 6.4252 13.9443 6.4252 14.3109 6.05853C14.6776 5.69186 14.6776 5.14186 14.3109 4.7752L10.6443 1.10853C10.5526 1.01686 10.4609 0.925195 10.3693 0.925195C10.1859 0.833529 9.91094 0.833529 9.63594 0.925195C9.54427 0.925195 9.4526 1.01686 9.36094 1.10853L5.69427 4.7752C5.3276 5.14186 5.3276 5.69186 5.69427 6.05853C6.06094 6.4252 6.61094 6.4252 6.9776 6.05853ZM18.2526 11.8335C17.7026 11.8335 17.3359 12.2002 17.3359 12.7502V16.4169C17.3359 16.9669 16.9693 17.3335 16.4193 17.3335H3.58594C3.03594 17.3335 2.66927 16.9669 2.66927 16.4169V12.7502C2.66927 12.2002 2.3026 11.8335 1.7526 11.8335C1.2026 11.8335 0.835938 12.2002 0.835938 12.7502V16.4169C0.835938 17.9752 2.0276 19.1669 3.58594 19.1669H16.4193C17.9776 19.1669 19.1693 17.9752 19.1693 16.4169V12.7502C19.1693 12.2002 18.8026 11.8335 18.2526 11.8335Z" fill="white"/>
                    </svg></span><?php echo esc_html__('Share', 'auregon'); ?> 
                </span>
                <div class="social-share">
                    <div class="social">
                        <?php if($social_facebook): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Facebook', 'auregon'); ?>" target="_blank" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(get_the_permalink($post_id)); ?>">
                                <i class="fab fa-facebook-f"></i>
                            </a>
                        <?php endif; ?>
                        <?php if($social_twitter): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Twitter', 'auregon'); ?>" target="_blank" href="https://twitter.com/intent/tweet?original_referer=<?php echo urldecode(home_url('/')); ?>&url=<?php echo urlencode(get_the_permalink($post_id)); ?>&text=<?php the_title();?>%20">
                                <span class="bi-twitter"></span>
                            </a>
                        <?php endif; ?>
                        <?php if($social_pinterest): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Pinterest', 'auregon'); ?>" target="_blank" href="https://pinterest.com/pin/create/button/?url=<?php echo urlencode(get_the_post_thumbnail_url($post_id, 'full')); ?>&media=&description=<?php echo urlencode(the_title_attribute(array('echo' => false, 'post' => $post))); ?>">
                                <i class="bi-pinterest"></i>
                            </a>
                        <?php endif; ?>
                        <?php if($social_linkedin): ?>
                            <a class="pxl-icon " title="<?php echo esc_attr__('Linkedin', 'auregon'); ?>" target="_blank" href="https://www.linkedin.com/cws/share?url=<?php echo urlencode(get_the_permalink($post_id));?>">
                                <i class="bi-linkedin"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
        }

        public function get_post_nav() {
            $post_navigation = auregon()->get_theme_opt( 'post_navigation', false );
            if($post_navigation != '1') return;
            global $post;

            $previous = ( is_attachment() ) ? get_post( $post->post_parent ) : get_adjacent_post( false, '', true );
            $next     = get_adjacent_post( false, '', false );

            if ( ! $next && ! $previous )
                return;
            ?>
            <?php
            $next_post = get_next_post();
            $previous_post = get_previous_post();
            if(empty($previous_post) && empty($next_post)) return;

            ?>
            <div class="single-next-prev-nav row gx-0 justify-content-between align-items-center">
                <?php if(!empty($previous_post)): ?>
                    <div class="nav-next-prev prev col relative text-start">
                        <div class="nav-inner">
                            <?php previous_post_link('%link',''); ?>
                            <div class="nav-label-wrap justify-content-center align-items-center">
                                <i class="bootstrap-icons bi-arrow-left"></i>
                            </div>
                            <div class="nav-title-wrap d-none d-sm-flex">
                                <span class="nav-label"><?php echo esc_html__('Previous Post', 'auregon'); ?></span>
                                <div class="nav-title"><?php echo wp_trim_words(get_the_title($previous_post->ID), 5, '...'); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="grid-archive">
                    <a href="<?php echo get_post_type_archive_link( 'post' ); ?>">
                        <div class="nav-archive-button">
                            <div class="archive-btn-square square-1"></div>
                            <div class="archive-btn-square square-2"></div>
                            <div class="archive-btn-square square-3"></div>
                        </div>
                    </a>
                </div>
                <?php if(!empty($next_post)) : ?>
                    <div class="nav-next-prev next col relative text-end justify-content-end">
                     <div class="nav-inner">
                        <?php next_post_link('%link',''); ?>
                        <div class="nav-label-wrap justify-content-center align-items-center">
                            <i class="bootstrap-icons bi-arrow-right"></i>
                        </div>
                        <div class="nav-title-wrap  align-items-end d-none d-sm-flex">
                            <span class="nav-label"><?php echo esc_html__('Newer Post', 'auregon'); ?></span>
                            <div class="nav-title"><?php echo wp_trim_words(get_the_title($next_post->ID), 5, '...'); ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div> 
        <?php  
    }
    public function get_project_nav() {
        global $post;
        $previous = ( is_attachment() ) ? get_post( $post->post_parent ) : get_adjacent_post( false, '', true );
        $next     = get_adjacent_post( false, '', false );
        $link_grid = auregon()->get_theme_opt( 'link_grid', '' );
        if ( ! $next && ! $previous )
            return;
        ?>
        <?php
        $next_post = get_next_post();
        $previous_post = get_previous_post();

        if( !empty($next_post) || !empty($previous_post) ) { 
            ?>
            <div class="pxl-project--navigation">
                <div class="pxl--items">
                    <div class="pxl--item pxl--item-prev">
                        <?php if ( is_a( $previous_post , 'WP_Post' ) && get_the_title( $previous_post->ID ) != '') { 
                            ?>
                            <a  href="<?php echo esc_url(get_permalink( $previous_post->ID )); ?>"><i class="far fa-arrow-left"></i>Prev Project</a>
                        <?php } ?>
                    </div>
                    <div class="pxl--item pxl--item-grid">
                        <?php if (!empty($link_grid)) { ?>
                            <a  href="<?php echo esc_url($link_grid); ?>">
                                <span class="bl bl1"></span>
                                <span class="bl bl2"></span>
                                <span class="bl bl3"></span>
                                <span class="bl bl4"></span>
                            </a>
                        <?php } ?>
                    </div>
                    <div class="pxl--item pxl--item-next">
                        <?php if ( is_a( $next_post , 'WP_Post' ) && get_the_title( $next_post->ID ) != '') {
                            ?>
                            <a href="<?php echo esc_url(get_permalink( $next_post->ID )); ?>">Next Project <i class="far fa-arrow-right"></i> </a>
                        <?php } ?>
                    </div>
                </div><!-- .nav-links -->
            </div>
        <?php }
    }

    public function get_related_post() {

        $post_related_on = auregon()->get_theme_opt('post_related_on', false);

        if ($post_related_on) {
            global $post;
            if (!$post) return;

            $current_id = $post->ID;

            $categories = get_the_category($current_id);
            if (empty($categories)) return;

            $cat_ids = [];
            foreach ($categories as $cat) {
                $cat_ids[] = $cat->term_id;
            }

            $post_number = 6;

            $query_similar = new WP_Query([
                'posts_per_page' => $post_number,
                'post_type'      => 'post',
                'post_status'    => 'publish',
                'category__in'   => $cat_ids,
                'post__not_in'   => [$current_id]
            ]);

            if ($query_similar->have_posts()) {

                wp_enqueue_script('swiper');
                wp_enqueue_script('pxl-swiper');

                $opts = [
                    'slide_direction'     => 'horizontal',
                    'slide_percolumn'     => '1',
                    'slide_mode'          => 'slide',
                    'slides_to_show'      => 3,
                    'slides_to_show_lg'   => 3,
                    'slides_to_show_md'   => 2,
                    'slides_to_show_sm'   => 2,
                    'slides_to_show_xs'   => 1,
                    'slides_to_scroll'    => 1,
                    'slides_gutter'       => 30,
                    'arrow'               => false,
                    'dots'                => false,
                    'dots_style'          => 'bullets'
                ];

                $data_settings = wp_json_encode($opts);
                $dir = is_rtl() ? 'rtl' : 'ltr';

                $author       = get_user_by('id', $post->post_author);
                $image_size   = 'auregon-thumb-related';
                $show_button  = auregon()->get_theme_opt('post_show_button', 'false');
                ?>

                <div class="pxl-related-post">
                    <h3 class="widget-title"><?php echo esc_html__('Related Posts', 'auregon'); ?></h3>

                    <div class="pxl-swiper-container pxl-mouse-wheel"
                    data-settings="<?php echo esc_attr($data_settings); ?>"
                    data-rtl="<?php echo esc_attr($dir); ?>">

                    <div class="pxl-related-post-inner pxl-swiper-wrapper swiper-wrapper wow fadeIn"
                    data-wow-delay="300ms" data-wow-duration="1.2s">

                    <?php foreach ($query_similar->posts as $rel_post) :

                        $img_id = get_post_thumbnail_id($rel_post->ID);
                        $thumbnail_url = '';

                        if ($img_id) {
                            $img         = pxl_get_image_by_size([
                                'attach_id'  => $img_id,
                                'thumb_size' => $image_size
                            ]);
                            $thumbnail     = $img['thumbnail'];
                            $thumbnail_url = $img['url'];
                        }
                        ?>

                        <div class="pxl-swiper-slide swiper-slide grid-item">
                            <div class="pxl-post--inner">

                                <?php if (!empty($thumbnail_url)) : ?>
                                    <div class="pxl-post--featured hover-imge-ripple"
                                    style="background-image:url(<?php echo esc_url($thumbnail_url); ?>);"
                                    data-image-url="<?php echo esc_url($thumbnail_url); ?>">

                                    <a href="<?php echo esc_url(get_permalink($rel_post->ID)); ?>">
                                        <?php echo wp_kses_post($thumbnail); ?>
                                    </a>

                                    <?php if ($show_button === 'true') : ?>
                                        <div class="pxl-post--button">
                                            <a class="btn--readmore" href="<?php echo esc_url(get_permalink($rel_post->ID)); ?>">
                                                <span class="button-arrow-hover">…SVG…</span>
                                            </a>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                            <div class="pxl-post--container">
                                <div class="pxl-post--meta pxl-flex-middle">
                                    <span class="post-date"><?php echo get_the_date('d M Y', $rel_post->ID); ?></span>
                                    <span class="pxl-author--title"><?php echo esc_html($author->display_name); ?></span>
                                </div>

                                <h5 class="pxl-post--title">
                                    <a href="<?php echo esc_url(get_permalink($rel_post->ID)); ?>">
                                        <?php echo pxl_print_html(get_the_title($rel_post->ID)); ?>
                                    </a>
                                </h5>

                                <div class="pxl-post--content">
                                    <?php echo wp_trim_words($rel_post->post_excerpt, 25, null); ?>
                                </div>

                                <div class="pxl-post--category d-flex">
                                    <?php the_terms($rel_post->ID, 'category', '', ''); ?>
                                </div>

                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>

                <?php wp_reset_postdata(); ?>

            </div>
        </div>
    </div>

<?php }
}

wp_reset_postdata();
}
}

}