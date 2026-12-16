<?php $c = mp_cfg( 'contact' ); ?>
<footer class="site-foot ak-foot">
<div class="foot-grid">
<div class="foot-brand">
<a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><svg width="34" height="34" aria-hidden="true"><use href="#lk-icon"/></svg><span><?php mp_e( 'brand' ); ?></span></a>
<p><?php mp_e( 'foot_p' ); ?></p>
</div>
<div>
<h2><?php mp_e( 'foot_nav' ); ?></h2>
<ul>
<?php foreach ( (array) mp_cfg( 'nav', array() ) as $mp_item ) : ?>
<li><a href="<?php echo esc_url( mp_nav_url( $mp_item[1] ) ); ?>"><?php mp_e( $mp_item[0] ); ?></a></li>
<?php endforeach; ?>
</ul>
</div>
<div>
<h2><?php mp_e( 'foot_parts' ); ?></h2>
<ul>
<?php
$ak_cats = taxonomy_exists( 'product_cat' ) ? get_terms( array( 'taxonomy' => 'product_cat', 'slug' => (array) mp_cfg( 'shop.categories' ), 'hide_empty' => false, 'orderby' => 'meta_value_num', 'meta_key' => 'order' ) ) : array();
foreach ( is_wp_error( $ak_cats ) ? array() : $ak_cats as $t ) :
	?>
<li><a href="<?php echo esc_url( get_term_link( $t ) ); ?>"><?php echo esc_html( mp_term_name( $t ) ); ?></a></li>
<?php endforeach; ?>
</ul>
</div>
<div>
<h2><?php mp_e( 'foot_contact' ); ?></h2>
<ul class="foot-contact">
<li><svg aria-hidden="true"><use href="#i-pin"/></svg><?php mp_e( 'c_place' ); ?></li>
<li><svg aria-hidden="true"><use href="#i-phone"/></svg><a href="tel:<?php echo esc_attr( $c['phone'] ); ?>"><?php echo esc_html( $c['phone_display'] ); ?></a></li>
<li><svg aria-hidden="true"><use href="#i-mail"/></svg><a href="mailto:<?php echo esc_attr( $c['email'] ); ?>"><?php echo esc_html( $c['email'] ); ?></a></li>
<li><svg aria-hidden="true"><use href="#i-clock"/></svg><?php mp_e( 'c_hours' ); ?></li>
</ul>
</div>
</div>
<div class="foot-bottom">
<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php mp_e( 'brand' ); ?></span>
<?php if ( mp_cfg( 'features.demo_notice' ) ) : ?><span><?php mp_e( 'demo' ); ?></span><?php endif; ?>
<?php if ( mp_cfg( 'credits' ) ) : ?><span class="credits"><?php mp_e( 'photos' ); ?> (<?php echo esc_html( mp_cfg( 'credits' ) ); ?>)</span><?php endif; ?>
</div>
</footer>
<div class="toast" id="mp-toast" role="status"><?php mp_e( 'added' ); ?></div>
<script>
(function(){var b=document.querySelector('.burger'),l=document.getElementById('ak-links');if(!b||!l)return;
b.addEventListener('click',function(){var o=b.getAttribute('aria-expanded')!=='true';b.setAttribute('aria-expanded',o);l.classList.toggle('open',o)});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&l.classList.contains('open')){l.classList.remove('open');b.setAttribute('aria-expanded','false');b.focus()}});})();
</script>
<?php wp_footer(); ?>
</body>
</html>
