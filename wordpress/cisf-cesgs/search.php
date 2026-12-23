<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
global $wp_query;
?>
<main>
	<section class="page-hero">
		<div class="container">
			<nav class="page-hero__crumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
				<span>/</span>
				<span><?php echo esc_html( cisf_t( 'search_btn' ) ); ?></span>
			</nav>
			<h1><?php echo esc_html( cisf_t( 'search_results' ) ); ?>: &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</h1>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<form role="search" method="get" class="filter-bar" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( cisf_t( 'search_placeholder' ) ); ?>">
				<button type="submit" class="btn btn-primary btn-sm"><?php echo esc_html( cisf_t( 'search_btn' ) ); ?></button>
			</form>

			<?php if ( have_posts() ) : ?>
				<p class="archive-count"><strong><?php echo esc_html( (string) $wp_query->found_posts ); ?></strong> <?php echo esc_html( cisf_t( 'archive_found' ) ); ?></p>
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
									<time><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
								</div>
								<h2 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
								<p class="post-card__excerpt"><?php echo esc_html( cisf_clean_excerpt( get_post(), 20 ) ); ?></p>
								<a class="post-card__link" href="<?php the_permalink(); ?>"><?php echo esc_html( cisf_t( 'read_more' ) ); ?> &rarr;</a>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
				<div class="pagination-wrap"><?php the_posts_pagination(); ?></div>
			<?php else : ?>
				<p><?php echo esc_html( cisf_t( 'search_no_results' ) ); ?> &ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;.</p>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
