<?php

	use anorrl\Page;
	use anorrl\utilities\FileSplasher;

	$randomsplash = new FileSplasher("titles/catalog")->getRandomSplash();

	$page = new Page(".catalog", "catalog");
	//$page->addScript("/js/catalog.js");
	//$page->addStylesheet("/css/catalog.css");

	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter(); ?>