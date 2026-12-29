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
	$random_items = $user->getOwnedAssets(null, '', false, false, [], false, false, 1, 6);

	$friends_upper_limit = 10;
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

<table class="box" id="buttons">
	<td>
		<a class="button" href="#about" data-tab="about">about</a>
</td>
	<?php if($has_creations): ?>
	<td>
		<a class="button" href="#creations" data-tab="creations">creations</a>
	</td>
	<?php endif ?>
	<td>
		<a class="button" href="#commentary" data-tab="commentary">commentary</a>
	</td>
</table>

<div data-tab="about">

	
<?php if($user->blurb != "" || $owner): ?>
<div class="card" style="vertical-align: top">
	<h2>
		.about
		<?php if($owner): ?>
			<button id="profile-edit-btn"><img src="/public/images/icons/pencil.png"></button>
		<?php else: ?>
			<a id="profile-viewsrc-btn">(view)</a>
		<?php endif ?>
	</h2>
	<div container id="profile-bio">
		<div id="final">
			<?php if($user->blurb == ""): ?>
				<i class="missing-bio">Seems like you have no bio set...<br>Did you know you can use markdown?</i>
			<?php else: ?><?= $bio ?><?php endif ?>
		</div>
		<?php if($owner): ?>
			<form id="edit" data-action="/users/update/bio">
				<textarea name="ANORRL$Update$Profile$Bio"><?= $user->blurb ?></textarea>
				<input type="submit" class="button" value="update">
			</form>
		<?php else: ?>
			<div id="src">
				<h4>viewing <?= $user->name ?>'s markdown!</h4><hr>
				<textarea readonly><?= $user->blurb ?></textarea>
			</div>
		<?php endif ?>
	</div>
</div>
<?php endif ?>

<?php if($bgm || $has_friends): ?>
<table class="card">
	<?php if($bgm): ?>
	<td width="315">
		<h4 class="page-title">.music</h4>
		<div style="width: 300px; white-space: nowrap;">
			<div class="box assetholder" style="margin-left:-2px;">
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
				style="margin-top: 5px; width: 300px;"
				data-media="//api.<?= CONFIG->baseurl ?>/asset/?id=<?=$bgm->id?>.mp3"
				data-volume="0.4"
			></div>
		</div>
	</td>
	<?php endif ?>
	<td>
	<?php if($has_friends): ?>
		<h4 class="page-title">.friends (<?= $friends_count ?>) <a href="<?= $user->getTypedURL("friends") ?>">(show more)</a></h4>
		<div id="container">
			<ul class="horizontal" style="height: auto;">
				<?php foreach($friends as $friend): ?>
				<li>
					<div class="friend" title="<?= $friend->name ?>">
						<a href="<?=$friend->getURL() ?>">
							<img data-src="<?= $friend->getThumbsURL() ?>">
							<div><?= $friend->name ?></div>
						</a>
					</div>
				</li>
				<?php endforeach ?>
			</ul>
		</div>
	<?php else: ?>
		<h4 class="page-title">.friends</h4>
			<div id="container" >
				<div id="no-character-items" style="height: 242px;">
				<b><?= $user->name ?> has no friends!</b>
			</div>
		</div>
	<?php endif ?>
	</td>
</table>
<?php endif ?>

<?php if($fav_places_count > 0): ?>
<div class="card">
	<h4>.favourite_games (<?= $fav_places_count ?>) <a href="<?= $user->getTypedURL("favourites#places") ?>">(show more)</a></h4>
	<div id="container">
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
</div>
<?php endif ?>

<table style="width: 100%; table-layout: fixed;">
	<td>
		<div class="card">
			<h4>.character</h4>
			<div container style="text-align: center;">
				<div class="thumbnail-holder" width="300" height="300">
					<button id="thumbnail-switcher" data-3d></button>
					<span class="thumbnail-span" data-3d-url="/thumbnail/get?user=<?= $user->id ?>" style="width:300px;height:300px"></span>
					<img data-src="<?= $user->getThumbsUrlAvatar() ?>" width="300">
				</div>
			</div>
		</div>
	</td>
	<td>
		<div class="card">
			<h4>.items</h4>
			<div container>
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
				<div id="no-character-items" style="padding: 15px;">
					<b><?= $user->name ?> has no items!</b>
				</div>
				<?php endif ?>
			</div>
		</div>
	</td>
</table>
<div class="card">
	<?php if(count($random_items) > 0): ?>
	<h4>.collection <a href="<?= $user->getTypedURL("inventory") ?>">(show more)</a></h4>
	<div id="container" style="padding: 5px;">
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
</div>

<?php if(count($profile_badges) > 0): ?>
<div class="card">

	<h4>.profile_badges (<?= count($profile_badges) ?>)
		<?php if(count($profile_badges) > 7): ?>
			<a href="ANORRL.Users.ToggleProfileBadges()">(show more)</a>
		<?php endif ?>
	</h4>
	<div id="container">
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
	
</div>
<?php endif ?>

<?php if($badges_count > 0): ?>
<div class="card">
	<h4>.badges (<?= $badges_count ?>)
		<?php if($badges_count > 7): ?>
			<a href="<?= $user->getTypedURL("inventory#badges") ?>">(show more)</a>
		<?php endif ?>
	</h4>
	<div id="container">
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
</div>
<?php endif ?>
</div>

<?php if($has_creations): ?>
<div data-tab="creations">
	<div class="card">
		<h4>.games (<?= $places_count ?>)</h4>
		<div id="container">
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
	</div>
</div>
<?php endif ?>
<div data-tab="commentary">
	<?php $page->loadTemplate("layouts/comments/main"); ?>
</div>
<div id="report-banner" class="box">
	got something to report about this user? <a href="<?= $user->getTypedURL("report#profile") ?>">click here!</a>
</div>
<?php $page->loadFooter(); ?>
