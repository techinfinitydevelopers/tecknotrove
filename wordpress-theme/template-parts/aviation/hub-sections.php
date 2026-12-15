<?php
/** @var array $v  accent, label, heading, intro, hubs[title,intro,url,link_label,image,products] (products: one "Name | one-liner | url" per line)
 *  Same pattern as the Tecknotrove Advantage panel, 80 / 20: large photo stage on the left, hub list on the right
 *  that crossfades to the active hub (hover / click / keys, autoplay with progress, stops after a click). */
$hubs  = array_values( $v['hubs'] ?? [] );
if ( ! $hubs ) return;
$prods = fn( $h ) => array_values( array_filter( array_map( fn( $l ) => array_map( 'trim', explode( '|', $l ) ), preg_split( '/\r?\n/', trim( $h['products'] ?? '' ) ) ), fn( $p ) => '' !== $p[0] ) );
$src   = fn( $x ) => is_array( $x ) ? ( $x['url'] ?? '' ) : (string) $x;
$uid   = 'tthub' . wp_unique_id();
?>
<section class="bg-[var(--av-bg)] py-16 sm:py-20 lg:flex lg:min-h-svh lg:flex-col lg:justify-center lg:py-14">
	<div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between lg:gap-12" data-anim="left">
			<div>
				<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[var(--av-accent)]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
				<?php if ( ! empty( $v['heading'] ) ) : ?><h2 class="tt-av-h2 mt-3 text-balance text-[2rem] text-[var(--av-ink)] sm:text-[2.5rem] lg:text-[2.8rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore ?></h2><?php endif; ?>
			</div>
			<?php if ( ! empty( $v['intro'] ) ) : ?><p class="max-w-sm text-[16px] leading-relaxed text-[var(--av-ink-dim)] lg:pb-1 lg:text-right"><?php echo esc_html( $v['intro'] ); ?></p><?php endif; ?>
		</div>

		<div data-av-adv data-click-only data-autoplay="6000" class="mt-8 grid grid-cols-1 gap-5 lg:grid-cols-[minmax(0,4fr)_minmax(0,1fr)] lg:gap-6">
			<ol class="tt-av-hub-list flex flex-col lg:order-2" role="tablist" aria-label="<?php echo esc_attr( $v['label'] ?? 'Aviation hubs' ); ?>">
				<?php foreach ( $hubs as $i => $h ) : ?>
					<li class="flex flex-1">
						<button type="button" role="tab" id="<?php echo esc_attr( "$uid-t$i" ); ?>" aria-controls="<?php echo esc_attr( "$uid-p$i" ); ?>" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-av-adv-tab="<?php echo (int) $i; ?>" class="tt-av-hub-tab<?php echo 0 === $i ? ' is-on' : ''; ?>">
							<span class="tt-av-adv-n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="tt-av-hub-t"><?php echo esc_html( $h['title'] ); ?></span>
							<span class="tt-av-hub-go" aria-hidden="true"><?php tecknotrove_the_icon( 'ArrowRight', 16 ); ?></span>
							<span class="tt-av-adv-bar" aria-hidden="true"><span data-av-adv-fill></span></span>
						</button>
					</li>
				<?php endforeach; ?>
			</ol>

			<div class="tt-av-adv-stage relative h-[540px] lg:order-1 overflow-hidden rounded-[1.75rem] bg-[#062440] lg:h-[min(68svh,640px)]">
				<?php foreach ( $hubs as $i => $h ) : $hp = $prods( $h ); ?>
					<figure id="<?php echo esc_attr( "$uid-p$i" ); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr( "$uid-t$i" ); ?>" data-av-adv-panel class="tt-av-adv-panel<?php echo 0 === $i ? ' is-on' : ''; ?>">
						<?php if ( ! empty( $h['image'] ) ) : ?><img src="<?php echo esc_url( $src( $h['image'] ) ); ?>" alt="<?php echo esc_attr( $h['title'] ); ?>" loading="lazy" class="tt-av-adv-img absolute inset-0 h-full w-full object-cover" /><?php endif; ?>
						<span class="absolute inset-0 bg-[linear-gradient(90deg,rgba(6,36,64,.9),rgba(6,36,64,.6)_40%,transparent_72%)]" aria-hidden="true"></span>
						<figcaption class="tt-av-adv-cap absolute inset-y-0 left-0 flex max-w-[580px] flex-col justify-end p-6 text-white sm:p-10">
							<p class="text-[13px] font-semibold uppercase tracking-[0.16em] text-[#8fd3f7]">Hub <?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></p>
							<h3 class="mt-2 text-[1.8rem] font-bold leading-tight tracking-[-0.01em] sm:text-[2.4rem]"><?php echo esc_html( $h['title'] ); ?></h3>
							<?php if ( ! empty( $h['intro'] ) ) : ?><p class="mt-3 text-[15.5px] leading-relaxed text-white/80"><?php echo esc_html( $h['intro'] ); ?></p><?php endif; ?>
							<?php if ( $hp ) : ?>
								<div class="mt-5 flex flex-wrap gap-2">
									<?php foreach ( $hp as $p ) : $href = $p[2] ?? ''; $tag = $href ? 'a' : 'span'; ?>
										<<?php echo $tag; ?> <?php echo $href ? 'href="' . esc_url( $href ) . '"' : ''; ?> class="rounded-full border border-white/25 bg-white/10 px-3 py-1.5 text-[12.5px] font-semibold text-white backdrop-blur-sm <?php echo $href ? 'transition-colors hover:border-white hover:bg-white hover:text-[#062440]' : ''; ?>"><?php echo esc_html( $p[0] ); ?></<?php echo $tag; ?>>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $h['url'] ) ) : ?><a href="<?php echo esc_url( $src( $h['url'] ) ); ?>" class="mt-6 inline-flex w-max items-center gap-2 text-[15px] font-bold text-[#8fd3f7] transition-colors hover:text-white"><?php echo esc_html( $h['link_label'] ?: 'Explore hub' ); ?> <?php tecknotrove_the_icon( 'ArrowUpRight', 16 ); ?></a><?php endif; ?>
						</figcaption>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>
