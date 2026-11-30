<?php
	use anorrl\Page;
	use anorrl\enums\Access;
	use anorrl\enums\AssetType;
	use anorrl\enums\ChatOption;
	use anorrl\enums\GearType;
	use anorrl\enums\Genre;

	$page = new Page("Upload audio");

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

			$.ajax("/develop/publish/audio", {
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
							ANORRL.MessageBox.Show(0, "Successfully uploaded audio!", function () {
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

		$("input[type='file'][audio]").change(function() {
			var name_input = $("input[data-autoname]");
			if(name_input.data("autoname") == "yes")
				name_input.val(this.files[0].name.replace(/\.[^/.]+$/, ""));
			

		})

		$("input[type='file'][thumbs]").change(function() {
			var reader = new FileReader();
			reader.onload = function (e) {
				$("#audio-thumbnail").attr('src', e.target.result);
			};
			reader.readAsDataURL(this.files[0]);
		})

		$("input[value='cancel']").click(function(e) {
			e.preventDefault();

			window.location.href = "/develop/creations/audio";
		})

		$("input[data-autoname]").change(function() {
			if($(this).val().length > 0)
				$(this).data("autoname", "no")
			else
				$(this).data("autoname", "yes")
		})

		$("input[thumbs]").on("change", function() {
			var value = $(this).val();
			if(!isNumeric(value)) {
				$("#thumbnail-area").hide();
				return;
			}
				

			var id = Number(value);
			if(id <= 0) {
				$("#thumbnail-area").hide();
				return;
			}
			$("img[cover-art]").attr("src", "/public/images/spinner100x100_white.gif");
			
			// whatever
			$.get("/develop/asset/"+id+"/get-thumbs", function(data) {
				
				if(data["success"]) {
					$("#thumbnail-area").show();
					$("img[cover-art]").attr("src", data['url']);
				}
				else
					$("#thumbnail-area").hide();
			})
		});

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

	#image-preview #audio-thumbnail {
		width:  320px;
		height: 320px;
		border: 1px solid var(--border-color);
	}
</style>
<datalist id="decalsList">
	<?php foreach(SESSION->user->getOwnedAssets(AssetType::IMAGE, '', true) as $image): ?>
		<option value="<?= $image->id ?>"><?= $image->name ?> (<?= $image->id ?>)</option>
	<?php endforeach ?>
</datalist>
<h2 class="page-title">.upload_audio</h2>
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
							<input class="box input" name="ANORRL$PublishAudio$Name" type="text" placeholder="whats a cool name for this piece of audio?" minlength="2" maxlength="110" style="width:525px" value="" data-autoname="yes">
						</div>
						<div class="fields">
							<span>description</span>
							<textarea class="box input" name="ANORRL$PublishAudio$Description" placeholder="describe... what does it portray?" style="width:525px; max-width: 525px; height:60px"></textarea>
						</div>
						<div style="display: flex; gap: 10px;">
							<div class="fields">
								<span>price</span>
								<input type="number" class="box input" name="ANORRL$PublishAudio$Price" min="0" max="99999" value="10">
							</div>
							<div class="fields">
								<span>thumbs id</span>
								<input type="number" class="box input" name="ANORRL$PublishAudio$CoverArt" list="decalsList" min="1" thumbs>
							</div>
						</div>
					</div>
					<div>
						<div class="fields">
							<span>toggles</span>
						</div>
						<div class="box" style="display:flex;border-color: var(--button-border-color);height: 108px; padding: 5px;">
							<div style="margin: auto">
								<div class="fields.checkbox" style="padding: 5px">
									<input type="checkbox" name="ANORRL$PublishAudio$PublicBox" checked>
									<span>public</span>
								</div>
								<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
									<input type="checkbox" name="ANORRL$PublishAudio$CommentsBox" checked>
									<span>comments</span>
								</div>
								<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
									<input type="checkbox" name="ANORRL$EditItem$OnSaleBox">
									<span>on sale</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div style="display:flex">
					<div style="margin:5px; flex: 1;">
						<div class="fields">
							<span>pick_your_audio!</span>
						</div>
						<div class="box" style="border-color: var(--button-border-color); padding: 10px;">
							<input type="file" name="ANORRL$PublishAudio$File" value="pick audio" accept="audio/*" audio>
						</div>
					</div>
					<div style="display: none; margin: 5px;" id="thumbnail-area">
						<div class="fields">
							<span>cover_art</span>
						</div>
						<div class="box" style="padding: 10px; border-color: var(--button-border-color);">
							<img cover-art style="width: 120px;height: 120px;" src="/public/images/spinner100x100_white.gif">
						</div>
					</div>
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