<?php
	use anorrl\enums\AssetType;
	use anorrl\utilities\AssetTypeUtils;
	use anorrl\utilities\Utilities;
	
	if(!isset($id))
		redirect("/my/stuff");

	use anorrl\Asset;
	use anorrl\Page;
	use anorrl\Place;
	use anorrl\Universe;

	$user = ARLAUTH ? SESSION->user : null;

	$asset = Asset::FromID($id);

	$is_creator = false;
	$is_favourited = false;
	$is_editable = false;

	if($asset != null) {
		if($asset->type == AssetType::PLACE) {
			$new_asset = Place::FromID($id);
			redirect($new_asset ? $new_asset->getURL() : "/my/stuff");
		}
		
		if($asset->getURLTitle() != $name) {
			redirect($asset->getURL());
		}

		if($user != null) {
			$is_creator = $asset->isOwner($user);
			$is_favourited = $asset->hasUserFavourited($user);
		}

		$favourites_label = $asset->favourites_count . " time". ($asset->favourites_count != 1 ? "s" : "");
		
		$asset_creator_name = $asset->creator->name;
		$asset_description = $asset->description;
		$asset_thumbnail =  $asset->getThumbsUrl();
		if(strlen(trim($asset_description)) == 0) {
			$asset_description = <<<EOT
			<b>Seems like $asset_creator_name hasn't put anything here...</b>
			EOT;
		} else {
			$asset_description = str_replace(PHP_EOL, "<br>", $asset_description);
		}
	} else {
		$new_asset = Place::FromID($id);
		redirect($new_asset ? $new_asset->getURL() : "/my/stuff");
	}

	if(ARLAUTH) {
		$_SESSION['ANORRL$Asset$ID'] = $asset->id;
	}
	else {
		if(isset($_SESSION['ANORRL$Asset$ID']))
			unset($_SESSION['ANORRL$Asset$ID']);
	}

	$asset_short_name = null;
	if(strlen($asset->name) > 35 ) {
		$asset_short_name = trim(substr($asset->name, 0, 35)). "...";
	}

	$page = new Page(htmlspecialchars($asset->name, ENT_QUOTES), "anorrl_asset");
	//$page->load3DScripts();
	//$page->addStylesheet("/css/comments.css");
	//$page->addStylesheet("/css/thumbnail.css");
	//$page->addScript("/js/comments.js");
	//$page->addValue("asset", $asset->id);
	//$asset->loadEmbed($page);
	
	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter(); ?>
