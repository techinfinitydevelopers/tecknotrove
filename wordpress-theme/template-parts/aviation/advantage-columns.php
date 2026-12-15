<?php
/** Advantage, layout "columns": 8 photo columns side by side; the active one widens to show title, tagline and text.
 *  Hover / focus / click opens a column (it stays open when the pointer leaves). Mobile: stacked rows. @var array $v @var array $items */
?>
<section class="bg-[var(--av-bg-soft)] py-16 sm:py-20 lg:flex lg:min-h-svh lg:flex-col lg:justify-center lg:py-12">
	<div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-12" data-anim="left">
			<div>
				<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
				<h2 class="tt-av-h2 mt-3 text-balance text-[2rem] text-[var(--av-ink)] sm:text-[2.5rem] lg:text-[2.8rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2>
			</div>
			<?php if ( ! empty( $v['intro'] ) ) : ?><p class="max-w-sm text-[16px] leading-relaxed text-[var(--av-ink-dim)] lg:pb-1 lg:text-right"><?php echo esc_html( $v['intro'] ); ?></p><?php endif; ?>
		</div>
		<div data-av-cols class="tt-av-cols mt-8">
			<?php foreach ( $items as $i => $it ) : ?>
				<button type="button" data-av-col aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>" class="tt-av-col<?php echo 0 === $i ? ' is-on' : ''; ?>">
					<?php if ( ! empty( $it['image'] ) ) : ?><img src="<?php echo esc_url( $it['image'] ); ?>" alt="" loading="lazy" class="tt-av-col-img" /><?php endif; ?>
					<span class="tt-av-col-shade" aria-hidden="true"></span>
					<span class="tt-av-col-n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<span class="tt-av-col-v" aria-hidden="true"><?php echo esc_html( $it['title'] ); ?></span>
					<span class="tt-av-col-body">
						<span class="tt-av-col-ic"><?php tecknotrove_the_icon( $it['icon'] ?: 'Cube', 18 ); ?></span>
						<?php if ( ! empty( $it['tagline'] ) ) : ?><span class="mt-4 block text-[13px] font-semibold uppercase tracking-[0.14em] text-[#8fd3f7]"><?php echo esc_html( $it['tagline'] ); ?></span><?php endif; ?>
						<span class="mt-2 block text-[1.6rem] font-bold leading-tight tracking-[-0.01em] sm:text-[2rem]"><?php echo esc_html( $it['title'] ); ?></span>
						<?php if ( ! empty( $it['desc'] ) ) : ?><span class="mt-2.5 block max-w-md text-[15px] leading-relaxed text-white/80"><?php echo esc_html( $it['desc'] ); ?></span><?php endif; ?>
					</span>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
