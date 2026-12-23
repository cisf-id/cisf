<?php
/**
 * Executive Homepage Template — CESGS UNAIR–inspired institutional layout.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$cisf_about_url = cisf_page_url( 'page-templates/template-about.php', 'about-cisf' );
$cisf_vis_url   = cisf_page_url( 'page-templates/template-vision-mission.php', 'vision-mission' );
$cisf_stat_url  = cisf_page_url( 'page-templates/template-statistics.php', 'statistics' );
$cisf_wa        = preg_replace( '/\D+/', '', cisf_opt( 'cisf_whatsapp', '6285641296090' ) );

$pub_count = cisf_cat_count( 'publication' );
$res_count = cisf_cat_count( 'research' );
$art_count = cisf_cat_count( 'article' );

$slides = array(
	array(
		'img'   => cisf_asset( 'img/slide1.jpg' ),
		'title' => cisf_t( 'slide1_title' ),
		'sub'   => cisf_t( 'slide1_sub' ),
	),
	array(
		'img'   => cisf_asset( 'img/slide2.jpg' ),
		'title' => cisf_t( 'slide2_title' ),
		'sub'   => cisf_t( 'slide2_sub' ),
	),
	array(
		'img'   => cisf_asset( 'img/slide3.jpg' ),
		'title' => cisf_t( 'slide3_title' ),
		'sub'   => cisf_t( 'slide3_sub' ),
	),
);

$webinars = array(
	array( 'id' => 'lYOXNVXM9gk', 'title' => 'PODCAST SPECIAL RAMADHAN BERSAMA MITRA ACCESS (FAIZA AULIA AFIFAH) | EPISODE #2', 'dur' => '17:45' ),
	array( 'id' => '5uk-5QY0jEo', 'title' => 'PODCAST CISF SPECIAL RAMADHAN BERSAMA USTADZ DR. DIAN BERKAH., S.H.I., M.H.I | EPISODE #2', 'dur' => '26:40' ),
	array( 'id' => 'T6uLNdJ0b5U', 'title' => 'PODCAST CISF SPESIAL RAMADHAN PART 2 BERSAMA ARVA ATHALLAH SUSANTO M.SEI & MUHAMMAD RAUF ALFARIZI', 'dur' => '23:25' ),
	array( 'id' => 'QvATQO0fNUw', 'title' => 'PODCAST CISF SPESIAL RAMADHAN', 'dur' => '25:55' ),
	array( 'id' => '3-8pPAVxX7s', 'title' => 'RESEARCH COACHING (METODE SLR) #3', 'dur' => '58:14' ),
);

$ig_posts = array(
	array( 'img' => cisf_asset( 'img/1stpost.jpg' ), 'url' => 'https://www.instagram.com/p/DX_I4m0ERSM/' ),
	array( 'img' => cisf_asset( 'img/2ndpost.jpg' ), 'url' => 'https://www.instagram.com/p/DX8vFcCx_PA/' ),
	array( 'img' => cisf_asset( 'img/3rdpost.jpg' ), 'url' => 'https://www.instagram.com/p/DX0E5zVk1df/' ),
	array( 'img' => cisf_asset( 'img/4thpost.jpg' ), 'url' => 'https://www.instagram.com/p/DXxh5Ljk24x/' ),
	array( 'img' => cisf_asset( 'img/5thpost.jpg' ), 'url' => 'https://www.instagram.com/p/DXvxncNkcZu/' ),
);

$partners = array(
	array( 'name' => 'Universitas Airlangga', 'img' => cisf_asset( 'img/partners/unair.png' ) ),
	array( 'name' => 'Universitas Negeri Surabaya', 'img' => cisf_asset( 'img/partners/unesa.png' ) ),
	array( 'name' => 'BRIN', 'img' => cisf_asset( 'img/partners/logo-brin.png' ) ),
	array( 'name' => 'LPDP', 'img' => cisf_asset( 'img/partners/lpdp.png' ) ),
	array( 'name' => 'BPDP', 'img' => cisf_asset( 'img/partners/bpdp.png' ) ),
	array( 'name' => 'CISF', 'img' => cisf_asset( 'img/partners/cisf.png' ) ),
);
?>

<main>
	<!-- 1. HERO CAROUSEL -->
	<section class="hero" aria-label="Featured highlights">
		<div class="hero__slides" id="heroSlides">
			<?php foreach ( $slides as $idx => $slide ) : ?>
				<div class="hero__slide <?php echo $idx === 0 ? 'is-active' : ''; ?>"
					 style="background-image:url('<?php echo esc_url( $slide['img'] ); ?>')"
					 data-title="<?php echo esc_attr( $slide['title'] ); ?>"
					 data-sub="<?php echo esc_attr( $slide['sub'] ); ?>"></div>
			<?php endforeach; ?>
		</div>
		<div class="hero__overlay"></div>
		<div class="container hero__content">
			<span class="hero__badge"><?php echo esc_html( cisf_t( 'hero_badge' ) ); ?></span>
			<h1 class="hero__title" id="heroTitle"><?php echo esc_html( $slides[0]['title'] ); ?></h1>
			<p class="hero__sub" id="heroSub"><?php echo esc_html( $slides[0]['sub'] ); ?></p>
			<div class="hero__actions">
				<a class="btn btn-gold" href="<?php echo cisf_cat_url( 'research' ); ?>"><?php echo esc_html( cisf_t( 'hero_cta_primary' ) ); ?></a>
				<a class="btn btn-outline-light" href="<?php echo cisf_cat_url( 'publication' ); ?>"><?php echo esc_html( cisf_t( 'hero_cta_secondary' ) ); ?></a>
			</div>
		</div>
		<div class="hero__controls" id="heroDots">
			<?php foreach ( $slides as $idx => $slide ) : ?>
				<button type="button" class="hero__dot <?php echo $idx === 0 ? 'is-active' : ''; ?>" data-index="<?php echo esc_attr( (string) $idx ); ?>" aria-label="Slide <?php echo esc_attr( (string) ( $idx + 1 ) ); ?>"></button>
			<?php endforeach; ?>
		</div>
	</section>

	<!-- 2. IMPACT METRICS BAR -->
	<div class="metrics-strip">
		<div class="container">
			<div class="metrics-grid">
				<div class="metric-card">
					<span class="metric-card__value"><?php echo esc_html( $pub_count > 0 ? $pub_count . '+' : '122+' ); ?></span>
					<span class="metric-card__label"><?php echo esc_html( cisf_t( 'stat_publications' ) ); ?></span>
				</div>
				<div class="metric-card">
					<span class="metric-card__value"><?php echo esc_html( $res_count > 0 ? $res_count . '+' : '5+' ); ?></span>
					<span class="metric-card__label"><?php echo esc_html( cisf_t( 'stat_research' ) ); ?></span>
				</div>
				<div class="metric-card">
					<span class="metric-card__value"><?php echo esc_html( $art_count > 0 ? $art_count . '+' : '20+' ); ?></span>
					<span class="metric-card__label"><?php echo esc_html( cisf_t( 'stat_articles' ) ); ?></span>
				</div>
				<div class="metric-card">
					<span class="metric-card__value">Rp 327 T</span>
					<span class="metric-card__label"><?php echo esc_html( cisf_t( 'stat_zakat_potential' ) ); ?></span>
				</div>
			</div>
		</div>
	</div>

	<!-- 3. ABOUT / MANDATE SPLIT -->
	<section class="section">
		<div class="container about-split reveal">
			<div>
				<span class="kicker"><?php echo esc_html( cisf_t( 'about_kicker' ) ); ?></span>
				<h2 class="section-title"><?php echo esc_html( cisf_t( 'about_heading' ) ); ?></h2>
				<p class="about-lead"><?php echo esc_html( cisf_t( 'about_lead' ) ); ?></p>
				<div class="about-actions">
					<a class="btn btn-primary" href="<?php echo esc_url( $cisf_about_url ); ?>"><?php echo esc_html( cisf_t( 'about_more' ) ); ?></a>
					<a class="btn btn-outline" href="<?php echo esc_url( $cisf_vis_url ); ?>"><?php echo esc_html( cisf_t( 'vision_more' ) ); ?></a>
				</div>
			</div>
			<div class="vision-panel">
				<span class="kicker kicker--gold"><?php echo esc_html( cisf_t( 'vision_kicker' ) ); ?></span>
				<blockquote>&ldquo;<?php echo esc_html( cisf_t( 'vision_quote' ) ); ?>&rdquo;</blockquote>
				<div class="vision-panel__tags">
					<span>Zakat</span>
					<span>Waqf</span>
					<span>Halal Ecosystem</span>
					<span>SDGs</span>
				</div>
			</div>
		</div>
	</section>

	<!-- 4. FOUR CORE PILLARS -->
	<section class="section section--soft">
		<div class="container reveal">
			<div class="section-header">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'pillars_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'pillars_title' ) ); ?></h2>
				</div>
			</div>
			<div class="pillars-grid">
				<article class="pillar-card">
					<span class="pillar-card__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5M11 8v6M8 11h6"/></svg>
					</span>
					<h3><?php echo esc_html( cisf_t( 'pillar_1_title' ) ); ?></h3>
					<p><?php echo esc_html( cisf_t( 'pillar_1_desc' ) ); ?></p>
				</article>
				<article class="pillar-card">
					<span class="pillar-card__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
					</span>
					<h3><?php echo esc_html( cisf_t( 'pillar_2_title' ) ); ?></h3>
					<p><?php echo esc_html( cisf_t( 'pillar_2_desc' ) ); ?></p>
				</article>
				<article class="pillar-card">
					<span class="pillar-card__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
					</span>
					<h3><?php echo esc_html( cisf_t( 'pillar_3_title' ) ); ?></h3>
					<p><?php echo esc_html( cisf_t( 'pillar_3_desc' ) ); ?></p>
				</article>
				<article class="pillar-card">
					<span class="pillar-card__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>
					</span>
					<h3><?php echo esc_html( cisf_t( 'pillar_4_title' ) ); ?></h3>
					<p><?php echo esc_html( cisf_t( 'pillar_4_desc' ) ); ?></p>
				</article>
			</div>
		</div>
	</section>

	<!-- 5. LATEST PUBLICATIONS -->
	<?php
	$pub_q = new WP_Query(
		array(
			'category_name'       => 'publication',
			'posts_per_page'      => 6,
			'ignore_sticky_posts' => true,
		)
	);
	?>
	<section class="section">
		<div class="container reveal">
			<div class="section-header">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'pub_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'pub_title' ) ); ?></h2>
				</div>
				<a class="section-link" href="<?php echo cisf_cat_url( 'publication' ); ?>">
					<?php echo esc_html( cisf_t( 'pub_all' ) ); ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
				</a>
			</div>

			<div class="cards-grid-3">
				<?php if ( $pub_q->have_posts() ) : ?>
					<?php while ( $pub_q->have_posts() ) : $pub_q->the_post(); ?>
						<?php $img = cisf_post_image_url(); ?>
						<article class="post-card">
							<a class="post-card__media" href="<?php the_permalink(); ?>">
								<?php if ( $img ) : ?>
									<img src="<?php echo $img; ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
								<?php else : ?>
									<div class="post-card__placeholder">
										<img src="<?php echo cisf_asset( 'img/logo_cisf.png' ); ?>" alt="CISF">
										<span>Publication</span>
									</div>
								<?php endif; ?>
							</a>
							<div class="post-card__body">
								<div class="post-card__meta">
									<span class="badge"><?php echo esc_html( cisf_t( 'nav_publication' ) ); ?></span>
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
								</div>
								<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="post-card__excerpt"><?php echo esc_html( cisf_clean_excerpt( get_post(), 20 ) ); ?></p>
								<a class="post-card__link" href="<?php the_permalink(); ?>">
									<?php echo esc_html( cisf_t( 'read_more' ) ); ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
								</a>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php else : ?>
					<p class="archive-count"><?php echo esc_html( cisf_t( 'archive_empty' ) ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 6. RESEARCH PROGRAMS -->
	<?php
	$res_q = new WP_Query(
		array(
			'category_name'       => 'research',
			'posts_per_page'      => 4,
			'ignore_sticky_posts' => true,
		)
	);
	?>
	<section class="section section--soft">
		<div class="container reveal">
			<div class="section-header">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'res_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'res_title' ) ); ?></h2>
				</div>
				<a class="section-link" href="<?php echo cisf_cat_url( 'research' ); ?>">
					<?php echo esc_html( cisf_t( 'res_all' ) ); ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
				</a>
			</div>
			<div class="cards-grid-2">
				<?php if ( $res_q->have_posts() ) : ?>
					<?php while ( $res_q->have_posts() ) : $res_q->the_post(); ?>
						<article class="research-card">
							<div>
								<span class="badge badge--navy" style="margin-bottom:0.75rem;"><?php echo esc_html( get_the_date( 'Y' ) ); ?> &middot; Research</span>
								<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p style="margin-top:0.55rem;"><?php echo esc_html( cisf_clean_excerpt( get_post(), 24 ) ); ?></p>
							</div>
							<a class="post-card__link" href="<?php the_permalink(); ?>">
								<?php echo esc_html( cisf_t( 'read_more' ) ); ?>
								<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
							</a>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 7. LATEST ARTICLES -->
	<?php
	$art_q = new WP_Query(
		array(
			'category_name'       => 'article',
			'posts_per_page'      => 3,
			'ignore_sticky_posts' => true,
		)
	);
	?>
	<section class="section">
		<div class="container reveal">
			<div class="section-header">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'art_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'art_title' ) ); ?></h2>
				</div>
				<a class="section-link" href="<?php echo cisf_cat_url( 'article' ); ?>">
					<?php echo esc_html( cisf_t( 'art_all' ) ); ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
				</a>
			</div>
			<div class="cards-grid-3">
				<?php if ( $art_q->have_posts() ) : ?>
					<?php while ( $art_q->have_posts() ) : $art_q->the_post(); ?>
						<?php $img = cisf_post_image_url(); ?>
						<article class="post-card">
							<a class="post-card__media" href="<?php the_permalink(); ?>">
								<?php if ( $img ) : ?>
									<img src="<?php echo $img; ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
								<?php else : ?>
									<div class="post-card__placeholder">
										<img src="<?php echo cisf_asset( 'img/logo_cisf.png' ); ?>" alt="CISF">
										<span>Article</span>
									</div>
								<?php endif; ?>
							</a>
							<div class="post-card__body">
								<div class="post-card__meta">
									<span class="badge badge--gold"><?php echo esc_html( cisf_t( 'nav_article' ) ); ?></span>
									<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
								</div>
								<h3 class="post-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
								<p class="post-card__excerpt"><?php echo esc_html( cisf_clean_excerpt( get_post(), 22 ) ); ?></p>
								<a class="post-card__link" href="<?php the_permalink(); ?>">
									<?php echo esc_html( cisf_t( 'read_more' ) ); ?>
									<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
								</a>
							</div>
						</article>
					<?php endwhile; wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<!-- 8. DATA DASHBOARD PREVIEW BANNER -->
	<section class="section" style="padding-top:0;">
		<div class="container reveal">
			<div class="data-banner">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'data_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'data_title' ) ); ?></h2>
					<p class="about-lead" style="margin:1rem 0 1.75rem;"><?php echo esc_html( cisf_t( 'data_desc' ) ); ?></p>
					<a class="btn btn-primary" href="<?php echo esc_url( $cisf_stat_url ); ?>"><?php echo esc_html( cisf_t( 'data_cta' ) ); ?></a>
				</div>
				<div class="data-banner__stats">
					<div class="mini-kpi"><span>Realisasi Zakat 2024</span><strong>Rp 33 T</strong></div>
					<div class="mini-kpi"><span>Wakaf Uang</span><strong>Rp 1,4 T</strong></div>
					<div class="mini-kpi"><span>Aset Bank Syariah</span><strong>Rp 868 T</strong></div>
					<div class="mini-kpi"><span>Literasi Syariah</span><strong>9,1%</strong></div>
				</div>
			</div>
		</div>
	</section>

	<!-- 9. WEBINAR VIDEO THEATER -->
	<section class="section section--navy">
		<div class="container reveal">
			<div class="section-header">
				<div>
					<span class="kicker kicker--gold"><?php echo esc_html( cisf_t( 'webinar_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'webinar_title' ) ); ?></h2>
				</div>
				<a class="btn btn-outline-light btn-sm" href="<?php echo esc_url( cisf_opt( 'cisf_youtube', 'https://www.youtube.com/@CenterofIslamicSocialFinance' ) ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( cisf_t( 'webinar_all' ) ); ?>
				</a>
			</div>

			<div class="video-theater">
				<div class="video-player">
					<iframe id="webinarIframe"
							src="https://www.youtube.com/embed/<?php echo esc_attr( $webinars[0]['id'] ); ?>?rel=0"
							title="<?php echo esc_attr( $webinars[0]['title'] ); ?>"
							allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
							allowfullscreen
							loading="lazy"></iframe>
				</div>
				<div class="video-playlist" id="webinarPlaylist">
					<?php foreach ( $webinars as $i => $vid ) : ?>
						<button type="button" class="video-item <?php echo $i === 0 ? 'is-active' : ''; ?>" data-vid="<?php echo esc_attr( $vid['id'] ); ?>" data-title="<?php echo esc_attr( $vid['title'] ); ?>">
							<img src="https://img.youtube.com/vi/<?php echo esc_attr( $vid['id'] ); ?>/mqdefault.jpg" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy">
							<span>
								<span class="video-item__title"><?php echo esc_html( $vid['title'] ); ?></span>
								<span class="video-item__dur"><?php echo esc_html( $vid['dur'] ); ?></span>
							</span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 10. INSTAGRAM HIGHLIGHTS -->
	<section class="section">
		<div class="container reveal">
			<div class="section-header">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'ig_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'ig_title' ) ); ?></h2>
				</div>
				<a class="section-link" href="<?php echo esc_url( cisf_opt( 'cisf_instagram', 'https://www.instagram.com/cisf.indonesia' ) ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( cisf_t( 'ig_follow' ) ); ?>
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
				</a>
			</div>
			<div class="ig-grid">
				<?php foreach ( $ig_posts as $ig ) : ?>
					<a class="ig-card" href="<?php echo esc_url( $ig['url'] ); ?>" target="_blank" rel="noopener noreferrer">
						<img src="<?php echo $ig['img']; ?>" alt="CISF Instagram" loading="lazy">
						<div class="ig-card__overlay">Instagram &nearr;</div>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 11. PARTNERS & COLLABORATORS -->
	<section class="section section--soft">
		<div class="container reveal">
			<div class="section-header" style="justify-content:center;text-align:center;">
				<div>
					<span class="kicker"><?php echo esc_html( cisf_t( 'partners_kicker' ) ); ?></span>
					<h2 class="section-title"><?php echo esc_html( cisf_t( 'partners_title' ) ); ?></h2>
				</div>
			</div>
			<div class="partners-row">
				<?php foreach ( $partners as $partner ) : ?>
					<div class="partner-tile" title="<?php echo esc_attr( $partner['name'] ); ?>">
						<img src="<?php echo $partner['img']; ?>" alt="<?php echo esc_attr( $partner['name'] ); ?>" loading="lazy">
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 12. INSTITUTIONAL CTA BAND -->
	<section class="section" style="padding-bottom:3rem;">
		<div class="container reveal">
			<div class="cta-band">
				<div>
					<span class="kicker kicker--gold"><?php echo esc_html( cisf_t( 'cta_kicker' ) ); ?></span>
					<h2><?php echo esc_html( cisf_t( 'cta_title' ) ); ?></h2>
					<p><?php echo esc_html( cisf_t( 'cta_desc' ) ); ?></p>
				</div>
				<a class="btn btn-gold" href="https://wa.me/<?php echo esc_attr( $cisf_wa ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo esc_html( cisf_t( 'cta_btn' ) ); ?>
				</a>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
