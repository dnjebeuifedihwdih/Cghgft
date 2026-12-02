<?php
/**
 * Luxury RTL Comments Template
 *
 * @package Arka_Atelier
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="ff-comments-area ff-mt-lg">
	<?php if ( have_comments() ) : ?>
		<h2 class="ff-comments-title">
			دیدگاه‌ها (<?php echo esc_html( ff_to_persian_digits( get_comments_number() ) ); ?>)
		</h2>

		<ol class="ff-comment-list">
			<?php
			wp_list_comments(
				array(
					'style'       => 'ol',
					'short_ping'  => true,
					'avatar_size' => 48,
				)
			);
			?>
		</ol>

		<?php the_comments_navigation(); ?>
	<?php endif; ?>

	<?php
	if ( comments_open() ) {
		comment_form(
			array(
				'class_container'      => 'ff-card ff-card-pad ff-comment-respond',
				'title_reply'          => 'ثبت دیدگاه شما',
				'title_reply_before'   => '<h3 id="reply-title" class="ff-reply-title">',
				'title_reply_after'    => '</h3>',
				'label_submit'         => 'ارسال دیدگاه',
				'class_submit'         => 'ff-btn ff-btn-primary',
				'comment_notes_before' => '<p class="ff-meta-line">نشانی ایمیل شما منتشر نخواهد شد.</p>',
			)
		);
	}
	?>
</section>
