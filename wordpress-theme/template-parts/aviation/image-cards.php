<?php
/** @var array $v  label, heading, cards[title,desc,url,image,link_label] — large image cards with parallax photos */
$cards = array_values( $v['cards'] ?? [] );
if ( ! $cards ) return;
?>
<section class="bg-[var(--av-bg)] py-20 sm:py-28">
	<div class="mx-auto max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div data-anim="left"><?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
		<?php if ( ! empty( $v['heading'] ) ) : ?><h2 data-hl class="tt-av-h2 mt-4 text-balance text-[2.2rem] text-[var(--av-ink)] sm:text-[3.2rem] lg:text-[3.6rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2><?php endif; ?></div>
		<div data-stagger class="mt-12 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-<?php echo count( $cards ) >= 3 ? '3' : count( $cards ); ?> lg:gap-6">
			<?php foreach ( $cards as $c ) : ?>
				<a href="<?php echo esc_url( $c['url'] ?: '#' ); ?>" data-reveal class="tt-av-icard group relative flex h-[520px] flex-col justify-end overflow-hidden rounded-2xl bg-[#062440] text-white sm:h-[600px]">
					<?php if ( ! empty( $c['image'] ) ) : ?><span class="tt-av-icard-img absolute inset-0 overflow-hidden"><img src="<?php echo esc_url( $c['image'] ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" loading="lazy" data-px="0.12" class="absolute inset-x-0 -top-[12%] h-[124%] w-full object-cover" /></span><?php endif; ?>
					<span class="relative block bg-[#062440] p-7 sm:p-8">
						<span class="block text-[1.6rem] font-bold leading-tight tracking-[-0.01em]"><?php echo esc_html( $c['title'] ); ?></span>
						<?php if ( ! empty( $c['desc'] ) ) : ?><span class="mt-3 block text-[15px] leading-relaxed text-white/70"><?php echo esc_html( $c['desc'] ); ?></span><?php endif; ?>
						<span class="mt-6 inline-flex items-center gap-2 text-[14px] font-semibold text-[#8fd3f7]"><?php echo esc_html( $c['link_label'] ?: 'Discover more' ); ?> <span class="tt-av-icard-go flex h-8 w-8 items-center justify-center rounded-full border border-[#8fd3f7]/60"><?php tecknotrove_the_icon( 'ArrowRight', 14 ); ?></span></span>
					</span>
				</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
