<?php

	use anorrl\utilities\ClientDetector;
	use anorrl\enums\AssetType;
	use anorrl\Page;

	if(!isset($type))
		exit_http(404);

	$asset_type = match($type) {
		"model" => AssetType::MODEL,
		"hat" => AssetType::HAT,
		"anim" => AssetType::ANIMATION
	};


	if(!ClientDetector::IsStudio())
		exit_http(401);

	$page = new Page("create a $type");
	$page->addScript("/js/studio-publish.js");
	$page->addValue("type", $type);
	$page->loadBasicHeader();
?>
<style>
	body {
		padding: 10px;
	}

	.asset {
		display: inline-block;
		margin-bottom: 10px;
		margin-right: -3px;
		border: 2px solid #9f60c9;
		padding: 10px 7px;
		user-select: none;
		-webkit-user-select: none;
		cursor: pointer;
	}

	.asset:hover {
		background: url("/public/images/gradients/purple_input.png");
	}

	.asset img {
		width: 110px;
		height: 110px;
		border: 1px solid #c2740f;
		position: relative;
	}

	.asset a {
		border: none;
		width: 0;
		height: 0;
		text-decoration: none;
		position: relative;
	}

	.asset p {
		width: 110px;
		margin: 0 auto;
		text-align: center;
		font-size: 12px;
		text-overflow: ellipsis;
		white-space: nowrap;
		overflow: hidden;
	}

	body {
		width: auto;
	}
</style>
<div id="container">
	<h2 class="page-title" style="width: 175px;">.publish_a_<?= $type ?></h2>
	<div class="box">
		<div class="grid">
			<div class="asset" data-assetid="createnew">
				<img src="/public/images/thumbnails/placeholder.png" alt="Create New">
				<p>(create new)</p>
			</div>
			<?php foreach(SESSION->user->getOwnedAssets($asset_type, '', true, true, [], false, true) as $asset): ?>
				<div class="asset" data-assetid="<?= $asset->id ?>">
					<img src="<?= $asset->getThumbsUrl() ?>" alt="<?= $asset->name ?>">
					<p><?= $asset->name ?></p>
				</div>
			<?php endforeach ?>
		</div>
	</div>
	<div class="box" style="margin-top:5px;">
		<button class="button" onclick="window.close();">cancel</button>
	</div>
</div>
<?php $page->loadTemplate("layouts/uploader"); ?>
<?php $page->loadBasicFooter(); ?>