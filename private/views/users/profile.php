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
	$list_icon = $user->getSettings()->playerlisticon;
	$bgm = $user->getSettings()->background_music;
	$owner = false;
	$online = $user->isOnline();
	$items = $user->getWearing(null, true);
	$friends = $user->getFriends();
	$friends_count = count($friends);
	$followers_count = $user->getFollowersCount();
	$following_count = $user->getFollowingCount();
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

	$page = new Page($owner ? "Your Profile" : "{$user->name}'s Profile", $owner ? "user_profile" : "anorrl_profile");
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

	$page->loadHeader();

	$owner_look = "it's you.";

	if($owner) {
		if(!isset($_SESSION['ANORRL$Owner$StopLooking']))
			$_SESSION['ANORRL$Owner$StopLooking'] = 0;

		$_SESSION['ANORRL$Owner$StopLooking']++;

		if($_SESSION['ANORRL$Owner$StopLooking'] > 10)
			$owner_look = "still you...";
		
		if($_SESSION['ANORRL$Owner$StopLooking'] > 20)
			$owner_look = "you must really like yourself...";
	}

	if(ARLAUTH) {
		$_SESSION['ANORRL$Profile$ID'] = $user->id;
	}
	else {
		if(isset($_SESSION['ANORRL$Profile$ID']))
			unset($_SESSION['ANORRL$Profile$ID']);
	}
	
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

<div id="profile-container" style="background-image: url('<?= $user->getThumbsUrlBanner() ?>');">
	<div style="padding: 30px; display: flex;">
		<div id="profile-picture">
			<?php if($owner): ?>
			<div id="controls">
				<button class="button" data-method="upload-pfp">change</button>
				<button class="button" data-method="remove-pfp">delete</button>
			</div>
			<?php endif ?>
			<a title="<?= $owner ? "your" : "{$user->name}'s" ?> profile pic!" href="open-modal" target="__blank"><img data-src="<?= $user->getThumbsUrl(161)?>"></a>
			<?php if($list_icon): ?>
			<img src="<?= $list_icon->getThumbsUrl() ?>" id="icon" title="<?= $owner ? "your" : "{$user->name}'s" ?> playerlist icon">
			<?php endif ?>
		</div>

		<div id="profile-stats"> 
			<div style="background: none; padding: 0px;">
			<div id="profile-name" style="margin-bottom:-3px">
				<img <?php if(!$owner): ?>title="this means they're <?= $online ? "online" : "offline" ?>!"<?php endif ?> src="/public/images/icons/status/<?= $online ? "online" : "offline" ?>.png" width="12">
					<?= $user->name ?>
					<?php if($user->admin): ?>
					<img src="/public/images/icons/shield.png" style="height: 18px; margin-bottom: -3px;" title="this fellas is an admin!!!">
					<?php endif ?>
			</div>
				<div style="display: inline-block;font-size: 9px;padding-top: 0px;font-style: italic;">(<?= $user->pronouns ?>)</div>
			</div>
			<?php if($user->getLatestStatus()): ?>
			<div style="padding-top: 5px; font-style: italic">
				<span class="quote">"</span><?= $user->getLatestStatus()->content ?><span class="quote">"</span>
			</div>
			<?php endif ?>
			<div style="padding-top: 5px;">
				<a href="<?= $user->getTypedURL("friends")   ?>"><b id="friends-count"><?= $friends_count   ?></b> <span id="friends-label">Friend<?=   $friends_count   == 1 ? "" : "s"  ?></span></a> |
				<a href="<?= $user->getTypedURL("followers") ?>"><b id="followers-count"><?= $followers_count ?></b> <span id="followers-label">Follower<?= $followers_count == 1 ? "" : "s"  ?></span></a> |
				<a href="<?= $user->getTypedURL("following") ?>"><b><?= $following_count ?></b> Following</a>
			</div>
			
			<div style="margin-top: 5px;">
				<?php if($owner): ?>
					<button class="button"><?= $owner_look ?></button>
				<?php else: ?>
					<button class="button" id="follow-btn">follow</button>
					<button class="button" id="friend-btn">friend</button>
					<button class="button" id="block-btn" >block</button>
				<?php endif ?>
			</div>
			<?php if($owner): ?>
			<div id="banner-controls">
				<button class="button" data-method="upload-banner">change</button>
				<button class="button" data-method="remove-banner">delete</button>
			</div>
			<?php endif ?>
		</div>	
		
	</div>
</div>

<?php if($has_creations): ?>
<div class="box" id="buttons">
	<a class="button" href="#about" data-tab="about">about</a>
	<a class="button" href="#creations" data-tab="creations">creations</a>
</div>

<div data-tab="about">
<?php endif ?>
	<div style="display: flex; gap: 10px;">
		<?php if($user->blurb != "" || $owner): ?>
		<div style="flex: 1;">
			<h4 class="page-title">.about <?php if($owner): ?><button id="profile-edit-btn"><img src="/public/images/icons/pencil.png"></button><?php else: ?><a id="profile-viewsrc-btn">(view)</a><?php endif ?></h4>
			<div class="box" id="profile-bio" <?php if(!$bgm): ?>style="max-width:910px"<?php endif ?>>
				<div id="final">
					<?php if($user->blurb == ""): ?>
					<i class="missing-bio">Seems like you have no bio set...<br>Did you know you can use markdown?</i>
					<?php else: ?>
					<?= $bio ?>
					<?php endif ?>
				</div>
				<?php if($owner): ?>
				<form id="edit" data-action="/users/update/bio" style="display: none">
					<textarea name="ANORRL$Update$Profile$Bio" class="box input" style="width: <?php if($bgm): ?>582px<?php else: ?>900px<?php endif ?>;height:200px"><?= $user->blurb ?></textarea>
					<input style="margin-top:5px" type="submit" class="button" value="update">
				</form>
				<?php else: ?>
					<div id="src" style="display: none">
						<h4 style="margin-bottom: 5px;margin-top: 5px;margin-left: 5px;">viewing <?= $user->name ?>'s markdown!</h4>
						<hr>
						<code class="box input" style="width: <?= $bgm ? "582px" :"auto" ?>;max-height:200px;display: block;white-space: pre;overflow: auto;"><?= $user->blurb ?></code>
					</div>
				<?php endif ?>
			</div>
		</div>
		<?php endif ?>
		<?php if($bgm): ?>
		<div style="margin: 0 auto;">
			<h4 class="page-title">.music</h4>
			<div style="margin-bottom: 5px;">
				<div style="width: 300px; white-space: nowrap;">
					<div class="box assetholder"  style="margin-left:-2px;">
						<a href="<?= $bgm->getURL() ?>">
							<div id="img-container"><img data-src="<?= $bgm->getThumbsUrl() ?>"></div>
							<h4 id="name"><?= $bgm->name ?></h4>
						</a>
					</div>
					<div 
						data-wimpyplayer
						data-skin="/public/wimpy/skins/Slick_modified.tsv"
						data-loop="2"
						data-disablecontrols="next,playlist,rewind,getid3"
						style="text-align: center; margin-top: 5px; width: 100%;"
						data-media="//api.<?= CONFIG->baseurl ?>/asset/?id=<?=$bgm->id?>.mp3"
						data-volume="0.4"
					></div>
				</div>
			</div>
		</div>
		<?php endif ?>
	</div>
	<?php if($has_friends): ?>
	<h4 class="page-title">.friends (<?= $friends_count ?>) <a href="<?= $user->getTypedURL("friends") ?>">(show more)</a></h4>
	<div class="box">
		<ul class="horizontal" style="height: auto;">
	<?php foreach($friends as $friend): ?>
			<li>
				<div class="badge" title="<?= $friend->name ?>">
					<a href="<?=$friend->getURL() ?>">
						<img data-src="<?= $friend->getThumbsURL() ?>">
						<div><?= $friend->name ?></div>
					</a>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	</div>
	<?php endif ?>
	<?php if($fav_places_count > 0): ?>
	<h4 class="page-title">.favourite_games (<?= $fav_places_count ?>) <a href="<?= $user->getTypedURL("favourites#places") ?>">(show more)</a></h4>
	<div class="box">
		<ul class="horizontal" style="height: auto;">
	<?php foreach($favourited_places as $place): ?>
			<li>
				<div class="game" title="<?= $place->name ?>">
					<a href="<?=$place->getURL() ?>">
						<img data-src="<?= $place->getThumbsURL() ?>">
						<div id="name"><?= $place->name ?></div>
					</a>
					<div>by <a href="<?= $place->creator->getURL() ?>"><?= $place->creator->name ?></a></div>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	</div>
	<?php endif ?>
	<div class="multi-titles">
		<div>
			<h4 class="page-title">.character</h4>
		</div>
		<div>
			<h4 class="page-title">.items</h4>
		</div>
	</div>
	<div class="box" id="character-container" style="z-index: 2">
		<div style="text-align: center;">
			<div class="thumbnail-holder" width="300" height="300">
				<button id="thumbnail-switcher" data-3d></button>
				<span class="thumbnail-span" data-3d-url="/thumbnail/get?user=<?= $user->id ?>" style="width:300px;height:300px"></span>
				<img data-src="<?= $user->getThumbsUrlAvatar() ?>" width="300">
			</div>
		</div>
		<?php if(count($items) > 0): ?>
		<div id="character-items">
			<?php foreach($items as $item): ?>
				<div class="accoutrement-item">
					<a href="<?= $item->getURL() ?>" title="<?= $item->name ?>">
						<img data-src="<?= $item->getThumbsUrl() ?>" width="100" height="100">
					</a>
				</div>
			<?php endforeach ?>
		</div>
		<?php else :?>
		<div id="no-character-items">
			<b><?= $user->name ?> has no items!</b>
		</div>
		<?php endif ?>
	</div>
	
	<?php if(count($random_items) > 0): ?>
	<h4 class="page-title">.collection <a href="<?= $user->getTypedURL("inventory") ?>">(show more)</a></h4>
	<div class="box">
		<ul class="horizontal" style="height: auto;">
	<?php foreach($random_items as $item): ?>
			<li>
				<div class="item" title="<?= $item->name ?>">
					<a href="<?=$item->getURL() ?>">
						<img data-src="<?= $item->getThumbsURL() ?>">
						<div id="name"><?= $item->name ?></div>
					</a>
					<div>by <a href="<?= $item->creator->getURL() ?>"><?= $item->creator->name ?></a></div>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	</div>
	<?php endif ?>
	
	<?php if(count($profile_badges) > 0): ?>
	<h4 class="page-title">.profile_badges (<?= count($profile_badges) ?>) <?php if(count($profile_badges) > 7): ?><a href="ANORRL.Users.ToggleProfileBadges()">(show more)</a><?php endif ?></h4>
	<div class="box">
		<ul class="horizontal">
	<?php foreach($profile_badges as $badge): ?>
			<li>
				<div class="badge">
					<a href="/badges#badge<?=$badge->ordinal() ?>">
						<img src="/public/images/badges/<?= str_replace(" ", "", $badge->name()) ?>.png">
						<div><?= strtolower($badge->name()) ?></div>
					</a>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	</div>
	<?php endif ?>

	<?php if($badges_count > 0): ?>
	<h4 class="page-title">.badges (<?= $badges_count ?>) <?php if($badges_count > 7): ?><a href="<?= $user->getTypedURL("inventory#badges") ?>">(show more)</a><?php endif ?></h4>
	<div class="box">
		<ul class="horizontal">
	<?php foreach($badges as $badge): ?>
			<li>
				<div class="badge">
					<a href="<?=$badge->getURL() ?>">
						<img data-src="<?= $badge->getThumbsUrl() ?>">
						<div><?= $badge->name ?></div>
					</a>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	</div>
	<?php endif ?>
	<h4 class="page-title">.statistics</h4>
	<div class="box" id="statistics">
		<table>
			<tr>
				<td>
					<div class="stat-title">.join_date</div>
					<div><?= $user->join_date->format("d/m/Y"); ?>
				</td>
				<td>
					<div class="stat-title">.place_visits</div>
					<div><?= $user->getAllPlaceVisits(); ?></div>
				</td>
				<td>
					<div class="stat-title">.knockouts</div>
					<div><?= $user->getKnockouts() ?></div>
				</td>
				<td>
					<div class="stat-title">.wipeouts</div>
					<div><?= $user->getWipeouts() ?></div>
				</td>
			</tr>
		</table>
	</div>
<?php if($has_creations): ?>
</div>


<div data-tab="creations">
	<?php if($places_count > 0): ?>
	<h4 class="page-title">.games (<?= $places_count ?>)</h4>
	<div class="box">
		<ul class="horizontal" style="height: auto;">
	<?php foreach($first_places as $place): ?>
			<li>
				<div class="game" title="<?= $place->name ?>">
					<a href="<?=$place->getURL() ?>">
						<img data-src="<?= $place->getThumbsURL() ?>">
						<div id="name"><?= $place->name ?></div>
					</a>
					<div>by <a href="<?= $place->creator->getURL() ?>"><?= $place->creator->name ?></a></div>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	<?php if(count($next_places) > 0): ?>
		<button id="open-more-games" class="button">load_more</button>
		<ul class="horizontal" id="more-games-panel" style="height: auto; display: none;">
	<?php foreach($next_places as $place): ?>
			<li>
				<div class="game" title="<?= $place->name ?>">
					<a href="<?=$place->getURL() ?>">
						<img data-src="<?= $place->getThumbsURL() ?>">
						<div id="name"><?= $place->name ?></div>
					</a>
					<div>by <a href="<?= $place->creator->getURL() ?>"><?= $place->creator->name ?></a></div>
				</div>
			</li>
	<?php endforeach ?>
		</ul>
	<?php endif ?>
	</div>
	<?php endif ?>
</div>
<?php endif ?>
<?php $page->loadTemplate("layouts/comments/main"); ?>
<div id="report-banner" class="box">
	got something to report about this user? <a href="<?= $user->getTypedURL("report#profile") ?>">click here!</a>
</div>
<script>
	
</script>
<?php
	$page->loadFooter();
?>
