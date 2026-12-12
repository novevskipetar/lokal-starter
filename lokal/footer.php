<footer class="site-foot">
<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php mp_e( 'brand' ); ?></span>
<?php if ( mp_cfg( 'features.demo_notice' ) ) : ?><span><?php mp_e( 'demo' ); ?></span><?php endif; ?>
<?php if ( mp_cfg( 'credits' ) ) : ?><span class="credits"><?php mp_e( 'photos' ); ?> (<?php echo esc_html( mp_cfg( 'credits' ) ); ?>)</span><?php endif; ?>
</footer>
<div class="toast" id="mp-toast" role="status"><?php mp_e( 'added' ); ?></div>
<?php wp_footer(); ?>
</body>
</html>
