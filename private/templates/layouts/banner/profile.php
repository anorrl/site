<?php 

use anorrl\utilities\ClientDetector;
	// THIS FUCKING SUCKS

	$user = $this->profile_user;
	$owner = ARLAUTH ? $user->id == SESSION->user->id : false;
	$online = $user->isOnline();
	$items = $user->getWearing(null, true);
	$friends = $user->getFriends();
	$friends_count = count($friends);
	$followers_count = $user->getFollowersCount();
	$following_count = $user->getFollowingCount();
	$list_icon = $user->getSettings()->playerlisticon;
	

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
?>
<div id="profile-container" style="background-image: url('<?= $user->getThumbsUrlBanner() ?>');">
	<table style="padding: 15px 30px;width: 100%;">
		<td width="160">
			<div id="profile-picture">
				<?php if($owner && !ClientDetector::IsStudio()): ?>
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
		</td>

		<td id="profile-stats"> 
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
			<?php if($owner && !ClientDetector::IsStudio()): ?>
			<div id="banner-controls">
				<button class="button" data-method="upload-banner">change</button>
				<button class="button" data-method="remove-banner">delete</button>
			</div>
			<?php endif ?>
		</td>	
		
	</table>
</div>