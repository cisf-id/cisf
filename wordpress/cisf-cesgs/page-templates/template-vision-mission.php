<?php
/**
 * Template Name: CISF Vision & Mission
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
$en = cisf_current_lang() === 'en';

$vision_text = $en
	? 'To become a leading hub for research, innovation, and community-driven initiatives in Islamic social finance, fostering financial inclusion, sustainable development, and social justice through the application of Islamic finance principles for the betterment of society.'
	: 'Menjadi pusat unggulan penelitian, inovasi, dan inisiatif berbasis komunitas di bidang keuangan sosial Islam, mendorong inklusi keuangan, pembangunan berkelanjutan, dan keadilan sosial melalui penerapan prinsip-prinsip keuangan Islam untuk kemaslahatan masyarakat.';

$missions = $en ? array(
	array( 'title' => 'Implement Community-Centric Projects', 'desc' => 'To collaborate with local communities, governments, and financial institutions to design and execute projects that leverage Islamic finance principles for social good.' ),
	array( 'title' => 'Support Sustainable Economic Development', 'desc' => 'Support initiatives that foster inclusive growth, reduce poverty, and advance social justice, in accordance with the ethical principles of Islamic finance.' ),
	array( 'title' => 'Encourage Collaboration and Engagement', 'desc' => 'To form partnerships with key stakeholders across various sectors, including academia, business, and civil society, to create a collective impact in the field of Islamic social finance.' ),
	array( 'title' => 'Advance Research and Knowledge', 'desc' => 'To produce rigorous, evidence-based research that informs policy, practice, and public understanding of Islamic social finance instruments such as Zakat, Waqf, and Sukuk.' ),
	array( 'title' => 'Empower Through Education and Training', 'desc' => 'To provide high-quality mentoring, training, and capacity-building programs for individuals, communities, and organizations engaged in or aspiring to participate in the Islamic social finance sector.' ),
) : array(
	array( 'title' => 'Melaksanakan Proyek Berbasis Komunitas', 'desc' => 'Berkolaborasi dengan komunitas lokal, pemerintah, dan lembaga keuangan untuk merancang dan melaksanakan proyek yang memanfaatkan prinsip keuangan Islam bagi kebaikan sosial.' ),
	array( 'title' => 'Mendukung Pembangunan Ekonomi Berkelanjutan', 'desc' => 'Mendukung inisiatif yang mendorong pertumbuhan inklusif, pengentasan kemiskinan, dan keadilan sosial, sesuai dengan prinsip etika keuangan Islam.' ),
	array( 'title' => 'Mendorong Kolaborasi dan Keterlibatan', 'desc' => 'Membangun kemitraan dengan pemangku kepentingan utama di berbagai sektor, termasuk akademisi, bisnis, dan masyarakat sipil, untuk menciptakan dampak kolektif di bidang keuangan sosial Islam.' ),
	array( 'title' => 'Memajukan Penelitian dan Pengetahuan', 'desc' => 'Menghasilkan penelitian berbasis bukti yang kuat untuk menginformasikan kebijakan, praktik, dan pemahaman publik tentang instrumen keuangan sosial Islam seperti Zakat, Wakaf, dan Sukuk.' ),
	array( 'title' => 'Memberdayakan Melalui Pendidikan dan Pelatihan', 'desc' => 'Menyediakan program pendampingan, pelatihan, dan pengembangan kapasitas berkualitas tinggi bagi individu, komunitas, dan organisasi yang terlibat atau ingin berpartisipasi di sektor keuangan sosial Islam.' ),
);
?>
<main>
	<section class="page-hero">
		<div class="container">
			<nav class="page-hero__crumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
				<span>/</span>
				<span><?php echo esc_html( cisf_t( 'nav_vision' ) ); ?></span>
			</nav>
			<h1><?php echo esc_html( cisf_t( 'nav_vision' ) ); ?></h1>
			<p class="page-hero__desc">Center of Islamic Social Finance</p>
		</div>
	</section>

	<section class="section">
		<div class="container article-layout">
			<div class="vision-panel" style="margin-bottom:3rem;">
				<span class="kicker kicker--gold"><?php echo esc_html( $en ? 'Vision' : 'Visi' ); ?></span>
				<blockquote>&ldquo;<?php echo esc_html( $vision_text ); ?>&rdquo;</blockquote>
			</div>

			<div class="section-header">
				<div>
					<span class="kicker"><?php echo esc_html( $en ? 'Mission' : 'Misi' ); ?></span>
					<h2 class="section-title"><?php echo esc_html( $en ? 'Strategic Mission Pillars' : 'Lima Misi Strategis' ); ?></h2>
				</div>
			</div>

			<div class="mission-list">
				<?php foreach ( $missions as $idx => $item ) : ?>
					<article class="mission-item">
						<div class="mission-item__num">0<?php echo esc_html( (string) ( $idx + 1 ) ); ?></div>
						<div>
							<h3><?php echo esc_html( $item['title'] ); ?></h3>
							<p><?php echo esc_html( $item['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
