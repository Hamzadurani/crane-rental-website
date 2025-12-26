<?php
/**
 * Template for displaying fleet archive
 * 
 * @package Astra Child
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<header class="page-header">
			<?php
			the_archive_title( '<h1 class="page-title">', '</h1>' );
			the_archive_description( '<div class="archive-description">', '</div>' );
			?>
		</header>

		<?php if ( have_posts() ) : ?>
			<div class="fleet-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'fleet-item' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<div class="fleet-thumbnail">
								<a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'medium' ); ?>
								</a>
							</div>
						<?php endif; ?>
						
						<div class="fleet-content">
							<?php the_title( '<h2 class="fleet-title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
							
							<?php if ( has_excerpt() ) : ?>
								<div class="fleet-excerpt">
									<?php the_excerpt(); ?>
								</div>
							<?php endif; ?>

							<?php
							$capacity = get_post_meta( get_the_ID(), '_fleet_capacity', true );
							if ( $capacity ) :
								?>
								<div class="fleet-capacity">
									<strong><?php _e( 'Capacity:', 'astra-child' ); ?></strong> <?php echo esc_html( $capacity ); ?> tons
								</div>
							<?php endif; ?>

							<a href="<?php the_permalink(); ?>" class="fleet-link">
								<?php _e( 'View Details', 'astra-child' ); ?>
							</a>
						</div>
					</article>
					<?php
				endwhile;
				?>
			</div>

			<?php
			the_posts_navigation();
		else :
			?>
			<p><?php _e( 'No fleet items found.', 'astra-child' ); ?></p>
		<?php endif; ?>
	</main>
</div>

<?php
get_footer();

