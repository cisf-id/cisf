<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main>
		<section class="page-hero">
			<div class="container article-layout">
				<nav class="page-hero__crumb">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( cisf_t( 'nav_home' ) ); ?></a>
					<span>/</span>
					<span><?php the_title(); ?></span>
				</nav>
				<h1><?php the_title(); ?></h1>
			</div>
		</section>
		<section class="section">
			<div class="container article-layout">
				<article class="entry-content">
					<?php the_content(); ?>
				</article>
			</div>
		</section>
	</main>
<?php
endwhile;

get_footer();
