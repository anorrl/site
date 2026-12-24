<?php 
	use anorrl\enums\AssetType;
	use anorrl\Page;

	if(!SESSION)
		die("Hey have you tried logging in before doing this? <br><a href='javascript:window.close()'>No...</a>");
	else 
		$user = SESSION->user;

	$page = new Page(".publish_place");
	$page->addScript("/js/publish.js");
	$page->addValue("domain", "assetgame.".CONFIG->baseurl);
	$page->addValue("type", "place");
	$page->loadBasicHeader();
?>
<style>
	h2 {
		margin-top: 0px;
	}
</style>
<div id="Container">
	<div id="Body">
		<div id="BodyContainer">
			<div id="PublishContainer">
				<h2>Publish your lovely little place...</h2>
				<div id="ItemDetails">
					<form method="POST">
						<input name="ANORRL$IDE$Publish$Place$Action" hidden>
						<div id="PublishPlaces">
							<div class="Place" data-placeid="createnew">
								<img src="/public/images/ide/createnewplace.png">
								<span>Create a New Place</span>
							</div>
							<?php $places = $user->getOwnedAssets(AssetType::PLACE); foreach($places as $place): ?>
								<div class="asset" data-assetid="<?= $place->id ?>">
									<img src="<?= $place->getThumbsUrl(261, 149) ?>" width="261" height="149">
									<span><?= $place->name ?></span>
								</div>
							<?php endforeach ?>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
<?php $page->loadTemplate("layouts/uploader"); ?>
<?php $page->loadBasicFooter();