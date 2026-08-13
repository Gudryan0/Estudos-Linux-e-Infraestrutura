<?php
/**
 * The template used for displaying page content in page.php
 *
 * @package LabDemo
 * @subpackage LabDemo
 * @since LabDemo 1.0
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php do_action( 'spacious_before_post_content' ); ?>
    <?php
        if( has_post_thumbnail() ) {
            $image = '';
     		$title_attribute = get_the_title( $post->ID );
            $featured = 'featured-blog-large-noncropped';
     		$image .= '<figure class="post-featured-image">';
  			$image .= '<a href="' . get_permalink() . '" title="'.the_title( '', '', false ).'">';
  			$image .= get_the_post_thumbnail( $post->ID, $featured, array( 'title' => esc_attr( $title_attribute ), 'alt' => esc_attr( $title_attribute ) ) ).'</a>';
  			$image .= '</figure>';

  			echo $image;
  		}
    ?>
	<div class="entry-content clearfix">
		<?php
			the_content();

			$spacious_tag_list = get_the_tag_list( '', '&nbsp;&nbsp;&nbsp;&nbsp;', '' );
			if( !empty( $spacious_tag_list ) ) {
				?>
				<div class="tags">
					<?php
					_e( 'Tagged on: ', 'spacious' ); echo $spacious_tag_list;
					?>
				</div>
				<?php
			}
            $disciplinas = get_the_term_list($post->ID,'disciplina', 'Disciplinas: ', ', ', '' );
			if( !empty( $disciplinas ) ) {
				?>
				<div class="entry-meta clearfix">
                    <span class="category">
					<?php
                        echo $disciplinas;
					?>
                    </span>
				</div>
				<?php
			}
            $conceitos = get_the_term_list($post->ID,'conceito', '', ', ', '' );
			if( !empty( $conceitos ) ) {
				?>
				<div class="tags">
                <p>Conceitos abordados: 
					<?php
                        echo $conceitos;
					?>
                </p>
				</div>
				<?php
			}


			wp_link_pages( array(
			'before'            => '<div style="clear: both;"></div><div class="pagination clearfix">'.__( 'Pages:', 'spacious' ),
			'after'             => '</div>',
			'link_before'       => '<span>',
			'link_after'        => '</span>'
      ) );
		?>
	</div>
	<?php spacious_entry_meta(); ?>
	<?php
	do_action( 'spacious_after_post_content' );
   ?>
</article>