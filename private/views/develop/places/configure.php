<?php 	
	use anorrl\Asset;
	use anorrl\enums\GearType;
	use anorrl\Page;
	use anorrl\Place;
	use anorrl\Universe;
	use anorrl\enums\Access;
	use anorrl\enums\AssetType;
	use anorrl\enums\ChatOption;
	use anorrl\enums\Genre;

	$user = SESSION->user;

	if(!isset($id))
		redirect("/develop/creations");

	$place = Place::FromID($id);
	if(!$place && Asset::Exists($id))
		redirect(Asset::FromID($id)->getURL());
	elseif(!$place)
		redirect("/develop/creations");

	$universe = Universe::FromID($place->universe);

	if(!$place->isOwner($user))
		redirect("/develop/creations");

	$_SESSION['ANORRL$Asset$ID'] = $place->id;

	$page = new Page("editing: {$place->name}", "anorrl_asset");
	$page->addScript("/js/versions.js");
	$page->addScript("/js/configure.js");
	$page->addValue("asset", $place->id);
	$page->addValue("redirect", $place->getURL());

	$page->loadHeader();
?>
<script>
	function loadTab(type) {
		window.location.hash = type;
		var element = $("li[data-category=\""+type+"\"]")

		if(element.length == 0) {
			loadTab("basic");
			return;
		}

		$("li[data-category]").each(function() {
			$(this).removeAttr("selected");
			$(this).find("img").remove();
		});

		if(type != "version")
			$("#submit-area").show();
		else
			$("#submit-area").hide();
		
		element.attr("selected", "");
		element.find("span").prepend('<img src="/public/images/icons/selection.png">');
		$("[data-tabname]").css("display", "none")
		$("[data-tabname=\""+type+"\"]").css("display", "block");
	}
	$(function() {
		if(window.location.hash == "")
			loadTab("basic")
		else
			loadTab(window.location.hash.substring(1));

		$("li[data-category]").on("click", function() {
			var type = $(this).data("category");

			$("li[data-category]").each(function() {
				$(this).removeAttr("selected");
				$(this).find("img").remove();
			});
			
			if(type != "universe") {
				window.location.hash = type;
				$(this).attr("selected", "");
				$(this).find("span").prepend('<img src="/public/images/icons/selection.png">');
			}

			if(type != "version")
				$("#submit-area").show();
			else
				$("#submit-area").hide();

			if(type == "universe") {
				var universe = $(this).data("uid");
				// universes are different stuff i dont want to fuck with and they have their OWN options sooo
				// yeah
				window.location.href = "/develop/universes/"+universe+"/configure";
			} else {
				$("[data-tabname]").css("display", "none")
				$("[data-tabname=\""+type+"\"]").css("display", "block");
			}
		})

		$("input[value='pick image']").change(function() {
			var reader = new FileReader();
			reader.onload = function (e) {
				$("#game-thumbnail").attr('src', e.target.result);
			};
			reader.readAsDataURL(this.files[0]);
		})
	})

	ANORRL.Versions.CurrentAssetID = <?= $place->id ?>
</script>
<style>
	.fields input[type="checkbox"] {
		margin: 0px;
	}

	.fields {
		*padding: 5px;
	}

	.fields > div  {
		margin-top:5px;
	}

	[data-tabname] {
		display: none;
	}

	input[type="file"] {
		*font-size: 12px;
	}

	[data-tabname="thumbnail"] form * {
		display: block;
		margin: 5px auto;
	}

	.fields > span {
	display: block;
	margin-top: 5px;
	font-size: 11px;
	font-weight: bold;
	letter-spacing: 2px;
	font-style: italic;
	}
</style>
<h2 class="page-title">.editing: <?= $place->name ?></h2>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div style="flex: 0.35; width:250px;min-width: 250px;max-width: 250px;">
		<div class="box">
			<h3 id="filters-heading">.configure</h3>
			<hr>
			<ul class="special">
				<li data-category="basic" class="button" selected><span><img src="/public/images/icons/selection.png"> .basic_settings</span></li>
				<li data-category="thumbnail" class="button"><span>.thumbnail</span></li>
				<li data-category="place" class="button"><span>.advanced_settings</span></li>
				<?php if($place->isStartingPlace()): ?>
					<li data-category="universe" title="configure the WHOLE game (external)" data-uid="<?= $place->universe ?>" class="button"><span>-> .universe_settings</span></li>
				<?php endif ?>

				<li data-category="version" class="button"><span>.version_history</span></li>
			</ul>
			<hr>
			<a href="<?= $place->getURL() ?>" style="text-align: center;display: block;font-size: 14px;font-family: 'Fira Mono';margin-top: 15px;margin-bottom: 8px;">.go_back</a>
		</div>
		<!--<div class="box" style="margin-top:5px">
			<img src="/public/images/randoms/jermafwoomp.png" width="100%">
		</div>-->
	</div>
	<div style="flex: 1; min-width:720px;width:720px;max-width:720px;">
		<form data-action="/develop/<?= $place->id ?>/configure/place" data-redirect="page">
		<div data-tabname="basic" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.basic_settings</h3>
				<hr>
				<div class="box" style="margin: 5px; padding: 10px; border-color: var(--button-border-color);">
					<div class="fields">
						<span>name</span>
						<input class="box input" name="ANORRL$EditPlace$Name" type="text" placeholder="whats a cool name for this game?" minlength="2" maxlength="110" style="width:635px" value="<?= $place->name ?>">
					</div>
					<div class="fields">
						<span>description</span>
						<textarea class="box input" name="ANORRL$EditPlace$Description" placeholder="whats gonna be in here?" style="width:635px; max-width: 635px; height:60px"><?= $place->description ?></textarea>
					</div>
					<?php if($place->type == AssetType::PLACE): ?>
					<table style="width:100%;text-align: center;">
						<td>
							<div class="fields">
								<span>genre</span>
								<select class="box input" name="ANORRL$EditPlace$Genre">
									<?php foreach(Genre::values() as $genre): ?>
									
									<option value="<?= $genre->ordinal() ?>" <?php if($place->genre == $genre): ?>selected<?php endif ?>><?= $genre->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
						<td>
							<div class="fields" title="minimum 1 person! maximum 100 people!">
								<span>server_size</span>
								<input type="number" class="box input" name="ANORRL$EditPlace$ServerSize" style="width:100px" value="<?= $place->server_size ?>" min="1" max="100">
							</div>
						</td>
						<td>
							<div class="fields">
								<span>access</span>
								<select class="box input" name="ANORRL$EditPlace$Access">
									<?php foreach(Access::values() as $access): ?>
									<option value="<?= $access->ordinal() ?>" <?php if($place->access == $access): ?>selected<?php endif ?>><?= $access->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
					</table>
					<?php endif ?>
				</div>
			</div>
		</div>
		<div data-tabname="thumbnail" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.thumbnail</h3>
				<hr>
				<div class="box" data-redirect="page" data-action="/develop/<?= $place->id ?>/configure/place" style="padding: 15px;border-color: var(--button-border-color);text-align: center;">
					<h3 style="margin-bottom: 5px;margin-top: 8px;">.pick_a_thumbnail!</h3>
					<img src="<?= $place->getThumbsUrl() ?>" id="game-thumbnail" style="width: 530px;height: 302px;margin: auto; border: 1px solid var(--border-color);">
					
					<input type="file" name="ANORRL$EditPlace$ThumbnailFile" value="pick image" accept="image/*">
					<a href="javascript:ANORRL.Configure.RemoveThumbnail()">remove</a>
				</div>
			</div>
		</div>
		<div data-tabname="place">
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.advanced_settings</h3>
				<hr>

				<div class="box" style="margin: 5px; padding: 10px; border-color: var(--button-border-color);">
					<table style="margin: 0 auto">
						<tbody><tr><td>
							<div class="fields" style="padding: 5px;">
								<span style="margin-top:0px;">chat_type</span>
								<select class="box input" name="ANORRL$EditPlace$ChatOption">
									<?php foreach(ChatOption::values() as $chattype): ?>
									<option value="<?= $chattype->ordinal() ?>"  <?php if($place->chat_option == $chattype): ?>selected<?php endif ?>><?= $chattype->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
						<td>
							<div class="fields" style="padding: 5px;">
								<span style="margin-top:0px;">allowed_gears</span>
								<select class="box input" name="ANORRL$EditPlace$GearType">
									<?php foreach(GearType::values() as $gear): ?>
									<option value="<?= $gear->ordinal() ?>" <?php if($place->gears_allowed == $gear): ?>selected<?php endif ?>><?= $gear->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
						<td>
							<div class="fields-inline" style="padding: 5px">
								<input type="checkbox" name="ANORRL$EditPlace$CopylockedBox" <?php if($place->copylocked): ?>checked<?php endif ?>>
								<span>copy-locked</span>
							</div>
							<div class="fields-inline" style="padding: 5px; padding-top: 0px;">
								<input type="checkbox" name="ANORRL$EditPlace$CommentsBox" <?php if($place->comments_enabled): ?>checked<?php endif ?>>
								<span>comments_allowed</span>
							</div>
						</td>
					</tr></tbody></table>
				</div>
			</div>
		</div>
		<div class="box"style="padding: 10px; margin-top: 5px;" id="submit-area">
			<input class="button" type="submit" value="update">
			<!--&nbsp;
			<input class="button" type="submit" value="cancel">-->
		</div>
		</form>
		<div data-tabname="version">
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.version_history</h3>
				<hr>
				
				<table cellspacing="10" style="width: 60%; margin: 0 auto" id="versions-container">
					<tr header>
						<td align="center">
							<strong>.action</strong>
						</td>
						<td align="center">
							<strong>.version</strong>
						</td>
						<td align="center">
							<strong>.created</strong>
						</td>
					</tr>
				</table>
				<div id="pager">
					<hr>
					<form data-action="/develop/<?= $place->id ?>/configure/publish" data-redirect="no" data-success="Successfully published asset!">
						<h4 id="filter-name" style="font-size: 13px;">.publish</h4>
						<hr style="margin: 5px 185px;">
						<input type="file" name="ANORRL$EditPlace$Version$File" accept=".arl,.arlx"><br>
						<hr style="margin: 5px 185px;">
						<input class="button" type="submit" value="update" style="margin-top:5px;">
					</form>
					<hr style="margin: 15px -15px;">
					<a href="javascript:ANORRL.Versions.PrevPage()" id="back-pager">&lt;&lt; back</a>
					<input class="box input" type="text" maxlength="3" value="1"> of <span id="page-counter">1</span>
					<a href="javascript:ANORRL.Versions.NextPage()" id="next-pager">next &gt;&gt;</a>
				</div>
				
			</div>
		</div>
		
	</div>
</div>		
<?php $page->loadFooter(); ?>