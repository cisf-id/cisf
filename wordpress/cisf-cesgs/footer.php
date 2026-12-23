<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cisf_address   = cisf_opt( 'cisf_address', "Semolowaru Elok Blok N-15, Semolowaru,\nSukolilo, Surabaya, Jawa Timur, Indonesia" );
$cisf_maps_url  = cisf_opt( 'cisf_maps_url', 'https://maps.app.goo.gl/g2SQQfDuyKXGj4sz8' );
$cisf_phone     = cisf_opt( 'cisf_phone', '+62 856-4129-6090' );
$cisf_wa        = preg_replace( '/\D+/', '', cisf_opt( 'cisf_whatsapp', '6285641296090' ) );
$cisf_email     = cisf_opt( 'cisf_email', 'cs@cisf.or.id' );
$cisf_ig        = cisf_opt( 'cisf_instagram', 'https://www.instagram.com/cisf.indonesia' );
$cisf_yt        = cisf_opt( 'cisf_youtube', 'https://www.youtube.com/@CenterofIslamicSocialFinance' );
$cisf_li        = cisf_opt( 'cisf_linkedin', 'https://www.linkedin.com/company/center-of-islamic-social-finance' );
$cisf_about_url = cisf_page_url( 'page-templates/template-about.php', 'about-cisf' );
$cisf_vis_url   = cisf_page_url( 'page-templates/template-vision-mission.php', 'vision-mission' );
$cisf_stat_url  = cisf_page_url( 'page-templates/template-statistics.php', 'statistics' );
?>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<a class="brand brand--light" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<img class="brand__logo" src="<?php echo cisf_asset( 'img/logo_cisf.png' ); ?>" alt="CISF Logo" width="44" height="44">
					<span class="brand__text">
						<span class="brand__title">CISF</span>
						<span class="brand__sub">Center of Islamic Social Finance</span>
					</span>
				</a>
				<p class="footer-label"><?php echo esc_html( cisf_t( 'footer_office' ) ); ?></p>
				<a class="footer-address" href="<?php echo esc_url( $cisf_maps_url ); ?>" target="_blank" rel="noopener noreferrer">
					<?php echo nl2br( esc_html( $cisf_address ) ); ?>
				</a>
			</div>

			<div>
				<p class="footer-label"><?php echo esc_html( cisf_t( 'footer_nav' ) ); ?></p>
				<?php if ( has_nav_menu( 'footer_main' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_main',
							'container'      => false,
							'menu_class'     => 'footer-links',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( $cisf_about_url ); ?>"><?php echo esc_html( cisf_t( 'nav_what_is' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( $cisf_vis_url ); ?>"><?php echo esc_html( cisf_t( 'nav_vision' ) ); ?></a></li>
						<li><a href="<?php echo esc_url( $cisf_stat_url ); ?>"><?php echo esc_html( cisf_t( 'nav_statistics' ) ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div>
				<p class="footer-label"><?php echo esc_html( cisf_t( 'footer_resources' ) ); ?></p>
				<?php if ( has_nav_menu( 'footer_resources' ) ) : ?>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer_resources',
							'container'      => false,
							'menu_class'     => 'footer-links',
							'depth'          => 1,
						)
					);
					?>
				<?php else : ?>
					<ul class="footer-links">
						<li><a href="<?php echo cisf_cat_url( 'research' ); ?>"><?php echo esc_html( cisf_t( 'nav_research' ) ); ?></a></li>
						<li><a href="<?php echo cisf_cat_url( 'publication' ); ?>"><?php echo esc_html( cisf_t( 'nav_publication' ) ); ?></a></li>
						<li><a href="<?php echo cisf_cat_url( 'article' ); ?>"><?php echo esc_html( cisf_t( 'nav_article' ) ); ?></a></li>
						<li><a href="<?php echo cisf_cat_url( 'webinar' ); ?>"><?php echo esc_html( cisf_t( 'nav_webinar' ) ); ?></a></li>
					</ul>
				<?php endif; ?>
			</div>

			<div>
				<p class="footer-label"><?php echo esc_html( cisf_t( 'footer_contact' ) ); ?></p>
				<ul class="footer-links footer-contact">
					<li>
						<a href="https://wa.me/<?php echo esc_attr( $cisf_wa ); ?>" target="_blank" rel="noopener noreferrer">
							<?php echo esc_html( $cisf_phone ); ?>
						</a>
					</li>
					<li>
						<a href="mailto:<?php echo esc_attr( $cisf_email ); ?>">
							<?php echo esc_html( $cisf_email ); ?>
						</a>
					</li>
				</ul>
				<div class="footer-socials">
					<a href="<?php echo esc_url( $cisf_ig ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
						<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
					</a>
					<a href="<?php echo esc_url( $cisf_yt ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
						<svg viewBox="0 0 24 24" fill="currentColor"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
					</a>
					<a href="<?php echo esc_url( $cisf_li ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
						<svg viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
					</a>
				</div>
			</div>
		</div>

		<div class="footer-bottom">
			<p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> CISF — Center of Islamic Social Finance. All rights reserved.</p>
			<button type="button" class="back-top" id="backToTop">
				<?php echo esc_html( cisf_t( 'footer_back_top' ) ); ?>
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m18 15-6-6-6 6"/></svg>
			</button>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
