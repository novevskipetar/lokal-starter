<?php /* O nama: dva pasusa i fotografija iz opcije mp_story_img. */ ?>
<section class="band story" id="<?php echo esc_attr( mp_cfg( 'ids.story' ) ); ?>">
<div class="wrap">
<div><h2><?php mp_e( 'story_t' ); ?></h2><p><?php mp_e( 'story_p1' ); ?></p><p><?php mp_e( 'story_p2' ); ?></p></div>
<?php $mp_story = (int) get_option( 'mp_story_img' ); if ( $mp_story ) : ?>
<figure class="photo-frame"><?php echo wp_get_attachment_image( $mp_story, 'large', false, array( 'alt' => mp_t( 'story_alt' ), 'sizes' => '(max-width: 760px) 100vw, 45vw' ) ); ?></figure>
<?php endif; ?>
</div>
</section>
