<?php
/**
 * Naslovna: sekcije redom iz site-config.php ('sections').
 * Svaka sekcija je parts/section-<ime>.php; child tema je menja svojim fajlom istog imena.
 */
get_header();
foreach ( (array) mp_cfg( 'sections', array() ) as $mp_section ) {
	get_template_part( 'parts/section', $mp_section );
}
get_footer();
