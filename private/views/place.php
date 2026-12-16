<?php
	use anorrl\utilities\Utilities;
	
	if(!isset($id))
		redirect("/my/stuff");

	use anorrl\Asset;
	use anorrl\Page;
	use anorrl\Place;
	use anorrl\Universe;

	$user = ARLAUTH ? SESSION->user : null;

	$place = Place::FromID($id);

	$is_creator = false;
	$is_favourited = false;
	$is_editable = false;

	if($place != null) {
		
		if($place->getURLTitle() != $name) {
			redirect($place->getURL());
		}

		$universe = Universe::FromID($place->universe);
		$is_starting_place = $universe->starting_place->id == $place->id;

		if($user != null) {
			$is_creator = $place->isOwner($user);
			$is_favourited = $place->hasUserFavourited($user);
			$is_editable = $place->isEditable($user);
		}

		$favourites_label = $place->favourites_count . " time". ($place->favourites_count != 1 ? "s" : "");
		
		$place_creator_name = $place->creator->name;
		$place_description = $place->description;
		$place_thumbnail = $is_starting_place ? $place->getThumbsUrl() : $universe->starting_place->getThumbsUrl();
		$place_playable_id = $is_starting_place ? $place->id : $universe->starting_place->id;
		if(strlen(trim($place_description)) == 0) {
			$place_description = <<<EOT
			<b>Seems like $place_creator_name hasn't put anything here...</b>
			EOT;
		} else {
			$place_description = str_replace(PHP_EOL, "<br>", $place_description);	
		}
		$place_badges = $universe->getBadges();
	} else {

		$new_asset = Asset::FromID($id);
		if($new_asset == null) {
			redirect("/my/stuff");
		} else {
			redirect($new_asset->getURL());
		}
	}

	if(ARLAUTH) {
		$_SESSION['ANORRL$Asset$ID'] = $place->id;
	}
	else {
		if(isset($_SESSION['ANORRL$Asset$ID']))
			unset($_SESSION['ANORRL$Asset$ID']);
	}

	if(!$place->canVisit(ARLAUTH ? SESSION->user: null))
		redirect("/my/stuff");

	$place_short_name = null;
	if(strlen($place->name) > 35 ) {
		$place_short_name = trim(substr($place->name, 0, 35)). "...";
	}

	$page = new Page($place->name, "anorrl_asset");
	//$page->addStylesheet("/css/comments.css");
	//$page->addScript("/js/comments.js");
	//$page->addScript("/js/ratings.js");
	//$page->addScript("/js/gameservers.js");
	//$page->addValue("asset", $place->id);
	//$page->addValue("launch", $place_playable_id);
	//$page->addValue("universe", $universe->id);
	//$place->loadEmbed($page);
	
	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter(); ?>
