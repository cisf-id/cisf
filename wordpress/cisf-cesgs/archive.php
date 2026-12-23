<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

global $wp_query;
$current_year = ! empty( $_GET['yr'] ) ? absint( $_GET['yr'] ) : 0;
$current_kw   = ! empty( $_GET['kw'] ) ? sanitize_text_field( wp_unslash( $_GET['kw'] ) ) : '';
$archive_desc = get_the_archive_description();
$years        = range( (int) gmdate( 'Y' ), 2020 );
?>

<main>
	<section class="page-hero">
		<div class="container">
			<nav class="page-hero__crumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
				<span>/</span>
				<span><?php echo wp_kses_post( get_the_archive_title() ); ?></span>
			</nav>
			<h1><?php single_term_title(); ?><?php if ( ! is_category() && ! is_tag() ) { the_archive_title( '', '' ); } ?></h1>
			<?php if ( $archive_desc ) : ?>
				<p class="page-hero__desc"><?php echo wp_kses_post( wp_strip_all_tags( $archive_desc ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<form class="filter-bar" method="get" action="">
				<input type="text" name="kw" value="<?php echo esc_attr( $current_kw ); ?>" placeholder="<?php echo esc_attr( cisf_t( 'filter_keyword' ) ); ?>">
				<select name="yr" aria-label="Filter year">
					<option value=""><?php echo esc_html( cisf_t( 'filter_all_years' ) ); ?></option>
					<?php foreach ( $years as $yr ) : ?>
						<option value="<?php echo esc_attr( (string) $yr ); ?>" <?php selected( $current_year, $yr ); ?>><?php echo esc_html( (string) $yr ); ?></option>
					<?php endforeach; ?>
				</select>
				<button type="submit" class="btn btn-primary btn-sm"><?php echo esc_html( cisf_t( 'filter_apply' ) ); ?></button>
				<?php if ( $current_kw || $current_year ) : ?>
					<a class="btn btn-outline btn-sm" href="<?php echo esc_url( strtok( $_SERVER['REQUEST_URI'] ?? '/', '?' ) ); ?>"><?php echo esc_html( cisf_t( 'filter_reset' ) ); ?></a>
				<?php endif; ?>
			</form>

			<p class="archive-count">
				<strong><?php echo esc_html( (string) $wp_query->found_posts ); ?></strong> <?php echo esc_html( cisf_t( 'archive_found' ) ); ?>
			</p>

			<?php if ( have_posts() ) : ?>
				<div class="cards-grid-3">
					<?php while ( have_posts() ) : the_post(); ?>
						<?php
						$img = cisf_post_image_url();
						$cat = cisf_primary_category();
						?>
						<article class="post-card">
							<a class="post-card__media" href="<?php the_permalink(); ?>">
								<?php if ( $img ) : ?>
									<img src="<?php echo $img; ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
								<?php else : ?>
									<div class="post-card__placeholder">
										<img src="<?php echo cisf_asset( 'img/logo_cisf.png' ); ?>" alt="CISF">
										<span><?php echo esc_html( $cat['name'] ); ?></span>
									</div>
								<?php endif; ?>
							</a>
							<div class="post-card__body">
								<div class="post-card__meta">
									<span class="badge"><?php echo esc_html( $cat['name'] ); ?></span>
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
								</div>
								<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="post-card__excerpt"><?php echo esc_html( cisf_clean_excerpt( get_post(), 22 ) ); ?></p>
								<a class="post-card__link" href="<?php the_permalink(); ?>">
									<?php echo esc_html( cisf_t( 'read_more' ) ); ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
								</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>

				<div class="pagination-wrap">
					<?php
					the_posts_pagination(
						array(
							'mid_size'  => 2,
							'prev_text' => '&larr;',
							'next_text' => '&rarr;',
						)
					);
					?>
				</div>
			<?php else : ?>
				<p><?php echo esc_html( cisf_t( 'archive_empty' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
