<?php
/**
 * Template Name: CISF About Page
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$en = cisf_current_lang() === 'en';
?>
<main>
	<section class="page-hero">
		<div class="container">
			<nav class="page-hero__crumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
				<span>/</span>
				<span><?php echo esc_html( cisf_t( 'nav_about' ) ); ?></span>
			</nav>
			<h1><?php echo esc_html( $en ? 'What is Center of Islamic Social Finance?' : 'Apa itu Center of Islamic Social Finance?' ); ?></h1>
			<p class="page-hero__desc">
				<?php echo esc_html( $en ? 'A collaborative research center focused on Islamic social finance, data, community empowerment, and sustainable impact.' : 'Pusat kolaborasi riset, edukasi, data, dan pengembangan ekosistem keuangan sosial Islam untuk pembangunan berkelanjutan.' ); ?>
			</p>
		</div>
	</section>

	<section class="section">
		<div class="container about-split">
			<div>
				<span class="kicker">About CISF</span>
				<h2 class="section-title"><?php echo esc_html( $en ? 'Research, Data, Community, and Impact' : 'Riset, Data, Komunitas, dan Dampak' ); ?></h2>
				<p class="about-lead">
					Center of Islamic Social Finance (CISF) adalah pusat kolaborasi riset, edukasi, data, dan pengembangan ekosistem Islamic social finance yang berfokus pada zakat, wakaf, filantropi Islam, keuangan sosial, ekonomi syariah, dan pembangunan berkelanjutan.
				</p>
				<div class="about-actions">
					<a class="btn btn-primary" href="<?php echo cisf_cat_url( 'research' ); ?>"><?php echo esc_html( cisf_t( 'hero_cta_primary' ) ); ?></a>
					<a class="btn btn-outline" href="<?php echo cisf_cat_url( 'publication' ); ?>"><?php echo esc_html( cisf_t( 'hero_cta_secondary' ) ); ?></a>
				</div>
			</div>
			<div class="vision-panel">
				<span class="kicker kicker--gold">Center of Islamic Social Finance</span>
				<blockquote>
					Advancing Islamic social finance as a pathway toward inclusive, ethical, and sustainable development.
				</blockquote>
				<div class="vision-panel__tags">
					<span>Research</span><span>Data</span><span>Community</span><span>Impact</span>
				</div>
			</div>
		</div>
	</section>

	<section class="section section--soft">
		<div class="container">
			<div class="pillars-grid">
				<article class="pillar-card">
					<span class="badge" style="margin-bottom:1rem;">01</span>
					<h3>Research</h3>
					<p>Mengembangkan kajian akademik dalam zakat, wakaf, Islamic microfinance, halal ecosystem, dan keberlanjutan.</p>
				</article>
				<article class="pillar-card">
					<span class="badge" style="margin-bottom:1rem;">02</span>
					<h3>Data</h3>
					<p>Menguatkan inisiatif Islamic social finance melalui data, riset berbasis bukti, dan analisis kebijakan.</p>
				</article>
				<article class="pillar-card">
					<span class="badge" style="margin-bottom:1rem;">03</span>
					<h3>Community</h3>
					<p>Mendukung proyek berbasis komunitas, pemberdayaan UMKM, sertifikasi halal, mentoring, dan pelatihan.</p>
				</article>
				<article class="pillar-card">
					<span class="badge" style="margin-bottom:1rem;">04</span>
					<h3>Impact</h3>
					<p>Menghubungkan pengetahuan akademik dengan solusi nyata untuk keadilan sosial, ekonomi, dan pembangunan berkelanjutan.</p>
				</article>
			</div>
		</div>
	</section>

	<section class="section">
		<div class="container article-layout">
			<article class="entry-content">
				<p>CISF hadir sebagai ruang kolaboratif untuk memperkuat pengembangan Islamic social finance melalui pendekatan akademik, data-driven, dan berbasis dampak sosial. Fokus CISF tidak hanya berada pada pengembangan teori, tetapi juga pada penguatan praktik dan ekosistem melalui riset, publikasi, webinar, pelatihan, dan program kolaboratif lintas pemangku kepentingan.</p>

				<h2><?php echo esc_html( $en ? 'Our Focus' : 'Fokus Kami' ); ?></h2>
				<p>CISF menaruh perhatian pada isu-isu strategis seperti tata kelola zakat, pengembangan wakaf produktif, Islamic social entrepreneurship, pemberdayaan ekonomi umat, sertifikasi halal, keuangan inklusif, transformasi digital, dan integrasi Islamic social finance dengan agenda Sustainable Development Goals (SDGs).</p>

				<h2><?php echo esc_html( $en ? 'Our Approach' : 'Pendekatan Kami' ); ?></h2>
				<p>Pendekatan CISF menggabungkan kekuatan riset akademik, analisis data, kolaborasi lintas institusi, dan program berbasis komunitas sehingga menghasilkan pengetahuan yang relevan secara ilmiah sekaligus bermanfaat bagi pengambilan keputusan dan inovasi kelembagaan.</p>

				<h2><?php echo esc_html( $en ? 'Our Commitment' : 'Komitmen Kami' ); ?></h2>
				<p>CISF berkomitmen menjadi pusat pengetahuan dan kolaborasi yang mendorong Islamic social finance sebagai instrumen penting dalam membangun masyarakat yang lebih adil, inklusif, berdaya, dan berkelanjutan.</p>
			</article>
		</div>
	</section>
</main>
<?php
get_footer();
