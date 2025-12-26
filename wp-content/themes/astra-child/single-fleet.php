<?php
/**
 * Template for displaying single fleet items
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
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<header class="entry-header">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="post-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php
					// Display fleet meta information
					$capacity = get_post_meta( get_the_ID(), '_fleet_capacity', true );
					$manufacturer = get_post_meta( get_the_ID(), '_fleet_manufacturer', true );
					$model = get_post_meta( get_the_ID(), '_fleet_model', true );
					$year = get_post_meta( get_the_ID(), '_fleet_year', true );
					$availability = get_post_meta( get_the_ID(), '_fleet_availability', true );
					?>

					<?php if ( $capacity || $manufacturer || $model || $year ) : ?>
						<div class="fleet-details">
							<h2><?php _e( 'Fleet Specifications', 'astra-child' ); ?></h2>
							<ul>
								<?php if ( $capacity ) : ?>
									<li><strong><?php _e( 'Capacity:', 'astra-child' ); ?></strong> <?php echo esc_html( $capacity ); ?> tons</li>
								<?php endif; ?>
								<?php if ( $manufacturer ) : ?>
									<li><strong><?php _e( 'Manufacturer:', 'astra-child' ); ?></strong> <?php echo esc_html( $manufacturer ); ?></li>
								<?php endif; ?>
								<?php if ( $model ) : ?>
									<li><strong><?php _e( 'Model:', 'astra-child' ); ?></strong> <?php echo esc_html( $model ); ?></li>
								<?php endif; ?>
								<?php if ( $year ) : ?>
									<li><strong><?php _e( 'Year:', 'astra-child' ); ?></strong> <?php echo esc_html( $year ); ?></li>
								<?php endif; ?>
								<?php if ( $availability ) : ?>
									<li><strong><?php _e( 'Availability:', 'astra-child' ); ?></strong> <?php echo esc_html( ucfirst( $availability ) ); ?></li>
								<?php endif; ?>
							</ul>
						</div>
					<?php endif; ?>

					<?php the_content(); ?>
				</div>
			</article>
			<?php
		endwhile;
		?>
	</main>
</div>

<?php
get_footer();

