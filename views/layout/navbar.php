<?php
    $conf = $appImgs['app']['config'];
    $appBG = '';
    if($conf['status'] === 1):
        $configBg = 'fade:' . $conf['fade'] . ',duration:' . $conf['duration'] . ',transition:' . $conf['transition'] . ',transitionDuration:' . $conf['trans_time'];
        foreach($appImgs['app']['slider'] as $item){
            $appBG .= '"uploads/' . $item['url'] . '",';
        }
        ?>
		<script>
			$('body').backstretch([
                <?= $appBG ?>
			], <?= json_encode('{' . str_replace('"', '', $configBg) . '}') ?>);
		</script>
    <?php else: ?>
		<style>
            body {
                background: url('../../../public/images/bg/app.jpg') center/center no-repeat fixed !important;
                background-size: cover;
            }
		</style>
    <?php endif ?>

<nav class="navbar navbar-expand-md shadow-sm py-2 fixed-top" id="nav">
	<div class="container">
		<a class="navbar-brand d-flex align-items-center" href="/">
			<img src="./public/images/logo/imasa_white.png" width="60" height="50" alt="IMASA logo">
		</a>
		<button class="navbar-toggler border-0 shadow-none text-white"
				type="button"
				data-bs-toggle="collapse"
				data-bs-target="#navcol"
				aria-controls="navcol"
				aria-expanded="false"
				aria-label="Toggle navigation">
			<span class="fa-solid fa-bars-staggered fa-lg fa-white"></span>
		</button>
		<div class="collapse navbar-collapse text-capitalize" id="navcol">
			<ul class="navbar-nav mx-auto align-items-lg-center">
				<li class="nav-item">
					<a class="nav-link px-3 active" id="home-link" href="/">
						Home
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link px-3" id="about-link" href="about.php">
						About
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link px-3" id="staff-link" href="staff.php">
						Staff
					</a>
				</li>
				<li class="nav-item">
					<a class="nav-link px-3" id="gallery-link" href="gallery.php">
						Gallery
					</a>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle px-3"
					   href="#"
					   data-bs-toggle="dropdown">
						Media Center
					</a>
					<ul class="dropdown-menu shadow border-0 rounded-3">
						<li><a class="dropdown-item" href="news.php">News Articles</a></li>
						<!--<li><a class="dropdown-item" href="/magazine.php">Magazine</a></li>-->
						<li><a class="dropdown-item" href="publications.php">Publications</a></li>
						<li><a class="dropdown-item" href="documents.php">Documents</a></li>
						<!-- <li><a class="dropdown-item" href="reports.php">Reports</a></li> -->
					</ul>
				</li>
				<li class="nav-item">
					<a class="nav-link px-3 btn-link" id="contacts-link" href="contacts.php">
						Contact
					</a>
				</li>
			</ul>
			<a href="uploads/documents/NEW_FORM_2026.png" target="_blank" class="btn btGreen btn-sm" id="btnMember">
				Become a member
			</a>
		</div>

	</div>
</nav>

<script>
	if($(window).width() > 500){
		$('.navbar .dropdown').hover(
			function(){
				$(this).addClass('show');
				$(this).find('.dropdown-menu').addClass('show');
			},
			function(){
				$(this).removeClass('show');
				$(this).find('.dropdown-menu').removeClass('show');
			}
		);
	}
</script>