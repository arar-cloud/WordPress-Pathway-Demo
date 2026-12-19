<?php
/**
 * Main template for Swayashin Demo Theme.
 */

get_header();
?>
<main class="hero">
	<h1><?php bloginfo( 'name' ); ?></h1>
	<!-- Deliberately missing fetchpriority/preload for CWV Pathway demo. -->
	<img src="https://cdn.example-wp.test/hero.webp" alt="Demo hero banner" width="1200" height="630" />
</main>
<?php wp_footer(); ?>
</body>
</html>
