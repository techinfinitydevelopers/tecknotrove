<?php
/**
 * Aviation sector navbar: replaces the main site navbar on the Aviation industry page, hub pages and Aviation product pages.
 * Minimal bar (logo, Enquire Now, Menu) + full-screen menu overlay listing the hubs and their products.
 */
$accent = '#0091d1';
$menu   = tecknotrove_av_menu();
$home   = get_permalink( get_page_by_path( 'aviation' ) ) ?: home_url( '/aviation/' );
$logo   = get_template_directory_uri() . '/assets/images/logo-white.png';
$here   = (int) get_queried_object_id();
?>
<script>try{if(localStorage.getItem('tt-theme')==='dark')document.documentElement.setAttribute('data-theme','dark')}catch(e){}</script>
<header id="tt-av-nav" class="tt-av-nav fixed inset-x-0 top-0 z-50 text-white" style="--accent: <?php echo esc_attr( $accent ); ?>;">
	<div class="tt-av-nav-bar relative z-10">
		<nav class="mx-auto flex h-[84px] max-w-[1440px] items-center justify-between gap-6 px-5 sm:px-8 lg:px-10" aria-label="Aviation">
			<a href="<?php echo esc_url( $home ); ?>" class="flex shrink-0 items-center" aria-label="<?php bloginfo( 'name' ); ?> Aviation home">
				<span role="img" aria-label="<?php bloginfo( 'name' ); ?>" class="tt-av-logo relative block aspect-[4/1] h-8"><span class="tt-av-logo-w absolute inset-0 bg-contain bg-left bg-no-repeat" style="background-image: url('<?php echo esc_url( $logo ); ?>');"></span><span class="tt-av-logo-b absolute inset-0 bg-contain bg-left bg-no-repeat" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo-blue.png' ); ?>');"></span></span>
			</a>
			<div class="flex items-center gap-2">
				<ul class="tt-av-links hidden items-center xl:flex">
					<?php foreach ( tecknotrove_av_nav() as $g ) : ?>
						<li class="group relative">
							<a href="<?php echo esc_url( $g['url'] ); ?>" class="tt-av-link flex items-center gap-1.5 px-4 py-7 text-[15px] font-semibold"><?php echo esc_html( $g['title'] ); ?><?php tecknotrove_the_icon( 'CaretDown', 12 ); ?></a>
							<div class="invisible absolute right-0 top-full w-[320px] translate-y-2 rounded-xl bg-[var(--av-bg)] p-2 text-[var(--av-ink)] opacity-0 shadow-[0_24px_60px_-20px_rgba(6,36,64,.45)] transition-all duration-200 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100">
								<?php foreach ( $g['items'] as $it ) : ?>
									<a href="<?php echo esc_url( $it[1] ); ?>" class="flex items-center justify-between rounded-lg px-4 py-2.5 text-[14px] font-medium transition-colors hover:bg-[var(--av-chip)]"><?php echo esc_html( $it[0] ); ?><span class="text-[var(--av-accent)]"><?php tecknotrove_the_icon( 'ArrowUpRight', 13 ); ?></span></a>
								<?php endforeach; ?>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
				<button type="button" id="tt-av-theme" class="tt-av-theme ml-2 flex h-11 w-11 items-center justify-center rounded-full border border-current/30 transition-colors hover:bg-current/10" aria-label="Switch to dark mode" aria-pressed="false">
					<svg class="tt-av-sun" width="18" height="18" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M120,40V16a8,8,0,0,1,16,0V40a8,8,0,0,1-16,0Zm72,88a64,64,0,1,1-64-64A64.07,64.07,0,0,1,192,128Zm-16,0a48,48,0,1,0-48,48A48.05,48.05,0,0,0,176,128ZM58.34,69.66A8,8,0,0,0,69.66,58.34l-16-16A8,8,0,0,0,42.34,53.66Zm0,116.68-16,16a8,8,0,0,0,11.32,11.32l16-16a8,8,0,0,0-11.32-11.32ZM192,72a8,8,0,0,0,5.66-2.34l16-16a8,8,0,0,0-11.32-11.32l-16,16A8,8,0,0,0,192,72Zm5.66,114.34a8,8,0,0,0-11.32,11.32l16,16a8,8,0,0,0,11.32-11.32ZM48,128a8,8,0,0,0-8-8H16a8,8,0,0,0,0,16H40A8,8,0,0,0,48,128Zm80,80a8,8,0,0,0-8,8v24a8,8,0,0,0,16,0V216A8,8,0,0,0,128,208Zm112-88H216a8,8,0,0,0,0,16h24a8,8,0,0,0,0-16Z"/></svg>
					<svg class="tt-av-moon" width="18" height="18" viewBox="0 0 256 256" fill="currentColor" aria-hidden="true"><path d="M233.54,142.23a8,8,0,0,0-8-2,88.08,88.08,0,0,1-109.8-109.8,8,8,0,0,0-10-10,104.84,104.84,0,0,0-52.91,37A104,104,0,0,0,136,224a103.09,103.09,0,0,0,62.52-20.88,104.84,104.84,0,0,0,37-52.91A8,8,0,0,0,233.54,142.23ZM188.9,190.34A88,88,0,0,1,65.66,67.11a89,89,0,0,1,31.4-26A106,106,0,0,0,96,56,104.11,104.11,0,0,0,200,160a106,106,0,0,0,14.92-1.06A89,89,0,0,1,188.9,190.34Z"/></svg>
				</button>
				<button type="button" id="tt-av-toggle" class="tt-av-burger ml-2 flex h-11 w-11 items-center justify-center rounded-full border border-current/30" aria-label="Open menu" aria-expanded="false" aria-controls="tt-av-menu">
					<span class="relative block h-4 w-5"><i class="tt-av-burger-l"></i><i class="tt-av-burger-l"></i></span>
				</button>
			</div>
		</nav>
		<span id="tt-av-progress" aria-hidden="true" class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0" style="background: <?php echo esc_attr( $accent ); ?>;"></span>
	</div>

	<div id="tt-av-menu" class="tt-av-menu fixed inset-0 z-0 overflow-y-auto bg-[#06090d]" aria-hidden="true">
		<div class="tt-av-grid-bg pointer-events-none absolute inset-0 opacity-60"></div>
		<div class="relative mx-auto flex min-h-full max-w-[1400px] flex-col px-5 pb-8 pt-28 sm:px-8 lg:pt-32">
			<div class="grid flex-1 grid-cols-1 gap-12 md:grid-cols-3 lg:gap-16">
				<?php foreach ( tecknotrove_av_nav() as $gi => $g ) : ?>
					<div class="tt-av-menu-item" style="--d: <?php echo (int) $gi; ?>;">
						<div class="tt-av-menu-hub">
							<a href="<?php echo esc_url( $g['url'] ); ?>" class="flex items-center gap-3 border-b border-white/15 pb-4 text-[1.5rem] font-bold leading-tight sm:text-[1.9rem]"><span class="mono-label text-[11px] text-white/40">0<?php echo (int) $gi + 1; ?></span><?php echo esc_html( $g['title'] ); ?></a>
							<ul class="mt-4 space-y-1">
								<?php foreach ( $g['items'] as $it ) : ?><li><a href="<?php echo esc_url( $it[1] ); ?>" class="block py-1.5 text-[15px] text-white/70 transition-colors hover:text-white"><?php echo esc_html( $it[0] ); ?></a></li><?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="tt-av-menu-foot mt-12 flex flex-col gap-4 border-t border-white/10 pt-6 text-sm sm:flex-row sm:items-center sm:justify-between">
				<div class="flex flex-wrap gap-x-7 gap-y-2 font-semibold text-white/70">
					<a href="<?php echo esc_url( $home ); ?>" class="transition-colors hover:text-white">Aviation home</a>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-flex items-center gap-1 transition-colors hover:text-white">Tecknotrove.com <?php tecknotrove_the_icon( 'ArrowUpRight', 13 ); ?></a>
				</div>
				<a href="#contact" data-av-menu-close class="inline-flex w-max items-center gap-2 rounded-full px-6 py-3 text-sm font-bold text-white" style="background: <?php echo esc_attr( $accent ); ?>;">Enquire Now <?php tecknotrove_the_icon( 'ArrowUpRight', 15 ); ?></a>
			</div>
		</div>
	</div>
</header>
