<?php
/**
 * Fallback template.
 *
 * @package Stylist
 */

get_header();
?>
<div class="shell py-16 lg:py-24">
	<?php if ( have_posts() ) : ?>
		<div class="mx-auto max-w-3xl space-y-16">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<h1 class="serif-title"><?php the_title(); ?></h1>
					<div class="prose-stylist mt-6 space-y-4 text-[15px] leading-[1.9] text-ink/70">
						<?php the_content(); ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p class="text-center text-ink/60">محتوایی برای نمایش پیدا نشد.</p>
	<?php endif; ?>
</div>
<?php
get_footer();
