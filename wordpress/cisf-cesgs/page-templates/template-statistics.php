<?php
/**
 * Template Name: CISF Statistics Dashboard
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
				<span><?php echo esc_html( cisf_t( 'nav_statistics' ) ); ?></span>
			</nav>
			<h1><?php echo esc_html( cisf_t( 'nav_statistics' ) ); ?></h1>
			<p class="page-hero__desc">
				<?php echo esc_html( $en ? 'Data and research findings of CISF in an interactive visual format — zakat, waqf, Islamic banking, and ummah welfare index.' : 'Data dan temuan riset CISF dalam format visual interaktif — zakat, wakaf, perbankan syariah, dan indeks kesejahteraan umat.' ); ?>
			</p>
			<div class="stats-tabs">
				<a class="stats-tab is-active" href="#zakat">Zakat Watch</a>
				<a class="stats-tab" href="#wakaf"><?php echo esc_html( $en ? 'Waqf & Infaq' : 'Wakaf & Infak' ); ?></a>
				<a class="stats-tab" href="#finance">Islamic Finance</a>
				<a class="stats-tab" href="#indeks"><?php echo esc_html( $en ? 'Ummah Index' : 'Indeks Umat' ); ?></a>
			</div>
		</div>
	</section>

	<!-- ZAKAT -->
	<section class="section" id="zakat">
		<div class="container">
			<span class="kicker">Zakat Watch</span>
			<h2 class="section-title"><?php echo esc_html( $en ? 'Potential vs Realization of National Zakat' : 'Potensi vs Realisasi Zakat Nasional' ); ?></h2>
			<p class="archive-count" style="margin-top:0.5rem;"><?php echo esc_html( $en ? 'Data Source: BAZNAS (2024)' : 'Sumber Data: Badan Amil Zakat Nasional (BAZNAS)' ); ?></p>

			<div class="kpi-grid">
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Zakat Potential' : 'Potensi Zakat' ); ?></p><p class="kpi-card__val">Rp 327 T</p><p class="kpi-card__sub">BAZNAS 2024</p></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Collected Realization' : 'Realisasi Terkumpul' ); ?></p><p class="kpi-card__val">Rp 33 T</p><p class="kpi-card__sub">10% <?php echo esc_html( $en ? 'of potential' : 'dari potensi' ); ?></p><span class="kpi-badge kpi-badge--warn">Gap 90%</span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Active Muzakki' : 'Muzakki Aktif' ); ?></p><p class="kpi-card__val">4.2 Jt</p><p class="kpi-card__sub"><?php echo esc_html( $en ? 'of 93M obliged' : 'dari 93 jt wajib zakat' ); ?></p><span class="kpi-badge kpi-badge--down"><?php echo esc_html( $en ? 'Low' : 'Rendah' ); ?></span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'YoY Growth' : 'Pertumbuhan YoY' ); ?></p><p class="kpi-card__val">+18.4%</p><p class="kpi-card__sub">2023–2024</p><span class="kpi-badge kpi-badge--up"><?php echo esc_html( $en ? 'Up' : 'Naik' ); ?></span></div>
			</div>

			<div class="chart-grid">
				<div class="chart-box"><h4><?php echo esc_html( $en ? 'Distribution by Sector' : 'Distribusi per Sektor' ); ?></h4><div class="chart-canvas-wrap"><canvas id="chartZakatPie"></canvas></div></div>
				<div class="chart-box"><h4><?php echo esc_html( $en ? 'Revenue Trend (Trillion Rp)' : 'Tren Penerimaan (Triliun Rp)' ); ?></h4><div class="chart-canvas-wrap"><canvas id="chartZakatBar"></canvas></div></div>
			</div>
		</div>
	</section>

	<!-- WAKAF -->
	<section class="section section--soft" id="wakaf">
		<div class="container">
			<span class="kicker"><?php echo esc_html( $en ? 'Waqf & Infaq' : 'Wakaf & Infak' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( $en ? 'Waqf Assets & Digital Infaq Trend' : 'Aset Wakaf & Tren Infak Digital' ); ?></h2>
			<p class="archive-count" style="margin-top:0.5rem;"><?php echo esc_html( $en ? 'Data Source: Indonesian Waqf Board (BWI)' : 'Sumber Data: Badan Wakaf Indonesia (BWI)' ); ?></p>

			<div class="kpi-grid">
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Land Waqf Assets' : 'Aset Wakaf Tanah' ); ?></p><p class="kpi-card__val">420 rb ha</p><p class="kpi-card__sub">500 rb <?php echo esc_html( $en ? 'locations' : 'lokasi' ); ?></p></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Cash Waqf Collected' : 'Wakaf Uang Terkumpul' ); ?></p><p class="kpi-card__val">Rp 1.4 T</p><p class="kpi-card__sub">&#9650; 15% YoY</p><span class="kpi-badge kpi-badge--up"><?php echo esc_html( $en ? 'Productive' : 'Produktif' ); ?></span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Digital Infaq/Month' : 'Infak Digital/Bulan' ); ?></p><p class="kpi-card__val">Rp 89 M</p><p class="kpi-card__sub">Online platforms</p><span class="kpi-badge kpi-badge--up">&#9650; 23%</span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Land Productivity' : 'Produktivitas Lahan' ); ?></p><p class="kpi-card__val">56%</p><p class="kpi-card__sub">44% <?php echo esc_html( $en ? 'need incubation' : 'butuh inkubasi' ); ?></p><span class="kpi-badge kpi-badge--warn"><?php echo esc_html( $en ? 'Needs Push' : 'Perlu Dorong' ); ?></span></div>
			</div>

			<div class="chart-grid">
				<div class="chart-box"><h4><?php echo esc_html( $en ? 'Waqf Land Status' : 'Status Lahan Wakaf' ); ?></h4><div class="chart-canvas-wrap"><canvas id="chartWakafPie"></canvas></div></div>
				<div class="chart-box"><h4><?php echo esc_html( $en ? 'Cash Waqf Trend (Trillion Rp)' : 'Tren Wakaf Uang (Triliun Rp)' ); ?></h4><div class="chart-canvas-wrap"><canvas id="chartWakafLine"></canvas></div></div>
			</div>
		</div>
	</section>

	<!-- ISLAMIC FINANCE -->
	<section class="section" id="finance">
		<div class="container">
			<span class="kicker">Islamic Finance</span>
			<h2 class="section-title"><?php echo esc_html( $en ? 'Indonesian Islamic Banking' : 'Perbankan Syariah Indonesia' ); ?></h2>
			<p class="archive-count" style="margin-top:0.5rem;"><?php echo esc_html( $en ? 'Data Source: Financial Services Authority (OJK)' : 'Sumber Data: Otoritas Jasa Keuangan (OJK)' ); ?></p>

			<div class="kpi-grid">
				<div class="kpi-card"><p class="kpi-card__label">Market Share</p><p class="kpi-card__val">7.03%</p><p class="kpi-card__sub">&lt; 10%</p><span class="kpi-badge kpi-badge--warn">Stagnan</span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Total Assets' : 'Total Aset' ); ?></p><p class="kpi-card__val">Rp 868 T</p><p class="kpi-card__sub">&#9650; 9.2% YoY</p><span class="kpi-badge kpi-badge--up"><?php echo esc_html( $en ? 'Growing' : 'Tumbuh' ); ?></span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Islamic Banks' : 'Jumlah Bank Syariah' ); ?></p><p class="kpi-card__val">13 BUS</p><p class="kpi-card__sub">+ 20 UUS</p></div>
				<div class="kpi-card"><p class="kpi-card__label">Murabahah</p><p class="kpi-card__val">48.3%</p><p class="kpi-card__sub"><?php echo esc_html( $en ? 'Contract dominance' : 'Dominasi akad' ); ?></p></div>
			</div>

			<div class="chart-grid">
				<div class="chart-box"><h4><?php echo esc_html( $en ? 'Banking Assets Trend (Trillion Rp)' : 'Tren Aset Bank Syariah (Triliun Rp)' ); ?></h4><div class="chart-canvas-wrap"><canvas id="chartFinanceLine"></canvas></div></div>
				<div class="chart-box"><h4><?php echo esc_html( $en ? 'Financing Composition' : 'Komposisi Pembiayaan' ); ?></h4><div class="chart-canvas-wrap"><canvas id="chartFinancingPie"></canvas></div></div>
			</div>
		</div>
	</section>

	<!-- INDEKS UMAT -->
	<section class="section section--soft" id="indeks">
		<div class="container">
			<span class="kicker"><?php echo esc_html( $en ? 'Ummah Index' : 'Indeks Umat' ); ?></span>
			<h2 class="section-title"><?php echo esc_html( $en ? 'Poverty & Financial Literacy' : 'Kemiskinan & Literasi Keuangan' ); ?></h2>
			<p class="archive-count" style="margin-top:0.5rem;"><?php echo esc_html( $en ? 'Data Source: Bank Indonesia (BI) & BPS' : 'Sumber Data: Bank Indonesia (BI) & Badan Pusat Statistik (BPS)' ); ?></p>

			<div class="kpi-grid">
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Poverty Rate' : 'Tingkat Kemiskinan' ); ?></p><p class="kpi-card__val">9.5%</p><p class="kpi-card__sub">Muslim population</p><span class="kpi-badge kpi-badge--down"><?php echo esc_html( $en ? 'Critical' : 'Kritis' ); ?></span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Islamic Fin. Literacy' : 'Literasi Keuangan Syariah' ); ?></p><p class="kpi-card__val">9.1%</p><p class="kpi-card__sub">OJK 2024</p><span class="kpi-badge kpi-badge--down"><?php echo esc_html( $en ? 'Low' : 'Rendah' ); ?></span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'General Fin. Literacy' : 'Literasi Keuangan Umum' ); ?></p><p class="kpi-card__val">49.6%</p><p class="kpi-card__sub">National</p><span class="kpi-badge kpi-badge--warn"><?php echo esc_html( $en ? 'Medium' : 'Sedang' ); ?></span></div>
				<div class="kpi-card"><p class="kpi-card__label"><?php echo esc_html( $en ? 'Pesantren HDI' : 'IPM Basis Pesantren' ); ?></p><p class="kpi-card__val">67.4</p><p class="kpi-card__sub">BPS</p><span class="kpi-badge kpi-badge--warn"><?php echo esc_html( $en ? 'Attention' : 'Perhatian' ); ?></span></div>
			</div>

			<div class="chart-box" style="max-width:560px;">
				<h4><?php echo esc_html( $en ? 'Literacy Comparison (%)' : 'Perbandingan Literasi (%)' ); ?></h4>
				<div class="chart-canvas-wrap"><canvas id="chartLiteracyBar"></canvas></div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
