<?php
/**
 * Lightweight bilingual ID/EN helper for CISF theme.
 * Works out-of-the-box without external plugins (and remains compatible
 * with Polylang / WPML if installed later).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function cisf_current_lang(): string {
	static $lang = null;
	if ( $lang !== null ) {
		return $lang;
	}

	if ( isset( $_GET['lang'] ) ) {
		$requested = strtolower( sanitize_text_field( wp_unslash( $_GET['lang'] ) ) );
		if ( in_array( $requested, array( 'id', 'en' ), true ) ) {
			$lang = $requested;
			if ( ! headers_sent() ) {
				setcookie( 'cisf_lang', $requested, time() + YEAR_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN, is_ssl(), true );
			}
			return $lang;
		}
	}

	if ( isset( $_COOKIE['cisf_lang'] ) ) {
		$cookie_lang = strtolower( sanitize_text_field( wp_unslash( $_COOKIE['cisf_lang'] ) ) );
		if ( in_array( $cookie_lang, array( 'id', 'en' ), true ) ) {
			$lang = $cookie_lang;
			return $lang;
		}
	}

	$wp_locale = determine_locale();
	$lang      = ( strpos( $wp_locale, 'en' ) === 0 ) ? 'en' : 'id';
	return $lang;
}

function cisf_lang_url( string $target_lang ): string {
	$target_lang = ( $target_lang === 'en' ) ? 'en' : 'id';
	return esc_url( add_query_arg( 'lang', $target_lang ) );
}

function cisf_t( string $key ): string {
	$lang = cisf_current_lang();

	static $dict = array(
		'id' => array(
			'site_tagline'          => 'Center of Islamic Social Finance',
			'top_location'          => 'Surabaya, Jawa Timur, Indonesia',
			'nav_home'              => 'Beranda',
			'nav_about'             => 'Tentang Kami',
			'nav_what_is'           => 'Apa itu CISF?',
			'nav_vision'            => 'Visi & Misi',
			'nav_resources'         => 'Sumber Daya',
			'nav_research'          => 'Penelitian',
			'nav_publication'       => 'Publikasi',
			'nav_article'           => 'Artikel',
			'nav_webinar'           => 'Seri Webinar',
			'nav_statistics'        => 'Statistik',
			'nav_cta'               => 'Hubungi Kami',
			'search_placeholder'    => 'Cari publikasi, riset, atau artikel...',
			'search_btn'            => 'Cari',
			'hero_badge'            => 'Pusat Riset Keuangan Sosial Islam',
			'hero_cta_primary'      => 'Jelajahi Penelitian',
			'hero_cta_secondary'    => 'Lihat Publikasi',
			'slide1_title'          => 'Center of Islamic Social Finance',
			'slide1_sub'            => 'Memajukan dampak sosial berkelanjutan melalui riset berbasis bukti, kebijakan, pendampingan, dan proyek berbasis komunitas.',
			'slide2_title'          => 'Penelitian & Dampak Nyata',
			'slide2_sub'            => 'Ratusan publikasi dan kajian inovatif mengenai Wakaf, Zakat, Keuangan Mikro Syariah, dan Ekosistem Halal.',
			'slide3_title'          => 'Pemberdayaan Masyarakat',
			'slide3_sub'            => 'Mendorong inklusi dan pemerataan ekonomi melalui pendampingan UMKM, sertifikasi halal, serta pelatihan keuangan.',
			'stat_publications'     => 'Publikasi Ilmiah',
			'stat_research'         => 'Program Riset Aktif',
			'stat_articles'         => 'Artikel & Opini',
			'stat_zakat_potential'  => 'Potensi Zakat Nasional',
			'about_kicker'          => 'Tentang CISF',
			'about_heading'         => 'Mendorong Keuangan Sosial Islam untuk Pembangunan Berkelanjutan',
			'about_lead'            => 'CISF adalah jaringan kolaboratif peneliti, akademisi, dan praktisi yang berdedikasi memajukan keuangan sosial Islam—zakat, wakaf, infak, dan ekosistem halal—guna menjawab tantangan sosial dan ekonomi secara nyata.',
			'about_more'            => 'Pelajari Lebih Lanjut',
			'vision_more'           => 'Lihat Visi & Misi',
			'vision_kicker'         => 'Mandat & Visi',
			'vision_quote'          => 'Menjadi pusat unggulan penelitian, inovasi, dan inisiatif berbasis komunitas di bidang keuangan sosial Islam yang mendorong inklusi keuangan, pembangunan berkelanjutan, dan keadilan sosial.',
			'pillars_kicker'        => 'Fokus & Aktivitas',
			'pillars_title'         => 'Empat Pilar Gerakan CISF',
			'pillar_1_title'        => 'Penelitian',
			'pillar_1_desc'         => 'Berbagai penelitian kebijakan ekonomi dan keuangan syariah, baik secara mandiri maupun kolaborasi lintas kampus dan lembaga.',
			'pillar_2_title'        => 'Wacana Publik',
			'pillar_2_desc'         => 'Aktif terlibat dalam diskursus kebijakan publik melalui artikel opini, wawancara media, talkshow, dan edukasi digital.',
			'pillar_3_title'        => 'Publikasi',
			'pillar_3_desc'         => 'Diseminasi hasil kajian akademik, jurnal internasional bereputasi, policy brief, dan laporan riset untuk masyarakat luas.',
			'pillar_4_title'        => 'Pelatihan',
			'pillar_4_desc'         => 'Menyelenggarakan coaching riset, sertifikasi, dan pelatihan analisis kebijakan bagi mahasiswa, NGO, dan praktisi.',
			'pub_kicker'            => 'Sorotan Publikasi',
			'pub_title'             => 'Publikasi Terbaru',
			'pub_all'               => 'Semua Publikasi',
			'res_kicker'            => 'Riset Kolaboratif',
			'res_title'             => 'Program Penelitian',
			'res_all'               => 'Semua Penelitian',
			'art_kicker'            => 'Wacana & Berita',
			'art_title'             => 'Artikel Terbaru',
			'art_all'               => 'Semua Artikel',
			'read_more'             => 'Baca selengkapnya',
			'data_kicker'           => 'Dashboard Data',
			'data_title'            => 'Statistik Keuangan Sosial Islam',
			'data_desc'             => 'Eksplorasi visual data potensi vs realisasi zakat nasional, aset wakaf produktif, pangsa pasar perbankan syariah, hingga indeks literasi keuangan umat.',
			'data_cta'              => 'Buka Dashboard Statistik',
			'webinar_kicker'        => 'Seri Webinar & Podcast',
			'webinar_title'         => 'Diskursus & Edukasi Video',
			'webinar_all'           => 'Kunjungi YouTube CISF',
			'ig_kicker'             => 'Media Sosial',
			'ig_title'              => 'Sorotan Instagram',
			'ig_follow'             => 'Ikuti @cisf.indonesia',
			'partners_kicker'       => 'Jejaring & Kolaborasi',
			'partners_title'        => 'Mitra & Pendukung Riset',
			'cta_kicker'            => 'Kolaborasi Bersama',
			'cta_title'             => 'Mari Wujudkan Dampak Sosial yang Terukur dan Berkelanjutan',
			'cta_desc'              => 'Terbuka untuk kerja sama penelitian, pendampingan kelembagaan zakat & wakaf, pelatihan, serta publikasi ilmiah.',
			'cta_btn'               => 'Hubungi Tim CISF',
			'footer_office'         => 'Kantor',
			'footer_contact'        => 'Kontak',
			'footer_nav'            => 'Navigasi',
			'footer_resources'      => 'Sumber Daya',
			'footer_back_top'       => 'Kembali ke Atas',
			'archive_found'         => 'tulisan ditemukan',
			'archive_empty'         => 'Belum ada konten yang sesuai dengan filter.',
			'filter_keyword'        => 'Kata kunci judul atau topik...',
			'filter_all_years'      => 'Semua Tahun',
			'filter_apply'          => 'Terapkan',
			'filter_reset'          => 'Reset',
			'search_results'        => 'Hasil Pencarian untuk',
			'search_no_results'     => 'Tidak ditemukan hasil untuk',
			'back_home'             => 'Kembali ke Beranda',
			'related_posts'         => 'Tulisan Terkait',
			'min_read'              => 'menit baca',
			'share_label'           => 'Bagikan',
		),
		'en' => array(
			'site_tagline'          => 'Center of Islamic Social Finance',
			'top_location'          => 'Surabaya, East Java, Indonesia',
			'nav_home'              => 'Home',
			'nav_about'             => 'About Us',
			'nav_what_is'           => 'What is CISF?',
			'nav_vision'            => 'Vision & Mission',
			'nav_resources'         => 'Resources',
			'nav_research'          => 'Research',
			'nav_publication'       => 'Publication',
			'nav_article'           => 'Article',
			'nav_webinar'           => 'Webinar Series',
			'nav_statistics'        => 'Statistics',
			'nav_cta'               => 'Contact Us',
			'search_placeholder'    => 'Search publications, research, articles...',
			'search_btn'            => 'Search',
			'hero_badge'            => 'Islamic Social Finance Research Center',
			'hero_cta_primary'      => 'Explore Research',
			'hero_cta_secondary'    => 'View Publications',
			'slide1_title'          => 'Center of Islamic Social Finance',
			'slide1_sub'            => 'Advancing sustainable social impact through evidence-based research, policy insight, mentoring, and community-driven projects.',
			'slide2_title'          => 'Research & Real Impact',
			'slide2_sub'            => 'Extensive peer-reviewed publications and innovative studies on Waqf, Zakat, Islamic Microfinance, and the Halal Ecosystem.',
			'slide3_title'          => 'Community Empowerment',
			'slide3_sub'            => 'Driving inclusive economic growth through MSME mentoring, halal certification, and financial capacity building.',
			'stat_publications'     => 'Scientific Publications',
			'stat_research'         => 'Active Research Programs',
			'stat_articles'         => 'Articles & Insights',
			'stat_zakat_potential'  => 'National Zakat Potential',
			'about_kicker'          => 'About CISF',
			'about_heading'         => 'Advancing Islamic Social Finance for Sustainable Development',
			'about_lead'            => 'CISF is a collaborative network of researchers, academics, and practitioners dedicated to advancing Islamic social finance—zakat, waqf, infaq, and the halal ecosystem—to address pressing social and economic challenges.',
			'about_more'            => 'Learn More',
			'vision_more'           => 'Vision & Mission',
			'vision_kicker'         => 'Mandate & Vision',
			'vision_quote'          => 'To become a leading hub for research, innovation, and community-driven initiatives in Islamic social finance, fostering financial inclusion, sustainable development, and social justice.',
			'pillars_kicker'        => 'Focus & Activities',
			'pillars_title'         => 'Four Core Pillars of CISF',
			'pillar_1_title'        => 'Research',
			'pillar_1_desc'         => 'Economic and Islamic finance policy research conducted independently and in collaboration with leading institutions.',
			'pillar_2_title'        => 'Public Discourse',
			'pillar_2_desc'         => 'Actively contributing to public policy discourse through op-eds, media interviews, talk shows, and digital outreach.',
			'pillar_3_title'        => 'Publication',
			'pillar_3_desc'         => 'Disseminating academic studies, indexed journal articles, policy briefs, and research reports for wider society.',
			'pillar_4_title'        => 'Training',
			'pillar_4_desc'         => 'Delivering research coaching, mentoring, and policy analysis training for students, NGOs, and practitioners.',
			'pub_kicker'            => 'Publication Spotlights',
			'pub_title'             => 'Latest Publications',
			'pub_all'               => 'All Publications',
			'res_kicker'            => 'Collaborative Research',
			'res_title'             => 'Research Programs',
			'res_all'               => 'All Research',
			'art_kicker'            => 'News & Insights',
			'art_title'             => 'Latest Articles',
			'art_all'               => 'All Articles',
			'read_more'             => 'Read more',
			'data_kicker'           => 'Data Dashboard',
			'data_title'            => 'Islamic Social Finance Statistics',
			'data_desc'             => 'Interactive visual data covering national zakat potential vs realization, productive waqf assets, Islamic banking share, and financial literacy index.',
			'data_cta'              => 'Open Statistics Dashboard',
			'webinar_kicker'        => 'Webinar Series & Podcast',
			'webinar_title'         => 'Video Discourse & Learning',
			'webinar_all'           => 'Visit CISF YouTube',
			'ig_kicker'             => 'Social Media',
			'ig_title'              => 'Instagram Highlights',
			'ig_follow'             => 'Follow @cisf.indonesia',
			'partners_kicker'       => 'Network & Collaboration',
			'partners_title'        => 'Research Partners & Collaborators',
			'cta_kicker'            => 'Collaborate With Us',
			'cta_title'             => 'Building Measurable and Sustainable Social Impact Together',
			'cta_desc'              => 'Open for joint research, zakat & waqf institutional advisory, capacity building, and academic publication partnerships.',
			'cta_btn'               => 'Contact CISF Team',
			'footer_office'         => 'Office',
			'footer_contact'        => 'Contact',
			'footer_nav'            => 'Navigation',
			'footer_resources'      => 'Resources',
			'footer_back_top'       => 'Back to Top',
			'archive_found'         => 'items found',
			'archive_empty'         => 'No content matches the selected filter.',
			'filter_keyword'        => 'Title or topic keyword...',
			'filter_all_years'      => 'All Years',
			'filter_apply'          => 'Apply',
			'filter_reset'          => 'Reset',
			'search_results'        => 'Search Results for',
			'search_no_results'     => 'No results found for',
			'back_home'             => 'Back to Home',
			'related_posts'         => 'Related Posts',
			'min_read'              => 'min read',
			'share_label'           => 'Share',
		),
	);

	return $dict[ $lang ][ $key ] ?? $dict['id'][ $key ] ?? $key;
}
