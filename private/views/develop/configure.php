<?php 	
	use anorrl\Asset;
	use anorrl\Badge;
	use anorrl\Page;
	use anorrl\Universe;
	use anorrl\utilities\AssetTypeUtils;
	use anorrl\enums\AssetType;
	
	$user = SESSION->user;

	if(!isset($id))
		redirect("/develop/creations");

	$asset = Asset::FromID($id);
	$universe = Universe::FromID($asset->universe);

	if(!$asset)
		redirect("/my/creations");

	if($asset->type == AssetType::PLACE) {
		redirect("/develop/places/$id/configure");
	}

	if($asset->type == AssetType::BADGE)
		$asset = Badge::FromID($id);

	if(!$asset->isOwner($user))
		redirect("/develop/creations");

	$_SESSION['ANORRL$Asset$ID'] = $asset->id;

	$sellable = AssetTypeUtils::IsSellable($asset->type) && !$asset->owner_only;
	$updateable = AssetTypeUtils::IsUpdateable($asset->type);

	$page = new Page("editing: {$asset->name}", "anorrl_asset");
	$page->addScript("/js/versions.js");
	$page->addScript("/js/configure.js");
	$page->addValue("asset", $asset->id);
	$page->addValue("redirect", $asset->getURL());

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
		<?php if($asset->type == AssetType::AUDIO): ?>
		$("input[thumbs]").on("change keydown keyup", function() {
			var value = $(this).val();
			if(!isNumeric(value))
				return;

			var id = Number(value);
			if(id <= 0)
				return;
			$("img[cover-art]").attr("src", "/public/images/spinner100x100_white.gif");
			
			// whatever
			$.get("/develop/asset/"+id+"/get-thumbs", function(data) {
				if(data["success"])
					$("img[cover-art]").attr("src", data['url']);
				else
					$("img[cover-art]").attr("src", "/public/images/thumbnails/unavailable-320.jpg");
			})
		});
		<?php endif ?>
	});

	ANORRL.Versions.CurrentAssetID = <?= $asset->id ?>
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
<h2 class="page-title">.editing: <?= $asset->name ?></h2>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div style="flex: 0.35; width:250px;min-width: 250px;max-width: 250px;">
		<div class="box">
			<h3 id="filters-heading">.configure</h3>
			<hr>
			<ul class="special">
				<li data-category="basic" class="button" selected><span><img src="/public/images/icons/selection.png"> .basic_settings</span></li>
				<?php if($asset->type == AssetType::AUDIO):?>
					<li data-category="metadata" class="button"><span>.metadata</span></li>
				<?php endif ?>
				<?php if($updateable): ?>
					<li data-category="version" class="button"><span>.version_history</span></li>
				<?php endif ?>
			</ul>
			<hr>
			<a href="javascript:history.back()" style="text-align: center;display: block;font-size: 14px;font-family: 'Fira Mono';margin-top: 15px;margin-bottom: 8px;">.go_back</a>
		</div>
		<?php $page->loadTemplate("layouts/configure/tv"); ?>
	</div>
	<div style="flex: 1; min-width:720px;width:720px;max-width:720px;">
		<div data-tabname="basic" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.basic_settings</h3>
				<hr>
				<form data-action="/develop/<?= $asset->id ?>/configure/settings">
					<div class="box" style="display: flex; margin: 5px; padding: 10px; border-color: var(--button-border-color);">
						<div style="flex: 1">
							<div class="fields">
								<span>name</span>
								<input class="box input" name="ANORRL$EditItem$Name" type="text" placeholder="whats a cool name for this game?" minlength="2" maxlength="110" style="width:525px" value="<?= $asset->name ?>">
							</div>
							<div class="fields">
								<span>description</span>
								<textarea class="box input" name="ANORRL$EditItem$Description" placeholder="whats gonna be in here?" style="width:525px; max-width: 525px; height:60px"><?= $asset->description ?></textarea>
							</div>
							<div class="fields">
								<div>price</div>
								<input type="number" class="box input" name="ANORRL$EditItem$Price" min="0" max="99999" value="<?= $asset->price ?>">
							</div>
						</div>

						<div>
							<div class="fields">
								<span>toggles</span>
							</div>
							<div class="box" style="display:flex;border-color: var(--button-border-color);height: 108px; padding: 5px;">
								<div style="margin: auto;">
									<?php if($asset->type != AssetType::BADGE): ?>
									<div class="fields.checkbox" style="padding: 5px">
										<input type="checkbox" name="ANORRL$EditItem$PublicBox" <?php if($asset->public): ?>checked<?php endif ?>>
										<span>public</span>
									</div>
									<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
										<input type="checkbox" name="ANORRL$EditItem$CommentsBox" <?php if($asset->comments_enabled): ?>checked<?php endif ?>>
										<span>comments</span>
									</div>
									<?php if($sellable): ?>
									<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
										<input type="checkbox" name="ANORRL$EditItem$OnSaleBox" <?php if($asset->onsale): ?>checked<?php endif ?>>
										<span>on sale</span>
									</div>
									
									<?php endif ?>
									<?php else: ?>
									<div class="fields.checkbox">
										<span>secret</span>
										<input type="checkbox" name="ANORRL$EditItem$PublicBox" <?php if($asset->secret): ?>checked<?php endif ?>>
									</div>
									<?php endif ?>
								</div>
							</div>
						</div>
					</div>

					<input class="button" type="submit" value="update" style="margin-top:5px;">
				</form>
			</div>
		</div>
		<?php if($asset->type == AssetType::AUDIO): ?>
		<div data-tabname="metadata">
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.metadata</h3>
				<hr>
				<form data-action="/develop/<?= $asset->id ?>/configure/audio">
					<div style="text-align: center">
						<img data-src="<?= $asset->getThumbsUrl() ?>" width="300" height="300" style="object-fit: scale-down;" cover-art>
						<br>
						<input class="box input" type="text" name="ANORRL$EditAudio$Metadata$AlbumID" list="decalsList" placeholder="Decal/Image ID here!" thumbs/>
						<datalist id="decalsList">
							<?php foreach(SESSION->user->getOwnedAssets(AssetType::IMAGE, '', true) as $image): ?>
								<option value="<?= $image->id ?>"><?= $image->name ?> (<?= $image->id ?>)</option>
							<?php endforeach ?>
						</datalist>
					</div>
					<hr>
					<input class="button" type="submit" value="update" style="margin-top:5px;">
				</form>
			</div>
		</div>
		<?php endif ?>

		<?php if($updateable): ?>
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
					<form data-action="/develop/<?= $asset->id ?>/configure/publish" data-redirect="no" data-success="Successfully published asset!">
						<h4 id="filter-name" style="font-size: 13px;">.publish</h4>
						<hr style="margin: 5px 185px;">
						<input type="file" name="ANORRL$EditItem$Version$File" accept=".arl,.arlx"><br>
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
		<?php endif ?>
	</div>
</div>		
<?php $page->loadFooter(); ?>