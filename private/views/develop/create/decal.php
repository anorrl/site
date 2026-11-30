<?php
	use anorrl\Page;
	use anorrl\enums\Access;
	use anorrl\enums\AssetType;
	use anorrl\enums\ChatOption;
	use anorrl\enums\GearType;
	use anorrl\enums\Genre;

	$page = new Page("Upload a decal");

	$user = SESSION->user;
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

			$.ajax("/develop/publish/decal", {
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
							ANORRL.MessageBox.Show(0, "Successfully uploaded decal!", function () {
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
				$("#decal-thumbnail").attr('src', e.target.result);
			};

			var name_input = $("input[data-autoname]");
			if(name_input.data("autoname") == "yes")
				name_input.val(this.files[0].name.replace(/\.[^/.]+$/, ""));
			
			reader.readAsDataURL(this.files[0]);
		})

		$("input[value='cancel']").click(function(e) {
			e.preventDefault();

			window.location.href = "/develop/creations/decals";
		})

		$("input[data-autoname]").change(function() {
			if($(this).val().length > 0)
				$(this).data("autoname", "no")
			else
				$(this).data("autoname", "yes")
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

	#image-preview {
		margin: 5px;
		padding: 15px;
		border-color: var(--button-border-color);
		text-align: center;
	}

	#image-preview * {
		display: block;
		margin: 5px auto;
	}

	#image-preview #decal-thumbnail {
		width:  320px;
		height: 320px;
		border: 1px solid var(--border-color);
	}
</style>
<h2 class="page-title">.upload_a_decal</h2>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div style="flex: 0.35; width:250px;min-width: 250px;max-width: 250px;">
		<div class="box">
			<h3 id="filters-heading">.configure</h3>
			<hr>
			<ul class="special">
				<li data-category="basic" class="button" selected><span><img src="/public/images/icons/selection.png"> .basic_settings</span></li>
			</ul>
		</div>
		<?php $page->loadTemplate("layouts/configure/tv"); ?>
	</div>
	<form style="flex: 1; min-width:720px;width:720px;max-width:720px;" method="POST" enctype="multipart/form-data">
		<div data-tabname="basic" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.basic_settings</h3>
				<hr>
				<div class="box" style="display: flex; margin: 5px; padding: 10px; border-color: var(--button-border-color);">
					<div style="flex: 1">
						<div class="fields">
							<span>name</span>
							<input class="box input" name="ANORRL$PublishDecal$Name" type="text" placeholder="whats a cool name for this decal?" minlength="2" maxlength="110" style="width:525px" value="" data-autoname="yes">
						</div>
						<div class="fields">
							<span>description</span>
							<textarea class="box input" name="ANORRL$PublishDecal$Description" placeholder="describe... what does it portray?" style="width:525px; max-width: 525px; height:60px"></textarea>
						</div>
						<div class="fields">
							<div>price</div>
							<input type="number" class="box input" name="ANORRL$PublishDecal$Price" min="0" max="99999" value="0">
						</div>
					</div>
					<div>
						<div class="fields">
							<span>toggles</span>
						</div>
						<div class="box" style="display:flex;border-color: var(--button-border-color);height: 108px; padding: 5px;">
							<div style="margin: auto">
								<div class="fields.checkbox" style="padding: 5px">
									<input type="checkbox" name="ANORRL$PublishDecal$PublicBox" checked>
									<span>public</span>
								</div>
								<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
									<input type="checkbox" name="ANORRL$PublishDecal$CommentsBox" checked>
									<span>comments</span>
								</div>
								<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
									<input type="checkbox" name="ANORRL$PublishDecal$OnSaleBox">
									<span>on sale</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="box" id="image-preview">
					<h3 style="margin-bottom: 5px;margin-top: 8px;">.pick_an_image!</h3>
					<img src="/public/images/thumbnails/unavailable-320.jpg" id="decal-thumbnail">
					<input type="file" name="ANORRL$PublishDecal$File" value="pick image" accept="image/*">
				</div>
			</div>
		</div>
		<div class="box"style="padding: 10px; margin-top: 5px;">
			<input class="button" type="submit" value="upload">
			&nbsp;
			<input class="button" type="submit" value="cancel">
		</div>
	</form>
</div>	
<?php $page->loadFooter(); ?>