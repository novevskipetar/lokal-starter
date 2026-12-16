<?php /* O nama ukratko, sa dugmetom ka stranici /o-nama/. */ ?>
<section class="band story" id="<?php echo esc_attr( mp_cfg( 'ids.story' ) ); ?>">
<div class="wrap">
<div>
<p class="kicker"><?php mp_e( 'story_k' ); ?></p>
<h2><?php mp_e( 'story_t' ); ?></h2><p><?php mp_e( 'story_p1' ); ?></p><p><?php mp_e( 'story_p2' ); ?></p>
<?php if ( ! is_page( 'o-nama' ) ) : ?><div class="acts"><a class="btn ghost" href="<?php echo esc_url( mp_nav_url( '/o-nama/' ) ); ?>"><?php mp_e( 'story_more' ); ?></a></div><?php endif; ?>
</div>
<?php $mp_story = (int) get_option( 'mp_story_img' ); if ( $mp_story ) : ?>
<figure class="photo-frame"><?php echo wp_get_attachment_image( $mp_story, 'large', false, array( 'alt' => mp_t( 'story_alt' ), 'sizes' => '(max-width: 760px) 100vw, 45vw' ) ); ?></figure>
<?php endif; ?>
</div>
</section>
