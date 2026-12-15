<?php
/** @var array $v  label, heading, intro, image, stats[value,label,note] — text + tall parallax photo, then a row of big figures */
$stats = array_values( $v['stats'] ?? [] );
?>
<section class="bg-[var(--av-bg)] py-20 sm:py-28">
	<div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div class="grid grid-cols-1 items-center gap-12 lg:grid-cols-[1fr_1.05fr] lg:gap-20">
			<div data-anim="left">
				<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
				<h2 data-hl class="tt-av-h2 mt-4 text-balance text-[2.2rem] text-[var(--av-ink)] sm:text-[3.2rem] lg:text-[3.6rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2>
				<?php if ( ! empty( $v['intro'] ) ) : ?><p class="mt-6 max-w-xl text-[17px] leading-relaxed text-[var(--av-ink-dim)]"><?php echo esc_html( $v['intro'] ); ?></p><?php endif; ?>
			</div>
			<?php if ( ! empty( $v['image'] ) ) : ?>
				<div data-anim="right" class="relative aspect-[5/4] overflow-hidden rounded-2xl bg-[#062440]">
					<img src="<?php echo esc_url( $v['image'] ); ?>" alt="" loading="lazy" data-px="0.15" class="absolute inset-x-0 -top-[15%] h-[130%] w-full object-cover" />
					<span class="absolute bottom-4 left-4 rounded-full bg-[#062440] px-4 py-2 text-[13px] font-semibold text-white">Simulator training, measured</span>
				</div>
			<?php endif; ?>
		</div>
		<div data-stagger class="mt-16 grid grid-cols-1 border-t border-[var(--av-line)] sm:grid-cols-<?php echo max( 1, min( 4, count( $stats ) ) ); ?>">
			<?php foreach ( $stats as $i => $st ) : ?>
				<div data-reveal class="border-b border-[var(--av-line)] py-10 sm:border-b-0 sm:py-12 <?php echo $i ? 'sm:border-l sm:pl-10' : 'sm:pr-10'; ?>">
					<p class="text-[3.75rem] font-black leading-none tracking-[-0.04em] text-[var(--av-accent)] sm:text-[5rem]"><?php echo esc_html( $st['value'] ); ?></p>
					<p class="mt-5 text-[18px] font-bold text-[var(--av-ink)]"><?php echo esc_html( $st['label'] ); ?></p>
					<?php if ( ! empty( $st['note'] ) ) : ?><p class="mt-2 max-w-xs text-[15px] leading-relaxed text-[var(--av-ink-dim)]"><?php echo esc_html( $st['note'] ); ?></p><?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
