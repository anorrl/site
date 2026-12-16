<?php
	use anorrl\User;
	use anorrl\Page;
	use anorrl\UserSettings;
	use anorrl\enums\AssetType;

	use Michelf\MarkdownExtra;

	// No id parameter? GET OUT!
	if(!isset($id)) {
		redirect("/my/home");
	}

	$user = User::FromID(intval($id));

	if(!$user) {
		redirect("/my/home");
	}

	// holy fuck
	$bgm = $user->getSettings()->background_music;
	$owner = false;
	$items = $user->getWearing(null, true);
	$friends = $user->getFriends();
	$friends_count = count($friends);
	$profile_badges = $user->getProfileBadges();
	$badges = $user->getUserBadges();
	$badges_count = $user->getUserBadgesTotalCount();
	$favourited_places = $user->getFavouritedAssets(AssetType::PLACE, '', false, 1, 7);
	$fav_places_count = count($favourited_places);
	$random_items = $user->getOwnedAssets(null, '', false, false, [], false, 1, 6);

	$friends_upper_limit = 7;
	$has_friends = $friends_count > 0;
	$too_many_friends = $friends_count > $friends_upper_limit;

	shuffle($friends);
	
	if(count($friends) > $friends_upper_limit) {
		$new_friends = [];
		for($i = 1; $i <= $friends_upper_limit; $i++) {
			$new_friends[] = $friends[count($friends)-$i];
		}

		$friends = $new_friends;
	}

	$places = $user->getOwnedAssets(AssetType::GAME, '', true, false);
	$places_count = count($places);
	$has_creations = $places_count > 0;

	if($has_creations) {
		$place_split_point = 7*2;

		if($places > $place_split_point) {
			$first_places = array_splice($places, 0, $place_split_point);
			$next_places = $places;
		}
		else {
			$first_places = $places;
			$next_places = [];
		}
	}
	else {
		$first_places = [];
		$next_places = [];
	}

	if(ARLAUTH) {
		$settings = SESSION->settings;
		$owner = $user->id == SESSION->user->id;
	} else {
		$settings = UserSettings::Get();
	}

	if(!$settings->profile_music)
		$bgm = null;

	$bio = MarkdownExtra::defaultTransform($user->blurb);

	if(ARLAUTH) {
		$_SESSION['ANORRL$Profile$ID'] = $user->id;
	}
	else {
		if(isset($_SESSION['ANORRL$Profile$ID']))
			unset($_SESSION['ANORRL$Profile$ID']);
	}

	$header_check_user = $user;

	$page = new Page($owner ? ".your_profile" : "{$user->name}'s profile", $owner ? "user_profile" : "anorrl_profile");
	if($user->getSettings()->hashedProfilePictureExists())
		$page->setIcon($user->getThumbsUrlProfile());
	$page->addStylesheet("/css/cropper.min.css");
	$page->addScript("/js/core/cropper.min.js");
	$page->addScript("/js/core/jquery-cropper.min.js");
	$page->addScript("/js/core/jquery-modal.js");
	$page->addScript("/js/user.js");
	$page->addScript("/js/comments.js");
	$page->addStylesheet("/css/comments.css");
	$page->addStylesheet("/css/profile.css");
	
	
	$page->load3DScripts();

	$page->addStylesheet($user->getTypedURL("css?t=".time()), false);

	$page->addValue("profile", $user->id);

	$page->loadHeader($user);
	
	$page->loadTemplate("layouts/comments/templates");
?>
<div id="crop-modal" class="box" modal>
	<h2>crop yo shit!</h2>
	<img id="cropper-img">
	<div style="margin-top: 5px;">
		<!-- evil -->
		<a href="#" rel="modal:close" style="color:white">
			<button class="button">cancel</button>
			<button class="button" rel="save">save</button>
		</a>
	</div>
</div>
<div id="image-modal" class="box" modal>
	<h2>viewing <?= $user->name ?>!</h2>
	<a href="<?= $user->getThumbsUrl()?>" target="__blank"><img data-src="<?= $user->getThumbsUrl()?>" width="420" height="420"></a>
	<div style="margin-top: 5px;">
		<button class="button" rel="modal:close">close</button>
	</div>
</div>

<input type="file" hidden accept="image/*"/>

<div class="card" title="wont be until later but it was a sore sight to see so i might aswell remove it to prevent anymore eyeballs from being singed.">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php
	$page->loadFooter();
?>
