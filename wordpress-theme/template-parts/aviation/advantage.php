<?php
/** @var array $v  label, heading, intro, items[icon,title,tagline,desc,image]
 *  One-screen interactive panel: numbered list on the left, a large photo on the right that crossfades to the
 *  active advantage (hover / click / keyboard). Autoplays with a progress bar; stops after a click. */
$items = array_values( $v['items'] ?? [] );
if ( ! $items ) return;
$uid = 'ttadv' . wp_unique_id();
$layout = in_array( $v['layout'] ?? 'panel', [ 'bento', 'columns' ], true ) ? $v['layout'] : 'panel';
if ( 'panel' !== $layout ) { tecknotrove_el_render_part( 'aviation/advantage-' . $layout, [], [ 'v' => $v, 'items' => $items ] ); return; }
?>
<section class="bg-[var(--av-bg-soft)] py-16 sm:py-20 lg:flex lg:min-h-svh lg:flex-col lg:justify-center lg:py-14">
	<div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div data-av-adv data-autoplay="5000" class="grid grid-cols-1 gap-10 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:gap-14">
			<div class="flex flex-col">
				<div data-anim="left">
					<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
					<h2 class="tt-av-h2 mt-3 text-balance text-[2rem] text-[var(--av-ink)] sm:text-[2.5rem] lg:text-[2.8rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2>
					<?php if ( ! empty( $v['intro'] ) ) : ?><p class="mt-3 max-w-md text-[16px] leading-relaxed text-[var(--av-ink-dim)]"><?php echo esc_html( $v['intro'] ); ?></p><?php endif; ?>
				</div>
				<ol class="tt-av-adv-list mt-6 lg:mt-8" role="tablist" aria-label="<?php echo esc_attr( $v['label'] ?? 'Advantages' ); ?>">
					<?php foreach ( $items as $i => $it ) : ?>
						<li>
							<button type="button" role="tab" id="<?php echo esc_attr( "$uid-t$i" ); ?>" aria-controls="<?php echo esc_attr( "$uid-p$i" ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-av-adv-tab="<?php echo (int) $i; ?>" class="tt-av-adv-tab<?php echo 0 === $i ? ' is-on' : ''; ?>">
								<span class="tt-av-adv-n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
								<span class="tt-av-adv-t"><?php echo esc_html( $it['title'] ); ?></span>
								<span class="tt-av-adv-ic" aria-hidden="true"><?php tecknotrove_the_icon( $it['icon'] ?: 'Cube', 18 ); ?></span>
								<span class="tt-av-adv-bar" aria-hidden="true"><span data-av-adv-fill></span></span>
							</button>
						</li>
					<?php endforeach; ?>
				</ol>
			</div>

			<div class="tt-av-adv-stage relative h-[440px] overflow-hidden rounded-[1.75rem] bg-[#062440] sm:h-[520px] lg:h-auto lg:min-h-0">
				<?php foreach ( $items as $i => $it ) : ?>
					<figure id="<?php echo esc_attr( "$uid-p$i" ); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr( "$uid-t$i" ); ?>" data-av-adv-panel class="tt-av-adv-panel<?php echo 0 === $i ? ' is-on' : ''; ?>">
						<?php if ( ! empty( $it['image'] ) ) : ?><img src="<?php echo esc_url( $it['image'] ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" loading="lazy" class="tt-av-adv-img absolute inset-0 h-full w-full object-cover" /><?php endif; ?>
						<span class="absolute inset-x-0 bottom-0 h-2/3 bg-[linear-gradient(180deg,transparent,rgba(6,36,64,.88))]" aria-hidden="true"></span>
						<figcaption class="tt-av-adv-cap absolute inset-x-0 bottom-0 p-6 text-white sm:p-9">
							<span class="tt-av-adv-big" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<?php if ( ! empty( $it['tagline'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8fd3f7]"><?php echo esc_html( $it['tagline'] ); ?></p><?php endif; ?>
							<h3 class="mt-2 text-[1.7rem] font-bold leading-tight tracking-[-0.01em] sm:text-[2.2rem]"><?php echo esc_html( $it['title'] ); ?></h3>
							<?php if ( ! empty( $it['desc'] ) ) : ?><p class="mt-2.5 max-w-lg text-[15.5px] leading-relaxed text-white/80"><?php echo esc_html( $it['desc'] ); ?></p><?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
