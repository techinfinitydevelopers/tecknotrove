<?php
/** @var array $v  label, heading, intro, items[icon,title,tagline,desc,image] — one photo card per advantage */
$items = array_values( $v['items'] ?? [] );
?>
<section class="bg-[var(--av-bg-soft)] py-20 sm:py-28">
	<div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div class="grid grid-cols-1 gap-8 lg:grid-cols-[1.2fr_1fr] lg:items-end lg:gap-20">
			<div data-anim="left">
				<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
				<h2 data-hl class="tt-av-h2 mt-4 text-balance text-[2.2rem] text-[var(--av-ink)] sm:text-[3.2rem] lg:text-[3.6rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2>
			</div>
			<?php if ( ! empty( $v['intro'] ) ) : ?><p data-anim="right" class="text-[17px] leading-relaxed text-[var(--av-ink-dim)]"><?php echo esc_html( $v['intro'] ); ?></p><?php endif; ?>
		</div>
		<div data-stagger class="mt-14 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4 lg:gap-6">
			<?php foreach ( $items as $i => $it ) : ?>
				<article data-reveal class="tt-av-adv group flex flex-col overflow-hidden rounded-2xl bg-[var(--av-bg)] shadow-[0_1px_0_rgba(6,36,64,.06)] transition-shadow duration-300 hover:shadow-[0_24px_50px_-28px_rgba(6,36,64,.45)]">
					<div class="relative aspect-[4/3] overflow-hidden bg-[#062440]">
						<?php if ( ! empty( $it['image'] ) ) : ?><img src="<?php echo esc_url( $it['image'] ); ?>" alt="" loading="lazy" class="tt-av-adv-img h-full w-full object-cover" /><?php endif; ?>
						<span class="absolute left-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white text-[#16478e] shadow"><?php tecknotrove_the_icon( $it['icon'] ?: 'Cube', 19 ); ?></span>
						<span class="absolute bottom-3 right-4 text-[2.6rem] font-black leading-none text-white/90"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					</div>
					<div class="flex flex-1 flex-col p-6">
						<h3 class="text-[1.2rem] font-bold leading-snug text-[var(--av-ink)]"><?php echo esc_html( $it['title'] ); ?></h3>
						<?php if ( ! empty( $it['tagline'] ) ) : ?><p class="mt-1.5 text-[14px] font-semibold text-[var(--av-accent)]"><?php echo esc_html( $it['tagline'] ); ?></p><?php endif; ?>
						<?php if ( ! empty( $it['desc'] ) ) : ?><p class="mt-3 text-[15px] leading-relaxed text-[var(--av-ink-dim)]"><?php echo esc_html( $it['desc'] ); ?></p><?php endif; ?>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
