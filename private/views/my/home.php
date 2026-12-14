<?php
	use anorrl\Page;
	use anorrl\utilities\FileSplasher;
	use anorrl\utilities\Utilities;

	$user = SESSION->user;

	$rand_status = new FileSplasher("home/statuses", false, "Home\$Random\$Status")->getRandomSplash();
	$hello = new FileSplasher("home/hello", false, "Home\$Random\$Hello")->getRandomSplash();

	$rand_status = str_replace("\"", "&quot;", $rand_status);
	
	$recentlyplayed = $user->getRecentlyPlayedGames(2);

	$friends_upper_limit = 4;

	$friends = $user->getFriends();
	$friends_count = count($friends);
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

	$page = new Page(".home", "my/home");
	$page->clearStylesheets();

	$page->addStylesheet("/css/home.css");
	$page->addScript("/js/home.js");

	$page->loadHeaderV2();
?>
<table style="width: 100%">
	<td style="vertical-align: top;">
		<div class="card" style="width: fit-content; font-size: 14px; margin: 15px 5px;">
			<h2>.home</h2>
			<div id="container">
				<?= trim($hello) ?>, <?= $user->name ?>...
			</div>
		</div>

		<div class="card" >
			<h2>.status</h2>
			<div id="container">
				<div style="font-size:15px;">what's on your mind?</div>
				<div style="margin-top:5px;" id="feeds-post-container">
					<div id="result-post"></div>
					<textarea type="text" minlength="4" maxlength="256" placeholder="<?= $rand_status ?>" style="width: 416px;resize: vertical;"></textarea>
					<button class="button" style="margin-top: 5px">submit_status</button>
				</div>
				
			</div>
		</div>
		<div class="card" >
			<h2>.feed</h2>
			<div id="container">
				<div id="statuses">
					<div class="status" id="loading-status">
						<img src="/public/images/ProgressIndicator4White.gif" width="90">
						<br>
						<b>loading feed...</b>
					</div>
					<div class="status" id="nothing-status">
						<img src="/public/images/noassets.png" width="110">
						<br>
						<b>couldn't find anyone!</b>
					</div>
				</div>

				<div id="feeds">
					
				</div>
				
				<div id="pager" style="display:none">
					<hr style="margin-bottom: 15px;">
					<a href="javascript:ANORRL.Home.DeadvanceFeed()" id="back-pager">&lt;&lt; back</a>
					<span id="page-counter">1 of 1</span>
					<a href="javascript:ANORRL.Home.AdvanceFeed()" id="next-pager">next &gt;&gt;</a>
				</div>
			</div>
		</div>
	</td>
	<td style="vertical-align: top;">
		<div class="card">
			<h2>.recently_played</h2>
			<div id="container">


				<?php if(count($recentlyplayed) > 1): ?>
				<?php
					$game1 = $recentlyplayed[0];
					$game2 = $recentlyplayed[1];
				?>
				<table class="game" style="width: 100%; text-align: left;" title="<?= $game1->name ?>">
					<td width="190">
						<a href="<?= $game1->getUrl() ?>"><img data-src="<?= $game1->getThumbsUrl() ?>" width="180" height="102"></a>
					</td>
					<td>
						<a id="name" href="<?= $game1->getUrl() ?>"><?= $game1->name ?></a>
						<div id="creator"><a href="<?= $game1->creator->getUrl() ?>"><?= $game1->creator->name?></a></div>
						<div id="played"><?= Utilities::GetTimeAgo($game1->getLastVisited($user)) ?></div>
						
						<button class="play-btn"></button>
					</td>
				</table>
				<table class="game" style="width: 100%; text-align: right;" title="<?= $game2->name ?>">
					<td>
						<a id="name" href="<?= $game2->getUrl() ?>"><?= $game2->name ?></a>
						<div id="creator"><a href="<?= $game2->creator->getUrl() ?>"><?= $game2->creator->name?></a></div>
						<div id="played"><?= Utilities::GetTimeAgo($game2->getLastVisited($user)) ?></div>
						
						<button class="play-btn"></button>
					</td>
					<td width="190">
						<a href="<?= $game2->getUrl() ?>"><img data-src="<?= $game2->getThumbsUrl() ?>" width="180" height="102"></a>
					</td>
				</table>
				<?php else: ?>
				<div style="font-size: 14px;text-align: center;margin: 10px;margin-top: 30px;font-family: 'Fira Mono';">
					go play sum games kid!
				</div>
				<?php endif ?>
			</div>
		</div>
		<div class="card">
			<h2>.friends <a href="/my/friends">[manage]</a></h2>
		<div id="container">
			<?php if($has_friends): ?>
			<div style="margin: 0px -5px;">
				<?php foreach($friends as $friend): 
					$status = $friend->getOnlineActivity(); ?>
					<table class="friend">
						<td id="user">
							<a href="<?= $friend->getUrl() ?>">
								<img data-src="<?= $friend->getThumbsUrl() ?>" width="50">
							</a>
						</td>
						<td id="content" style="vertical-align: top;">
							<div id="name"><a href="<?= $friend->getUrl() ?>"><?= $friend->name ?></a></div>
							<?php if($friend->isOnline()): ?>
							<div id="activity" online><?= str_contains($status, "[") ? $status : "[ $status ]" ?></div>
							<?php else: ?>
							<div id="activity" offline>[ Offline ]</div>
							<?php endif ?>
							<div id="status"><?= $friend->getLatestStatus()->content ?? '' ?></div>
						</td>
					</table>
				<?php endforeach ?>
			</div>
			<?php else: ?>
			<div style="font-size: 14px;text-align: center;margin: 35px 0px;/*! margin-top: 30px; */font-family: 'Fira Mono';">you have no friends :(</div>
			<?php endif ?>
			
			<?php if($too_many_friends): ?>
				<hr>
				<div id="view-all"><a href="/my/friends">view all (<?= $friends_count ?>)</a></div>
			<?php endif ?>
		</div>
		</div>
		<!-- TODO: LATER 
		<div class="card">
			<h2>.recommended_games</h2>
			<div id="container">
				<table style="width: 100%; text-align: left;">
					<td width="190">
						<img src="/public/images/thumbnails/unavailable.png" width="180" height="102">
					</td>
					<td>
						<a href="" style="font-size: 20px;">game name</a>
						<div style="margin: 5px 0px">creator</div>
						<button class="play-btn"></button>
					</td>
				</table>
				<table style="width: 100%; text-align: right;">
					
					<td>
						<a href="" style="font-size: 20px;">game name</a>
						<div style="margin: 5px 0px">creator</div>
						<button class="play-btn"></button>
					</td>
					<td width="190">
						<img src="/public/images/thumbnails/unavailable.png" width="180" height="102">
					</td>
				</table>
			</div>
		</div>
		<div class="card">
			<h2>.new_items</h2>
			<div id="container">
				
			</div>
		</div>-->
	</td>
</table>
<table class="feed-item" template style="display: none">
	<td id="user">
		<a href="">
			<img src="/public/images/spinner100x100_white.gif">
		</a>
	</td>
	<td id="content">
		<a href=""><div id="name"></div></a>
		<code></code>
		<img id="scroll-arrow" src="/public/images/icons/feed-dropdown_arrow.png" title="This has more content! Scroll!">
		<div id="date-posted">posted <span id="date">DD/MM/YYYY</span><a href="" id="report">.report</a></div>
	</td>
</table>

<?php
	$page->loadFooterV2();
	unset($_SESSION['ANORRL$Home$StatusResult']);
?>