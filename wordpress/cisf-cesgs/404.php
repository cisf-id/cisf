<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
?>
<main>
	<section class="section" style="padding:6rem 0;text-align:center;">
		<div class="container" style="max-width:600px;">
			<p style="font-size:4.5rem;font-weight:800;color:var(--cisf-emerald);line-height:1;margin:0 0 1rem;">404</p>
			<h1 style="font-size:1.75rem;margin-bottom:0.85rem;">
				<?php echo esc_html( cisf_current_lang() === 'en' ? 'Page Not Found' : 'Halaman Tidak Ditemukan' ); ?>
			</h1>
			<p style="color:var(--cisf-muted);margin-bottom:2rem;">
				<?php echo esc_html( cisf_current_lang() === 'en' ? 'The page you requested could not be found or has been moved.' : 'Halaman yang Anda cari tidak ditemukan atau telah dipindahkan.' ); ?>
			</p>
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'back_home' ) ); ?></a>
		</div>
	</section>
</main>
<?php
get_footer();
