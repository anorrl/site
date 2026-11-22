<?php
	use anorrl\Page;
	use anorrl\enums\Access;
	use anorrl\enums\AssetType;
	use anorrl\enums\ChatOption;
	use anorrl\enums\GearType;
	use anorrl\enums\Genre;

	$page = new Page("Create a game");

	$user = SESSION->user;

	if(!$user->canCreateGames())
		die("You can't create anymore games! You hit the limit of 10!");

	$username = str_ends_with($user->name, "s") ? "{$user->name}'" : "{$user->name}'s";
	$game_count = $user->getOwnedAssetsCount(AssetType::GAME, "", true, true) + 1;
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
		
			window.location.hash = type;
			$(this).attr("selected", "");
			$(this).find("span").prepend('<img src="/public/images/icons/selection.png">');

			$("[data-tabname]").css("display", "none")
			$("[data-tabname=\""+type+"\"]").css("display", "block");
			
		})

		$("form").submit(function(e) {
			e.preventDefault();

			$.ajax("/develop/publish/game", {
				method: 'POST',
				data: $(this).serializeFiles(),
				processData: false,
				contentType: false,
				success(data) {
					if(!data['success'])
						ANORRL.MessageBox.Show(2, data['reason']);
					else {
						if(data["reason"]) {
							ANORRL.MessageBox.Show(1, data['reason']);
						} else {
							ANORRL.MessageBox.Show(0, "Successfully created a game!", function () {
								window.location.href = data['url'];
							})
						}
					}
				},
				error() {
					ANORRL.MessageBox.Show(2, "Something went wrong with the publishing!");
				},
			});
		});

		$("input[type='file']").change(function() {
			var reader = new FileReader();
			reader.onload = function (e) {
				$("#game-thumbnail").attr('src', e.target.result);
			};
			reader.readAsDataURL(this.files[0]);
		})

		$("input[value='cancel']").click(function(e) {
			e.preventDefault();

			window.location.href = "/develop/creations/games";
		})
	})
</script>
<style>
	.fields > span {
		display: block;
		margin-top: 5px;
		font-size: 11px;
		font-weight: bold;
		letter-spacing: 2px;
		font-style: italic;
	}

	[data-tabname] {
		*min-height:275px;
	}

	table td {
		vertical-align: middle;
	}
</style>
<h2 class="page-title">.create_a_game</h2>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div style="flex: 0.35; width:250px;min-width: 250px;max-width: 250px;">
		<div class="box">
			<h3 id="filters-heading">.configure</h3>
			<hr>
			<ul class="special">
				<li data-category="basic"     class="button" selected><span><img src="/public/images/icons/selection.png"> .basic_settings</span></li>
				<li data-category="thumbnail" class="button" selected><span><img src="/public/images/icons/selection.png"> .thumbnail</span></li>
				<li data-category="advanced"  class="button" selected><span><img src="/public/images/icons/selection.png"> .advanced_settings</span></li>
			</ul>
		</div>
		<!--<div class="box" style="margin-top:5px">
			<img src="/public/images/randoms/jermafwoomp.png" width="100%">
		</div>-->
	</div>
	<form style="flex: 1; min-width:720px;width:720px;max-width:720px;" method="POST" enctype="multipart/form-data">
		<div data-tabname="basic" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.basic_settings</h3>
				<hr>
				<div class="box" style="margin: 5px; padding: 10px; border-color: var(--button-border-color);">
					<div class="fields">
						<span>name</span>
						<input class="box input" name="ANORRL$PublishGame$Name" type="text" placeholder="whats a cool name for this game?" minlength="2" maxlength="110" style="width:635px" value="<?= $username ?> Game Number: <?= $game_count ?>">
					</div>
					<div class="fields">
						<span>description</span>
						<textarea class="box input" name="ANORRL$PublishGame$Description" placeholder="whats gonna be in here?" style="width:635px; max-width: 635px; height:60px"></textarea>
					</div>
					<table style="width:100%;text-align: center;">
						<td>
							<div class="fields">
								<span>genre</span>
								<select class="box input" name="ANORRL$PublishGame$Genre">
									<?php foreach(Genre::values() as $genre): ?>
									<option value="<?= $genre->ordinal() ?>"><?= $genre->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
						<td>
							<div class="fields" title="minimum 1 person! maximum 100 people!">
								<span>server_size</span>
								<input type="number" class="box input" name="ANORRL$PublishGame$ServerSize" style="width:100px" value="10" min="1" max="100">
							</div>
						</td>
						<td>
							<div class="fields">
								<span>access</span>
								<select class="box input" name="ANORRL$PublishGame$Access">
									<?php foreach(Access::values() as $access): ?>
									<option value="<?= $access->ordinal() ?>"><?= $access->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
					</table>
				</div>
			</div>
		</div>
		<div data-tabname="thumbnail" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.thumbnail</h3>
				<hr>
				<div class="box" style="padding: 15px;border-color: var(--button-border-color);text-align: center;">
					<h3 style="margin-bottom: 5px;margin-top: 8px;">.pick_a_thumbnail!</h3>
					<img src="/public/images/thumbnails/unavailable.png" id="game-thumbnail" style="width: 530px;height: 302px;margin: auto; border: 1px solid var(--border-color);">
					<input type="file" name="ANORRL$PublishGame$Thumbnail" value="pick image" accept="image/*">
				</div>
			</div>
		</div>
		<div data-tabname="advanced" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.advanced_settings</h3>
				<hr>
				<div class="box" style="margin: 5px; padding: 10px; border-color: var(--button-border-color);">
					<table style="margin: 0 auto">
						<td>
							<div class="fields" style="padding: 5px;">
								<span style="margin-top:0px;">chat_type</span>
								<select class="box input" name="ANORRL$PublishGame$ChatOption">
									<?php foreach(ChatOption::values() as $chattype): ?>
									<option value="<?= $chattype->ordinal() ?>"><?= $chattype->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
						<td>
							<div class="fields" style="padding: 5px;">
								<span style="margin-top:0px;">allowed_gears</span>
								<select class="box input" name="ANORRL$PublishGame$GearType">
									<?php foreach(GearType::values() as $gear): ?>
									<option value="<?= $gear->ordinal() ?>" <?php if($gear == GearType::NONE): ?>selected<?php endif ?>><?= $gear->label() ?></option>
									<?php endforeach ?>
								</select>
							</div>
						</td>
						<td>
							<div class="fields-inline" style="padding: 5px">
								<input type="checkbox" name="ANORRL$PublishGame$CopylockedBox" checked>
								<span>copy-locked</span>
							</div>
							<div class="fields-inline" style="padding: 5px; padding-top: 0px;">
								<input type="checkbox" name="ANORRL$PublishGame$CommentsBox" checked>
								<span>comments_allowed</span>
							</div>
						</td>
					</table>
				</div>
			</div>
		</div>
		<div class="box"style="padding: 10px; margin-top: 5px;">
			<input class="button" type="submit" value="create_game">
			&nbsp;
			<input class="button" type="submit" value="cancel">
		</div>
	</form>
</div>	
<?php $page->loadFooter(); ?>