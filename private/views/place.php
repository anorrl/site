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
	$page->addStylesheet("/css/comments.css");
	$page->addScript("/js/comments.js");
	$page->addScript("/js/ratings.js");
	$page->addScript("/js/gameservers.js");
	$page->addValue("asset", $place->id);
	$page->addValue("launch", $place_playable_id);
	$page->addValue("universe", $universe->id);
	$place->loadEmbed($page);
	
	$page->loadHeader();
?>
<?php $page->loadTemplate("layouts/comments/templates"); ?>
<style>
	.cog-dropdown ul {
		left: 30px;
	}
</style>
<style>
	.play-btn, .edit-btn {
		font-size: 14px;
		padding: 7px 50px;
		text-align: center;
		margin-bottom: 5px;
		color: white;
		width: 212px;
		padding: 0px;
		background: none;
		background-size: 636px;
		cursor: pointer;
		height: 54px;
		border: 0px;
		background-image: url("/public/images/buttons/item_buttons.png");
	}

	.edit-btn {
		background-position: -212px 0px;
	}

	.play-btn:hover,
	.edit-btn:hover {
		filter: brightness(1.15);
	}

	.play-btn:active {
		background-position: 0 54px;
	}

	.edit-btn:active {
		background-position: -212px 54px;
	}

	table#controls {
		width: 100%;
		text-align: left;
		vertical-align: middle
	}

	#controls td {
		vertical-align: middle;
		height: 48px;
	}

	#controls button {
		display: flex;
		align-items: center;
		gap: 10px;
		background: none;
		border: none;
		cursor: pointer;
		user-select: none;
		font-size: 14px;
		font-family: 'Fira Mono';
	}

	#controls button:hover {
		filter: brightness(1.25);
	}

	#controls button:active {
		cursor:grab;
		text-decoration:underline;
	}

	.ratings-bar {
		border-radius: 2px;
		height: 6px;
		margin: 0px auto;
		background: #666;
		width: 86px;
	}

	.ratings-bar[red] {
		background: #ff0944;
	}

	.ratings-bar[green] {
		background: #19ac19;
	}

	.ratings-bar > div {
		border-radius: 2px;
		height: 100%;
		background: #19ac19;
	}

	.image-container {
		width: 576px;
		height: 324px;
		margin-right: 10px;
	}

	.image-container img {
		width:100%;
		height: 100%;
		border: 1px solid var(--lighter-border-color);
	}

	#place-name, #place-short-name {
		font-size: 25px;
		font-weight: 400;
		margin-top: 5px;
		margin-bottom: 5px;
	}

	#place-short-name {
		max-height: 69px;
		overflow:hidden;
		text-overflow:ellipsis;
	}

	#asset-short-name {
		max-height: 69px;
		overflow:hidden;
		text-overflow:ellipsis;
	}

	#asset-name {
		height: auto;
		background: linear-gradient(0deg,#1a0c23 0%, #492265 100%);
		border: 1px solid var(--border-color);
		margin-top:4px;
	}

	#asset-name-container:hover #asset-short-name {
		display: none;
	}

	#asset-name-container .hidden {
		display: none;
	}

	#asset-name-container:hover .hidden h2 {
		position: absolute;
	}

	#asset-name-container:hover .hidden {
		display: block;
		
	}

	[modal] {
		margin-top: 27px !important;
		padding: 10px;
		text-align: center;
		display: none;
	}

	[modal] a[rel] {
		text-transform: none;
		text-decoration: none;
	}
</style>
<script>
	$(function() {
		$("a[href='open-modal']").click(function() {
			$("#image-modal").modal();
		});

		$("a[href='open-modal']").removeAttr("href");
	})
</script>
<div id="image-modal" class="box" modal>
	<h2>viewing <?= $place->name ?>!</h2>
	<a href="<?= $place->getThumbsUrl()?>" target="__blank"><img data-src="<?= $place->getThumbsUrl()?>" width="900" height="506" style="object-fit: contain"></a>
	<div style="margin-top: 5px;">
		<button class="button" rel="modal:close">close</button>
	</div>
</div>

<h2 class="page-title">.place</h2>
<?php if(!$is_starting_place): ?>
<div class="box" alert="" style="font-family: 'Fira Mono';padding: 15px;font-size: 13px;margin-bottom: 5px;">
	This place is part of <?= $universe->starting_place->name ?>! <a href="<?= $universe->starting_place->getURL() ?>" style="float: right;">Take me there!</a>
</div>
<?php endif ?>

<div class="box" style="display: flex; padding: 10px; position: relative;">
	<div style="flex: 1">
		<div class="image-container">
			<a href="open-modal" style="cursor: pointer">
				<img src="<?= $place_thumbnail ?>">
			</a>
		</div>
	</div>
	
	<div style="flex: 1; text-align: center; margin: 10px; position: relative;">
		<div style="min-height:97px; height: 97px; display: flex; flex-direction: column;">
			<div id="asset-name-container" style="flex: 1">
				<?php if($place_short_name): ?>
				<h2 id="place-short-name"><?= $place_short_name ?></h2>
				<div class="hidden">
					<h2 id="asset-name"><?= $place->name ?></h2>
					<div style="height: 78px;"></div>
				</div>
				<?php else: ?>
					<h2 id="asset-name" style="background: none; border: none; flex: 1"><?= $place->name ?></h2>
				<?php endif ?>
			</div>
			<div style="font-size: 14px; font-style: italic; margin-bottom: 15px;">created by <a href="<?= $place->creator->getURL() ?>"><?= $place_creator_name ?></a></div>
		</div>
		<hr>
		<div style="
				padding-top: 5px;
				height: 120px;
				display: flex;
				align-items: center;
				justify-content: center;
				flex-direction: column;
			">
			<button class="play-btn" onclick="javascript:ANORRL.Launcher.LaunchGame(<?= $place_playable_id ?>)"></button>
			<?php if($is_editable): ?>
			<button class="edit-btn" onclick="javascript:ANORRL.Launcher.LaunchStudio(<?= $id ?>)"></button>
			<?php endif ?>
		</div>
		<hr>
		<table id="controls">
			<tr>
				<td width="90">
					<button style="color: #ffdb5b;" id="fav-btn">
						<img src="/public/images/buttons/favourite_star.gif" width="32">
						<span id="fav-count"><?= $place->favourites_count ?></span>
					</button>
				</td>
				<td>
					<button style="color: #ed4b4b;" id="report-btn">
						<img src="/public/images/buttons/report_flag.gif" width="32">
					</button>
				</td>
				<td>
					<div style="display: flex;align-items: center" class="ratings-container">
						<button style="color: #19ac19;" id="up-btn">
							<span id="up-count">--</span>	
							<img src="/public/images/buttons/thumbs_up.gif" width="32">	
						</button>
						<div style="flex: 1">
							<div class="ratings-bar">
								
							</div>
						</div>
						<button style="color: #ff0944;" id="down-btn">
							<img src="/public/images/buttons/thumbs_down.gif?v=2" width="32">
							<span id="down-count">--</span>
						</button>
					</div>
				</td>
			</tr>
		</table>
	</div>
	<?php if($is_creator): ?>
	<div class="cog-dropdown" style="position: absolute; right: 10px">
		<button class="button cog" style="padding: 2px 4px" class=""><img src="/public/images/icons/cog.png" ></button>
		<ul>
			<?php if($place->isStartingPlace()): ?>
			<li data-actionid="1"><span>&gt;</span> configure</li>
			<li data-actionid="2"><span>&gt;</span> advertise</li>
			<li data-actionid="3"><span>&gt;</span> create badge</li>
			<li data-actionid="4"><span>&gt;</span> shutdown all servers</li>
			<li data-actionid="5"><span>&gt;</span> sex update</li>
			<?php else: ?>
			<li data-actionid="1"><span>&gt;</span> configure</li>
			<li data-actionid="3"><span>&gt;</span> create badge</li>
			<li data-actionid="4"><span>&gt;</span> shutdown all servers</li>
			<?php endif ?>
		</ul>
	</div>
	<?php endif ?>
</div>
<?php if($is_starting_place): ?>
<style>
	#buttons {
		display: flex;
		gap: 5px;
		margin-top: 5px;
		text-align: center;
	}

	#buttons .button {
		flex: 1;
		text-decoration: none;
	}

	#place-stats {
		width: 100%;
		text-align: center;
		table-layout: fixed;
		margin-bottom: 5px;
	}

	#place-stats td * {
		display: block;
	}

	#place-stats td b {
		font-family: monospace;
		font-size: 11px;
		border-bottom: 1px solid #6c3a8c;
		width: 75px;
		margin: 0 auto;
		padding-bottom: 2px;
		margin-bottom: 5px;
	}

	#place-stats td span {
		*font-size: 13px;
	}

	.box[data-tab] {
		display: none;
	}

	.button[selected] {
		background: linear-gradient(0deg,#9c37df 0%, #512270 100%);
		filter: brightness(1.15);
		letter-spacing: 2px;
		text-decoration: underline !important;
	}

	div[data-tab] hr {
		margin-left: 5px;
		margin-right: 5px;
	}

	.nothing {
		margin: 25px auto;
		font-size: 14px;
		font-family:monospace;
		text-align: center;
		color: var(--special-pink);
	}

	.box.badge {
		border-color: var(--lighter-border-color);
		width:100%;
		margin-bottom: 10px;
	}

	.box.badge .img-container {
		border: 1px solid var(--lighter-border-color);
		position: relative;
		height: 150px;
		width: 150px;
	}

	.box.badge #owner {
		position: absolute;
		left: 0px;
		bottom: 0px;
		padding: 2px 4px;
		border: 1px solid var(--border-color);
		border-left: none;
		border-bottom: none;
		background: linear-gradient(0deg,#935d17 0%, #ffa634 100%);
		pointer-events: none;
	}

	.box.badge td {
		vertical-align: top;
	}

	.box.badge #name {
		font-family: 'Fira mono';
		font-size: 15px;
		letter-spacing: 2px;
		width: 760px;
		overflow: hidden;
		text-overflow: ellipsis;
	}

	.box.badge .stat * {
		display: block;
		margin: 5px;
		color: var(--special-pink);
	}

	.box.badge .stat b {
		font-family: 'Fira mono';
		letter-spacing: 2px;
	}

	.box.badge .stat span {
		font-family: monospace;
		font-style: italic;
	}
</style>
<div class="box" id="buttons">
	<a class="button" href="#info" data-tab="info">info</a>
	<a class="button" href="#store" data-tab="store">store</a>
	<a class="button" href="#badges" data-tab="badges">badges</a>
	<a class="button" href="#servers" data-tab="servers">servers</a>
</div>
<div style="margin-top: 5px;">
	<div class="box" data-tab="info" >
		<h3 style="margin: 5px;">.description</h3>
		<hr>
		<div style="margin: 10px 15px; line-height: 1.5em; font-family: monospace; font-size: 11px; color: var(--special-pink)">
			<?= $place_description ?>
		</div>
		<hr>
		<table id="place-stats">
			<td title="<?= Utilities::GetTimeAgo($place->created_at) ?>">
				<b>.created</b>
				<span><?= $place->created_at->format('d/m/Y'); ?></span>
			</td>
			<td title="<?= Utilities::GetTimeAgo($place->last_updatetime) ?>">
				<b>.updated</b>
				<span><?= $place->last_updatetime->format('d/m/Y'); ?></span>
			</td>
			<td>
				<b>.visits</b>
				<span><?= $place->visit_count ?></span>
			</td>
			<td>
				<b>.genre</b>
				<span><?= $place->genre->label() ?></span>
			</td>
			<td>
				<b>.server_size</b>
				<span><?= $place->server_size ?></span>
			</td>
			<td>
				<b>.copylocked</b>
				<span><?= $place->copylocked ? "Yes" : "No" ?></span>
			</td>
		</table>
	</div>
	<div class="box" data-tab="store">
		<h3 style="margin: 5px;">.store</h3>
		<hr>
		<?php if(count($universe->getDeveloperProducts()) > 0): ?>
			<?php // foreach loop them and make em buyable ?>
		<?php else: ?>
			<div class="nothing">This place has no items!</div>
		<?php endif ?>
	</div>
	<div class="box" data-tab="badges">
		<h3 style="margin: 5px;">.badges</h3>
		<hr>
		<?php if(count($place_badges) > 0): ?>
			<div style="padding: 5px;">
			<?php foreach($place_badges as $badge): 
				$badge_description = $badge->description;
				if(strlen(trim($badge_description)) == 0)
					$badge_description = "<b>Seems like $place_creator_name hasn't put anything here...</b>";
				else
					$badge_description = str_replace(PHP_EOL, "<br>", $badge_description);	
			?>
				<table class="box badge">
					<tr>
						<td width="150">
							<div class="img-container">
								<a href="<?= $badge->getURL() ?>">
									<img src="<?= $badge->getThumbsUrl() ?>" width="150">
								</a>

								<?php if(ARLAUTH && SESSION->user->owns($badge)): ?>
								<div id="owner">You own this!</div>
								<?php endif ?>
								
							</div>
						</td>
						<td style="padding: 5px;">
							<div style="min-height: 75px;">
								<div id="name" title="<?= $badge->name ?>"><?= $badge->name ?></div>
								<div style="margin: 5px 10px; line-height: 1.5em; font-family: monospace; font-size: 12px; color: var(--special-pink)"><?= $badge_description ?></div>
							</div>
							<hr>
							<table style="width: 100%;text-align: center;table-layout: fixed;">
								<td class="stat">
									<b>Rarity</b>
									<span><?= $badge->getRarityLabel() ?></span>
								</td>
								<td class="stat">
									<b>Won Yesterday</b>
									<span><?= $badge->getWonYesterdayTimes() ?></span>
								</td>
								<td class="stat">
									<b>Won Ever</b>
									<span><?= $badge->getWonEverTimes() ?></span>
								</td>
							</table>
						</td>
					</tr>
				</table>
			<?php endforeach ?>
			<?php if($universe->hasSecretBadges()): ?>
				<div class="box" style="margin-top: 5px;padding: 10px;text-align: center;font-size: 13px;font-family: monospace;color: var(--special-pink);border-color: var(--lighter-border-color);font-style: italic;letter-spacing: 1px;">
					There maybe some secrets in this game! ;)
				</div>
			<?php endif ?>
			</div>
		<?php else: ?>
			
			<div class="nothing">
				This place has no badges!
				<?php if($universe->hasSecretBadges()): ?>
					<div style="font-size: 12px;color: #9179A2;font-style: italic;margin-top:2px;">but may have some secrets ;)</div>
				<?php endif ?>
			</div>
			
		<?php endif ?>
	</div>
	<style>
		.box.gameserver {
			border-color: var(--line-border-color);
			margin: 5px;
			display: flex;
		}

		.box.gameserver #players{
			padding: 5px;
		}
		.box.gameserver #info {
			display: flex;
			padding: 5px;
			margin: 10px;
			text-align: center;
		}

		.box.gameserver #players {
			display: grid;
  			grid-template-columns: repeat(9, 1fr);
			gap: 5px;
			flex: 1;
			border-right: 1px solid var(--lighter-border-color);
		}

		.box.gameserver #info hr{
			margin: 5px 0px;
		}

		.box.gameserver #info #server-count {
			font-family: monospace;
			font-size: 12px;
			letter-spacing: 1px;
		}

		.player {
			border: 2px solid var(--lighter-border-color);
			width: 80px;
			height: 80px;
			aspect-ratio: 1/1;
			background: #512270;
			background: linear-gradient(180deg,#9c37df 0%, #512270 100%);
		}

		.player img {
			width: 100%;
		}
	</style>
	<div class="player" template>
		<a href=""><img src=""></a>
	</div>
	<div class="box gameserver" template>
		<div id="players">
			
		</div>
		<div id="info">
			<div style="margin: auto">
				<div id="server-count">0/10</div>
				<hr>
				<button class="button">join</button>
			</div>
		</div>
	</div>
	<div class="box" data-tab="servers">
		<h3 style="margin: 5px;">.servers</h3>
		<hr>
		<div id="statuses">
			<div class="status" id="loading-status" style="display: none;">
				<img src="/public/images/ProgressIndicator4White.gif" width="90">
				<br>
				<b>loading servers...</b>
			</div>
			<div class="status" id="nothing-status" style="display: block;">
				<img src="/public/images/noassets.png" width="110">
				<br>
				<b>there's no one playing this game!</b>
			</div>
		</div>
		<div id="gameservers">
			
		</div>
	</div>
</div>
<div style="margin-top: 5px;">
	<?php $page->loadTemplate("layouts/comments/main"); ?>
</div>
<?php endif ?>
<script>
	function cogDisable() {
		$(".cog").removeAttr("active");
		$(".cog-dropdown ul").css("display", "none");
	}

	$(window).click(cogDisable);

	$(".cog").click(function(event) {
		event.stopPropagation();
		var was_active = typeof($(this).attr("active")) == "undefined";
		
		cogDisable();
		if(was_active) {
			$(this).attr("active",true);
			$(this).parent().find("ul").css("display", "block");
		}
	})

	<?php if($is_starting_place): ?>
	$(".cog-dropdown li").click(function() {
		var action = $(this).data("actionid");
		var universe = $("body").data("universe");
		if(action == 1) {
			window.location.href = "/develop/<?= $place->id ?>/configure";
		}
		else if(action == 4) {
			$.post("/universes/"+universe+"/shutdown", function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(ANORRL.MessageBox.Type.ERROR, data['reason']);
			})
		}
		else if(action == 5) {
			ANORRL.MessageBox.Show(ANORRL.MessageBox.Type.ERROR, "not legible for sex...");
		}
	});
	<?php endif ?>

	$(".button[data-tab]").click(function() {
		var type = $(this).data("tab");
		$(".box[data-tab]").hide();
		$(".box[data-tab='"+type+"']").show();
		$(".button[data-tab]").removeAttr("selected");
		$(this).attr("selected", "yes");
	})
	
	function setType(type) {
		if($(".button[data-tab='"+type+"']").length != 0) {
			$(".button[data-tab='"+type+"']").attr("selected", "yes");
			$(".box[data-tab='"+type+"']").show();
		}
		else {
			setType("info");
			window.location.hash = "info";
		}
	}

	var hash = window.location.hash;
	if(hash.startsWith("#"))
		hash = hash.substring(1);

	setType(hash);

	$("#fav-btn").click(function() {
		$.post("/asset/<?= $place->id ?>/favourite", function (data) {
			if(!data['success'])
				ANORRL.MessageBox.Show(ANORRL.MessageBox.Type.ERROR, data['reason']);
			else
				$("#fav-count").html(data['count']);
		})
	});

	$("#up-btn").click(function() {
		ANORRL.Ratings.Rate(true);
	})

	$("#down-btn").click(function() {
		ANORRL.Ratings.Rate(false);
	})
</script>
<?php $page->loadFooter(); ?>
