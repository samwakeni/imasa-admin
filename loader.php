<link rel="stylesheet" href="./public/css/helpers.css">
<div id="preloader">
	<div class="bracket tl"></div>
	<div class="bracket tr"></div>
	<div class="bracket bl"></div>
	<div class="bracket br"></div>

	<div class="pre-logo">
		IMASA
		<div class="pre-logo-fill" id="logoFill">IMASA</div>
	</div>

	<div class="loader-ring">
		<svg viewBox="0 0 72 72">
			<circle class="ring-track" cx="36" cy="36" r="32"/>
			<circle class="ring-arc a2" cx="36" cy="36" r="32"/>
			<circle class="ring-arc a1" cx="36" cy="36" r="32"/>
		</svg>
		<div class="ring-center-dot"></div>
	</div>

	<div class="pre-count">LOADING <span id="pct">0</span>%</div>
</div>
<script>
	function handlePreloader(){
		const $pct = $('#pct');
		const $fill = $('#logoFill');
		const $loader = $('#preloader');
		const $page = $('#main');

		let count = 0;
		const duration = 100;
		const interval = 15;
		const steps = duration
		let step = 0;

		const ease = t => 1 - Math.pow(1 - t, 3);
		const timer = setInterval(function(){
			step++;
			const progress = ease(step / steps);
			count = Math.min(100, Math.round(progress * 100));
			$pct.text(count);
			const fromTop = 100 - count;
			$fill.css('clip-path', `inset(${fromTop}% 0 0 0)`);
			if(count >= 100){
				clearInterval(timer);
				setTimeout(function(){
					$fill.addClass('reveal');
					setTimeout(function(){
						$loader.addClass('hide');
						$('body').addClass('ready');
						$page.addClass('visible');
					}, 500);
				}, 200);
			}
		}, interval);
	}
</script>