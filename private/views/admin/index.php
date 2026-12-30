<?php
	use anorrl\Page;

	if(!isset($type))
		redirect("/admin/applications");

	if(!file_exists(__DIR__."/panels/$type.php"))
		redirect("/admin/applications");

	$user = SESSION->user;

	$page = new Page("Admin", "admin");
	$page->addScript("/js/admin.js");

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
</style>
<script>
	$(function() {
		$("li[data-category]").on("click", function() {
			var type = $(this).data("category");
			if(type == "<?= $type ?>")
				return;

			window.location.href = "/admin/"+type;
		})
	})
</script>
<h2 class="page-title">.admin_panel</h2>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div class="box" style="flex: 0.35">
		<h3 id="filters-heading">.admin</h3>
		<hr>
		<ul class="special" style="width: 180px;padding: 0px">
			<?php generate($type, [
				"applications",
				"reports",
				
				"logs",
				"config",
			]); ?>
			<!--<div class="heading"><hr><h3>accessories</h3><hr></div>-->

		</ul>
	</div>
	<?php require __DIR__."/panels/$type.php" ?>
</div>		
<?php
	$page->loadFooter();
?>