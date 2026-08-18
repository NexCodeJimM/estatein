<?php
/**
 * Single blog post.
 *
 * @package Estatein
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>

	<header class="section section--tight post-single__header">
		<div class="container">
			<h1 class="post-single__title"><?php the_title(); ?></h1>
			<div class="post-single__meta">
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<span aria-hidden="true">&middot;</span>
				<span><?php the_author(); ?></span>
			</div>
		</div>
	</header>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="container section section--flush-top section--tight">
			<?php
			echo wp_get_attachment_image(
				get_post_thumbnail_id(),
				'estatein-hero',
				false,
				array(
					'class'         => 'post-single__image',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
				)
			);
			?>
		</div>
	<?php endif; ?>

	<article class="section section--tight">
		<div class="container">
			<div class="post-single__content">
				<?php the_content(); ?>
			</div>

			<?php
			the_tags(
				'<div class="post-single__tags">',
				'',
				'</div>'
			);
			?>
		</div>
	</article>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container section section--tight">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>

	<?php
endwhile;

get_footer();
