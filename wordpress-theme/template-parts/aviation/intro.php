<?php
/** @var array $v  label, heading, body (one paragraph per line), image — text over a full-bleed background photo */
$paras = array_filter( array_map( 'trim', preg_split( '/\R{1,}/', (string) ( $v['body'] ?? '' ) ) ) );
$bg    = $v['image']['url'] ?? ( is_string( $v['image'] ?? null ) ? $v['image'] : '' );
?>
<section class="tt-av-introbg relative isolate flex min-h-[78svh] items-center overflow-hidden bg-[#06243f] py-24 text-white sm:py-32">
	<?php if ( $bg ) : ?>
		<span class="absolute inset-0 -z-10 overflow-hidden" aria-hidden="true">
			<img src="<?php echo esc_url( $bg ); ?>" alt="" loading="lazy" data-px="0.15" class="absolute inset-x-0 -top-[15%] h-[130%] w-full object-cover" />
		</span>
		<span class="absolute inset-0 -z-10 bg-[#06243f]/35" aria-hidden="true"></span>
		<span class="absolute inset-0 -z-10 bg-[linear-gradient(90deg,rgba(6,36,63,.92),rgba(6,36,63,.8)_40%,rgba(6,36,63,.15)_75%,transparent)]" aria-hidden="true"></span>
	<?php endif; ?>
	<div class="mx-auto w-full max-w-[1440px] px-5 sm:px-8 lg:px-10">
		<div data-anim="left" class="max-w-[680px]">
			<?php if ( ! empty( $v['label'] ) ) : ?><p class="text-[13px] font-semibold uppercase tracking-[0.2em] text-[#8fd3f7]"><?php echo esc_html( $v['label'] ); ?></p><?php endif; ?>
			<h2 class="tt-av-h2 mt-4 text-balance text-[2.2rem] text-white sm:text-[3.2rem] lg:text-[3.6rem]"><?php echo tecknotrove_av_heading( $v['heading'] ); // phpcs:ignore -- escaped inside ?></h2>
		</div>
		<div data-anim="left" class="mt-7 max-w-[600px] space-y-4 text-[17px] leading-[1.75] text-white/85">
			<?php foreach ( $paras as $p ) : ?><p><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
		</div>
	</div>
</section>
