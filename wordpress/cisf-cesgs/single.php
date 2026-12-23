<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	$cat       = cisf_primary_category();
	$read_time = cisf_reading_time();
	$share_url = rawurlencode( get_permalink() );
	$share_txt = rawurlencode( get_the_title() );
	?>
	<main>
		<section class="page-hero">
			<div class="container article-layout">
				<nav class="page-hero__crumb" aria-label="Breadcrumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
					<span>/</span>
					<a href="<?php echo esc_url( $cat['url'] ); ?>"><?php echo esc_html( $cat['name'] ); ?></a>
				</nav>
				<span class="badge badge--gold" style="margin-bottom:0.9rem;"><?php echo esc_html( $cat['name'] ); ?></span>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>

		<section class="section">
			<div class="container article-layout">
				<div class="article-meta-bar">
					<span><strong><?php echo esc_html( get_the_author() ); ?></strong></span>
					<span><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd F Y' ) ); ?></time></span>
					<span><?php echo esc_html( $read_time . ' ' . cisf_t( 'min_read' ) ); ?></span>
				</div>

				<?php if ( has_post_thumbnail() ) : ?>
					<div style="margin-bottom:2rem;">
						<?php the_post_thumbnail( 'large', array( 'style' => 'width:100%;border-radius:16px;' ) ); ?>
					</div>
				<?php endif; ?>

				<article class="entry-content">
					<?php the_content(); ?>
				</article>

				<div class="share-bar">
					<strong style="font-size:0.8rem;color:var(--cisf-muted);"><?php echo esc_html( cisf_t( 'share_label' ) ); ?>:</strong>
					<a class="share-btn" href="https://wa.me/?text=<?php echo $share_txt . '%20' . $share_url; ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a>
					<a class="share-btn" href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo $share_url; ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
					<a class="share-btn" href="https://twitter.com/intent/tweet?text=<?php echo $share_txt; ?>&url=<?php echo $share_url; ?>" target="_blank" rel="noopener noreferrer">X / Twitter</a>
				</div>
			</div>
		</section>

		<?php
		$related = new WP_Query(
			array(
				'category_name'       => $cat['slug'],
				'posts_per_page'      => 3,
				'post__not_in'        => array( get_the_ID() ),
				'ignore_sticky_posts' => true,
			)
		);
		if ( $related->have_posts() ) :
			?>
			<section class="section section--soft">
				<div class="container">
					<div class="section-header">
						<h2 class="section-title"><?php echo esc_html( cisf_t( 'related_posts' ) ); ?></h2>
					</div>
					<div class="cards-grid-3">
						<?php while ( $related->have_posts() ) : $related->the_post(); ?>
							<?php $rimg = cisf_post_image_url(); ?>
							<article class="post-card">
								<a class="post-card__media" href="<?php the_permalink(); ?>">
									<?php if ( $rimg ) : ?>
										<img src="<?php echo $rimg; ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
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
									<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
									<a class="post-card__link" href="<?php the_permalink(); ?>"><?php echo esc_html( cisf_t( 'read_more' ) ); ?> &rarr;</a>
								</div>
							</article>
						<?php endwhile; wp_reset_postdata(); ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	</main>
<?php
endwhile;

get_footer();
