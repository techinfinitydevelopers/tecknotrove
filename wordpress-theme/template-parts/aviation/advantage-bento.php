<?php
/** Advantage, layout "bento": 8 photo tiles in a 4 x 3 grid (one 2x2, one 2x1, six 1x1), one screen.
 *  Title always shown; tagline + text slide up on hover / focus. @var array $v @var array $items */
$span = [ 0 => 'lg:col-span-2 lg:row-span-2', 5 => 'lg:col-span-2' ];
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
		<div data-stagger class="mt-8 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:h-[min(66svh,640px)] lg:grid-cols-4 lg:grid-rows-3">
			<?php foreach ( $items as $i => $it ) : $big = 0 === $i; ?>
				<article tabindex="0" data-reveal class="tt-av-bento group relative min-h-[240px] overflow-hidden rounded-2xl bg-[#062440] text-white outline-none lg:min-h-0 <?php echo esc_attr( $span[ $i ] ?? '' ); ?>">
					<?php if ( ! empty( $it['image'] ) ) : ?><img src="<?php echo esc_url( $it['image'] ); ?>" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 ease-[cubic-bezier(.2,.7,.2,1)] group-hover:scale-[1.06] group-focus-visible:scale-[1.06]" /><?php endif; ?>
					<span class="absolute inset-0 bg-[linear-gradient(180deg,rgba(6,36,64,.05)_30%,rgba(6,36,64,.88))] transition-colors duration-500 group-hover:bg-[#062440]/70 group-focus-visible:bg-[#062440]/70" aria-hidden="true"></span>
					<span class="absolute left-4 top-4 flex h-9 w-9 items-center justify-center rounded-full bg-white/90 text-[#16478e]"><?php tecknotrove_the_icon( $it['icon'] ?: 'Cube', 17 ); ?></span>
					<span class="absolute right-4 top-4 text-[13px] font-semibold tabular-nums text-white/80"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
					<div class="absolute inset-x-0 bottom-0 p-5 <?php echo $big ? 'sm:p-7' : ''; ?>">
						<h3 class="<?php echo $big ? 'text-[1.6rem] sm:text-[2rem]' : 'text-[1.08rem]'; ?> font-bold leading-tight tracking-[-0.01em]"><?php echo esc_html( $it['title'] ); ?></h3>
						<div class="tt-av-bento-more grid grid-rows-[0fr] transition-[grid-template-rows] duration-500 ease-[cubic-bezier(.2,.7,.2,1)] group-hover:grid-rows-[1fr] group-focus-visible:grid-rows-[1fr]">
							<div class="overflow-hidden">
								<?php if ( ! empty( $it['tagline'] ) ) : ?><p class="mt-2 text-[13px] font-semibold text-[#8fd3f7]"><?php echo esc_html( $it['tagline'] ); ?></p><?php endif; ?>
								<?php if ( ! empty( $it['desc'] ) ) : ?><p class="mt-1.5 text-[14px] leading-relaxed text-white/80"><?php echo esc_html( $it['desc'] ); ?></p><?php endif; ?>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
