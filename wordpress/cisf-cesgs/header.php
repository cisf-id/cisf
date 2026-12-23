<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cisf_lang      = cisf_current_lang();
$cisf_email     = cisf_opt( 'cisf_email', 'cs@cisf.or.id' );
$cisf_phone     = cisf_opt( 'cisf_phone', '+62 856-4129-6090' );
$cisf_wa        = preg_replace( '/\D+/', '', cisf_opt( 'cisf_whatsapp', '6285641296090' ) );
$cisf_ig        = cisf_opt( 'cisf_instagram', 'https://www.instagram.com/cisf.indonesia' );
$cisf_yt        = cisf_opt( 'cisf_youtube', 'https://www.youtube.com/@CenterofIslamicSocialFinance' );
$cisf_li        = cisf_opt( 'cisf_linkedin', 'https://www.linkedin.com/company/center-of-islamic-social-finance' );
$cisf_about_url = cisf_page_url( 'page-templates/template-about.php', 'about-cisf' );
$cisf_vis_url   = cisf_page_url( 'page-templates/template-vision-mission.php', 'vision-mission' );
$cisf_stat_url  = cisf_page_url( 'page-templates/template-statistics.php', 'statistics' );
?>
<!doctype html>
<html lang="<?php echo esc_attr( $cisf_lang === 'en' ? 'en' : 'id' ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0B2545">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Top Institutional Utility Bar (CESGS UNAIR style) -->
<div class="utility-bar">
	<div class="container utility-bar__inner">
		<div class="utility-bar__left">
			<span class="utility-item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 21s-6-5.3-6-10a6 6 0 1 1 12 0c0 4.7-6 10-6 10z"/><circle cx="12" cy="11" r="2.2"/></svg>
				<?php echo esc_html( cisf_t( 'top_location' ) ); ?>
			</span>
			<a class="utility-item" href="mailto:<?php echo esc_attr( $cisf_email ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
				<?php echo esc_html( $cisf_email ); ?>
			</a>
		</div>
		<div class="utility-bar__right">
			<div class="utility-socials" aria-label="Social links">
				<a href="<?php echo esc_url( $cisf_ig ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram">IG</a>
				<a href="<?php echo esc_url( $cisf_yt ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube">YT</a>
				<a href="<?php echo esc_url( $cisf_li ); ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">IN</a>
			</div>
			<div class="lang-switch" role="group" aria-label="Language switcher">
				<a href="<?php echo cisf_lang_url( 'id' ); ?>" class="<?php echo $cisf_lang === 'id' ? 'is-active' : ''; ?>">ID</a>
				<span>/</span>
				<a href="<?php echo cisf_lang_url( 'en' ); ?>" class="<?php echo $cisf_lang === 'en' ? 'is-active' : ''; ?>">EN</a>
			</div>
		</div>
	</div>
</div>

<!-- Main Sticky Header -->
<header class="site-header" id="siteHeader">
	<div class="container site-header__inner">
		<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<span class="brand__custom-logo"><?php the_custom_logo(); ?></span>
			<?php else : ?>
				<img class="brand__logo" src="<?php echo cisf_asset( 'img/logo_cisf.png' ); ?>" alt="CISF Logo" width="44" height="44">
			<?php endif; ?>
			<span class="brand__text">
				<span class="brand__title">CISF</span>
				<span class="brand__sub"><?php echo esc_html( cisf_t( 'site_tagline' ) ); ?></span>
			</span>
		</a>

		<nav class="main-nav" aria-label="Primary navigation">
			<?php if ( has_nav_menu( 'primary' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav-list',
						'depth'          => 2,
					)
				);
				?>
			<?php else : ?>
				<ul class="nav-list">
					<li class="<?php echo is_front_page() ? 'is-active' : ''; ?>">
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
					</li>
					<li class="has-dropdown">
						<button type="button" class="nav-dropdown-btn" aria-expanded="false">
							<?php echo esc_html( cisf_t( 'nav_about' ) ); ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
						</button>
						<ul class="nav-dropdown">
							<li><a href="<?php echo esc_url( $cisf_about_url ); ?>"><?php echo esc_html( cisf_t( 'nav_what_is' ) ); ?></a></li>
							<li><a href="<?php echo esc_url( $cisf_vis_url ); ?>"><?php echo esc_html( cisf_t( 'nav_vision' ) ); ?></a></li>
						</ul>
					</li>
					<li class="has-dropdown">
						<button type="button" class="nav-dropdown-btn" aria-expanded="false">
							<?php echo esc_html( cisf_t( 'nav_resources' ) ); ?>
							<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
						</button>
						<ul class="nav-dropdown">
							<li><a href="<?php echo cisf_cat_url( 'research' ); ?>"><?php echo esc_html( cisf_t( 'nav_research' ) ); ?></a></li>
							<li><a href="<?php echo cisf_cat_url( 'publication' ); ?>"><?php echo esc_html( cisf_t( 'nav_publication' ) ); ?></a></li>
							<li><a href="<?php echo cisf_cat_url( 'article' ); ?>"><?php echo esc_html( cisf_t( 'nav_article' ) ); ?></a></li>
							<li><a href="<?php echo cisf_cat_url( 'webinar' ); ?>"><?php echo esc_html( cisf_t( 'nav_webinar' ) ); ?></a></li>
						</ul>
					</li>
					<li>
						<a href="<?php echo esc_url( $cisf_stat_url ); ?>"><?php echo esc_html( cisf_t( 'nav_statistics' ) ); ?></a>
					</li>
				</ul>
			<?php endif; ?>
		</nav>

		<div class="header-actions">
			<button type="button" class="icon-btn" id="searchToggle" aria-label="<?php echo esc_attr( cisf_t( 'search_btn' ) ); ?>">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
			</button>
			<a class="btn btn-primary btn-sm header-cta" href="https://wa.me/<?php echo esc_attr( $cisf_wa ); ?>" target="_blank" rel="noopener noreferrer">
				<?php echo esc_html( cisf_t( 'nav_cta' ) ); ?>
			</a>
			<button type="button" class="hamburger" id="mobileMenuToggle" aria-label="Toggle menu" aria-expanded="false">
				<span></span><span></span><span></span>
			</button>
		</div>
	</div>

	<!-- Expandable Search Panel -->
	<div class="search-panel" id="searchPanel" hidden>
		<div class="container">
			<form role="search" method="get" class="search-panel__form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( cisf_t( 'search_placeholder' ) ); ?>" autocomplete="off">
				<button type="submit" class="btn btn-primary"><?php echo esc_html( cisf_t( 'search_btn' ) ); ?></button>
			</form>
		</div>
	</div>

	<!-- Mobile Navigation Drawer -->
	<div class="mobile-drawer" id="mobileDrawer" hidden>
		<div class="container mobile-drawer__inner">
			<form role="search" method="get" class="mobile-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
				<input type="search" name="s" placeholder="<?php echo esc_attr( cisf_t( 'search_placeholder' ) ); ?>">
				<button type="submit"><?php echo esc_html( cisf_t( 'search_btn' ) ); ?></button>
			</form>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
			<a href="<?php echo esc_url( $cisf_about_url ); ?>"><?php echo esc_html( cisf_t( 'nav_what_is' ) ); ?></a>
			<a href="<?php echo esc_url( $cisf_vis_url ); ?>"><?php echo esc_html( cisf_t( 'nav_vision' ) ); ?></a>
			<a href="<?php echo cisf_cat_url( 'research' ); ?>"><?php echo esc_html( cisf_t( 'nav_research' ) ); ?></a>
			<a href="<?php echo cisf_cat_url( 'publication' ); ?>"><?php echo esc_html( cisf_t( 'nav_publication' ) ); ?></a>
			<a href="<?php echo cisf_cat_url( 'article' ); ?>"><?php echo esc_html( cisf_t( 'nav_article' ) ); ?></a>
			<a href="<?php echo cisf_cat_url( 'webinar' ); ?>"><?php echo esc_html( cisf_t( 'nav_webinar' ) ); ?></a>
			<a href="<?php echo esc_url( $cisf_stat_url ); ?>"><?php echo esc_html( cisf_t( 'nav_statistics' ) ); ?></a>
			<div class="mobile-drawer__footer">
				<div class="lang-switch lang-switch--light">
					<a href="<?php echo cisf_lang_url( 'id' ); ?>" class="<?php echo $cisf_lang === 'id' ? 'is-active' : ''; ?>">ID</a>
					<span>/</span>
					<a href="<?php echo cisf_lang_url( 'en' ); ?>" class="<?php echo $cisf_lang === 'en' ? 'is-active' : ''; ?>">EN</a>
				</div>
				<a class="btn btn-primary btn-sm" href="https://wa.me/<?php echo esc_attr( $cisf_wa ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( cisf_t( 'nav_cta' ) ); ?></a>
			</div>
		</div>
	</div>
</header>
