<?php
	
	use anorrl\Page;
	use anorrl\utilities\FileSplasher;

	$randomsplash = new FileSplasher("titles/games", false, 'Games$Random$Splash')->getRandomSplash();

	$page = new Page(".games", "games");
	//$page->addScript("/js/games.js");
	//$page->addStylesheet("/css/games.css");

	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter() ?>
