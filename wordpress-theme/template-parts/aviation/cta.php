<?php
/** @var array $v  heading, body, image, cta1_label, cta1_url, cta2_label, cta2_url — blue band: text left, large parallax photo right */
$img = ! empty( $v['image'] ) ? $v['image'] : get_template_directory_uri() . '/assets/images/aviation/cargo-gallery-2.jpg';
?>
<section id="contact" class="overflow-hidden bg-[#16478e] text-white">
	<div class="mx-auto grid max-w-[1440px] grid-cols-1 lg:grid-cols-[1.1fr_1fr]">
		<div data-anim="left" class="px-5 py-20 sm:px-8 sm:py-24 lg:py-28 lg:pl-10 lg:pr-16">
			<p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[#8fd3f7]">Get in touch</p>
			<h2 data-hl class="tt-av-h2 tt-av-on-blue mt-4 text-balance text-[2.2rem] sm:text-[3rem] lg:text-[3.4rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2>
			<?php if ( ! empty( $v['body'] ) ) : ?><p class="mt-6 max-w-xl text-[17px] leading-relaxed text-white/80"><?php echo esc_html( $v['body'] ); ?></p><?php endif; ?>
			<div class="mt-10 flex flex-wrap items-center gap-3">
				<?php if ( ! empty( $v['cta1_label'] ) ) tecknotrove_the_button( $v['cta1_label'], [ 'href' => $v['cta1_url'] ?: '/contact/', 'variant' => 'light', 'sweep' => 'dark' ] ); ?>
				<?php if ( ! empty( $v['cta2_label'] ) ) tecknotrove_the_button( $v['cta2_label'], [ 'href' => $v['cta2_url'] ?: '#', 'variant' => 'outline-light', 'sweep' => 'dark' ] ); ?>
			</div>
		</div>
		<div class="relative min-h-[320px] overflow-hidden lg:min-h-full">
			<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy" data-px="0.12" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" />
		</div>
	</div>
</section>
