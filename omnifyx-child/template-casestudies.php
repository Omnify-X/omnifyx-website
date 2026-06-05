<?php
/**
 * Template Name: Case Studies Page
 */
 
get_header(); ?>

<div id="primary" class="col-lg-12 col-md-12 col-sm-12 content-area">
    <main id="main" class="site-main" role="main">
             <div class="row posts-row blog-content-area masonry">
    <?php
   
    $args = array(
        'post_type' => 'post',
        'post_status' => 'publish',
        'category_name' => 'case-studies',
        'posts_per_page' => 20
    );
    $arr_posts = new WP_Query( $args );
 
    if ( $arr_posts->have_posts() ) :
           
        while ( $arr_posts->have_posts() ) :
            $arr_posts->the_post();
            ?>

            <div class="col-md-6 col-sm-12 masonry-brick">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <div class="post-single-item">
               <div class="post-thumbnail">
               <a href="<?php the_permalink(); ?>"> <?php
                if ( has_post_thumbnail() ) :
                    the_post_thumbnail();
                endif;
                ?></a></div>
                <div class="stonex-blog-content">
                <header class="entry-header">
                    <a href="<?php the_permalink(); ?>"><h1 class="entry-title"><?php the_title(); ?></h1></a>
                </header>
                <div class="entry-content">
                    <?php the_excerpt(); ?>
                    <a href="<?php the_permalink(); ?>">Read More</a>
                </div>
                </div>
                </div>
            </article>
            </div>
         
            <?php
        endwhile;
        
        wp_reset_postdata();
    endif;
    ?>
    </div>
    </main><!-- .site-main -->
</div><!-- .content-area -->

<?php get_footer(); ?>