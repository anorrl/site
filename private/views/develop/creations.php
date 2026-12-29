<?php
	use anorrl\Page;

	if(!isset($type))
		redirect("/develop/creations/games");

	if(!file_exists(__DIR__."/creations/$type.php"))
		redirect("/develop/creations/games");

	$user = SESSION->user;

	$page = new Page("Creations", "develop");
	$page->addScript("/js/creations.js");

	$page->loadHeader();

	function generate($type, array $items = []) {

		foreach($items as $item) {
			if(strcmp($type, $item) == 0) {
				echo <<<EOT
				<li data-category="$item" class="button" selected>
					<span>
						<img src="/public/images/icons/selection.png">
						.$item
					</span>
				</li>
				EOT;	
			}
			else{
				echo <<<EOT
				<li data-category="$item" class="button"><span>.$item</span></li>
				EOT;
			}
		}
	}

	function generate_statuses() {
		echo <<<EOT
		<div id="statuses">
			<div class="status" id="loading-status">
				<img src="/public/images/ProgressIndicator4White.gif" width="90">
				<br>
				<b>finding items...</b>
			</div>
			<div class="status" id="nothing-status">
				<img src="/public/images/noassets.png" width="110">
				<br>
				<b>couldn't find any items like that...</b>
			</div>
		</div>
		EOT;
	}

	function generate_header(string $type, bool $can_create = true, string|null $custom_create = null) {
		$create_panel = "";
		if($can_create) {
			$create_panel = <<<EOT
			<td style="text-align: right;">{replaceme}</td>
			EOT;

			$create_panel = str_replace(
				"{replaceme}",
				$custom_create ? 
					$custom_create :
					'<input type="submit" class="button" value="create new asset" createbtn>',
				$create_panel
			);
		}

		echo <<<EOT
		<table style="width: 100%">
			<td>
				<h2>.{$type} <input id="search-box" placeholder="search whatever dude..."> <button id="search-btn">search</button></h2>
			</td>
			$create_panel
		</table>
		EOT;

	}

	function generate_generic_template_item(bool $renderable = false) {
		$render_button = $renderable ? '<li data-actionid="4"><span>&gt;</span> render</li>' : "";

		echo <<<EOT
		<div class="item" id="name" title template>
			<a href id="url">
				<img id="thumbnail" data-src>
				<span id="name"></span>
			</a>
			<div id="onsale" href>
				<span onsale-tag >on-sale</span>
				<span offsale-tag>off-sale</span>
				<div id="priced" href>
					<span free-tag>free</span>
					<span price-tag><img src="/public/images/icons/traffic_cone.png"><span id="price" html></span></span>
				</div>
			</div>
			<div class="cog-dropdown">
				<button class="button cog" style="padding: 5px 10px" class=""><img src="/public/images/icons/cog.png" ></button>
				<ul>
					<li data-actionid="1"><span>&gt;</span> configure</li>
					<li data-actionid="2"><span>&gt;</span> advertise</li>
					<li data-actionid="3" id="onsale" href>
						<span>&gt;</span>
						<span onsale-tag>take off-sale</span>
						<span offsale-tag>put on-sale</span>
					</li>
					$render_button
				</ul>
			</div>
		</div>
		EOT;

	}
?>
<style>
	ul.special .heading {
		user-select: none;
	}

	ul.special .heading h3 {
		letter-spacing: 5px;
		font-size: 13px;

		margin: -2px 3px;
		padding: 5px;
		text-align: center;
		font-weight: bold;
		font-style: italic;
	}
	/* prolly just make the h3 have borders... */
	ul.special .heading hr {
		margin: 5px 5px;
	}

	#panel {
		flex: 1;
	}

	#panel .box h2 {
		margin: 5px 0px;
	}

	div[data-loadtype] {
		padding: 5px;
	}

	div[data-loadtype][grid] {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
	}

	.cog-dropdown ul {
		left: 49px;
	}

		.item {
		user-select: none;
		width: 100%;
		transition: transform 0.25s;
		text-align: center;
		padding: 10px 5px;
		position: relative;
	}

	.item #thumbnail {
		width: 160px;
		height: 160px;
		object-fit: cover;
		border: 1px solid var(--border-color);
	}

	.item:hover {
		border: 2px solid var(--border-color);
		margin: -2px;
		background: linear-gradient(180deg,#1a0c23 0%, #492265 100%);

		transform: scale(1.05);
		position: relative;
	}

	.item:hover #thumbnail {
		border: none;
	}

	.item span#name {
		display: inline-block;
		font-size: 13px;
		font-weight: bold;
		width: 160px;
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
		padding-top: 5px;
		text-align: center;
		margin: 0 auto;
	}

	.item .cog-dropdown {
		position: absolute;
		top: 0px;
		right: 0px;
	}

	.item:hover a span {
		text-decoration: underline;
	}

	.item > #onsale[href] > * {
		display: none;
		font-weight: bold;
		font-style: italic;
		letter-spacing: 2px;
	}

	.item > #onsale [onsale-tag] {
		color: chartreuse;
	}

	.item > #onsale [offsale-tag] {
		color: gray;
	}

	.item > #onsale  div#priced,
	.item > #onsale[href="true"]  [onsale-tag],
	.item > #onsale[href="false"] [offsale-tag] {
		display: block;
	}

	.item > #onsale > #priced {
		margin-top: 3px;
		color: #dabcd6;
	}

	.item > #onsale > #priced > * {
		display: none;
	}

	.item > #onsale > #priced[href="true"]  [price-tag],
	.item > #onsale > #priced[href="false"] [free-tag] {
		display: block;
	}

	.item > #onsale > #priced [price-tag] img {
		margin-bottom: -5px;
		margin-right: 3px;
	}

	.item .cog-dropdown #onsale[href] [onsale-tag],
	.item .cog-dropdown #onsale[href] [offsale-tag] {
		display: none;
	}

	.item .cog-dropdown #onsale[href="true"]  [onsale-tag],
	.item .cog-dropdown #onsale[href="false"] [offsale-tag] {
		display: inline;
	}

	#search-box {
		padding: 3px 5px;
	}

	#search-btn {
		font-size: 13px;
		padding: 3px 5px;
	}

	#container {
		padding: 5px;
	}

	#container ul {
		padding: 0px;
	}
</style>
<script>
	$(function() {
		$("li[data-category]").on("click", function() {
			var type = $(this).data("category");
			if(type == "<?= $type ?>")
				return;

			window.location.href = "/develop/creations/"+type;
		})
	})

	ANORRL.Creations.HandleDropdownClick = function(event) {
		var assetid = $(this).parent().data("id");
		var action = $(this).data("actionid");

		if(action == 1) {
			window.location.href = "/develop/"+assetid+"/configure";
		}
		else if(action == 3) {
			//
			$.post("/asset/"+assetid+"/toggle-sale", function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				
				ANORRL.Creations.Refresh();
			})
		}
		else if(action == 4) {
			$.post("/asset/"+assetid+"/render", function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				
				ANORRL.Creations.Refresh();
			})
		}
	}

	ANORRL.Creations.HandleCogClick = function(event) {
		event.stopPropagation();

		var was_active = typeof($(this).attr("active")) == "undefined";

		ANORRL.Creations.HandleWindowClick();

		if(was_active) {
			$(this).attr("active",true);
			$(this).parent().find("ul").css("display", "block");
		}

		$(this).parent().parent().css("z-index", 999);
	};
</script>
<h2 class="page-title">.creations</h2>
<div class="box" style="margin-bottom: 5px;font-size: 18px;font-family: 'Fira Mono';padding: 10px;">
	.creations
</div>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div style="flex: 0.35">
		<div class="box" style="margin: 5px;"><h3 id="filters-heading">.categories</h3></div>
		<div class="card">
			<h2>.development</h2>
			<div id="container">
				<ul class="special">
					<?php generate($type, [
						"games",
						"places",
						"decals",
						"audio",
						"meshes",
						"models",
						"animations"
					]); ?>
				</ul>
			</div>
		</div>
		<div class="card">
			<h2>.accessories</h2>
			<div id="container">
				<ul class="special">
					<?php generate($type, [
						"hats",
						"faces",
						"shirts",
						"t-shirts",
						"pants",
						"body_type",
						"emotes"
					]); ?>
				</ul>
			</div>
		</div>
		<?php if($user->admin): ?>
		<div class="card">
			<h2>.admin</h2>
			<div id="container">
				<ul class="special">
					<?php generate($type, [
						"gears",
						"images",
						"lua",
					]); ?>
				</ul>
			</div>
		</div>
		<?php endif ?>
	</div>
	<?php require __DIR__."/creations/$type.php" ?>
</div>		
<?php
	$page->loadFooter();
?>