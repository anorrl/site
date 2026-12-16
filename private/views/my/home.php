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
	$page->addStylesheet("/css/home.css");
	$page->addScript("/js/home.js");

	$page->loadHeader();
?>
<table style="width: 100%">
	<td style="vertical-align: top;" width="50%">
		<div class="card" style="width: fit-content; font-size: 14px; margin: 15px 5px;">
			<h2>.home</h2>
			<div id="container">
				<?= trim($hello) ?>, <?= $user->name ?>...
			</div>
		</div>

		<div class="card">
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
			<h2>.notice</h2>
			<div id="container" style="text-align: center">
				section about to be reworked because it was ass.
			</div>
		</div>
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
	$page->loadFooter();
	unset($_SESSION['ANORRL$Home$StatusResult']);
?>