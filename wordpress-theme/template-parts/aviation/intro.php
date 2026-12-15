<?php
/** @var array $v  label, heading (*text* = highlighted), body (one paragraph per line) */
$paras = array_filter( array_map( 'trim', preg_split( '/\R{1,}/', (string) ( $v['body'] ?? '' ) ) ) );
?>
<section class="bg-[var(--av-bg-alt)] py-20 sm:py-28">
	<div class="mx-auto grid max-w-[1440px] grid-cols-1 gap-10 px-5 sm:px-8 lg:grid-cols-[1.15fr_1fr] lg:gap-20 lg:px-10">
		<div data-anim="left">
			<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
			<h2 data-hl class="tt-av-h2 mt-4 text-balance text-[2.2rem] text-[var(--av-ink)] sm:text-[3.2rem] lg:text-[3.6rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore -- escaped inside ?></h2>
		</div>
		<div data-anim="right" class="space-y-5 text-[17px] leading-[1.75] text-[var(--av-ink-dim)] lg:pt-12">
			<?php foreach ( $paras as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
		</div>
	</div>
</section>
