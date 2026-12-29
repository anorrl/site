<?php
	use anorrl\Page;

	$page = new Page("Upload a shirt");
	$page->addStylesheet("/css/publish.css");
	$page->addScript("/js/publish.js");
	$page->addValue("type", "shirt");
	$page->loadHeader();
?>
<h2 class="page-title">.upload_shirt</h2>
<div style="display: flex; align-items: flex-start; gap: 10px;">
	<div style="flex: 0.35; width:250px;min-width: 250px;max-width: 250px;">
		<div class="box">
			<h3 id="filters-heading">.configure</h3>
			<hr>
			<ul class="special">
				<li data-category="basic" class="button" selected><span><img src="/public/images/icons/selection.png"> .basic</span></li>
			</ul>
		</div>
		<?php $page->loadTemplate("layouts/configure/tv"); ?>
	</div>
	<form style="flex: 1; min-width:690px;width:690px;max-width:690px;" method="POST" enctype="multipart/form-data">
		<div data-tabname="basic" >
			<div class="box" style="padding: 15px;">
				<h3 id="filter-name">.basic</h3>
				<hr>
				<div class="box" style="display: flex; margin: 5px; padding: 10px; border-color: var(--button-border-color);">
					<div style="flex: 1">
						<div class="fields">
							<span>name</span>
							<input name="ANORRL$PublishShirt$Name" type="text" placeholder="whats a cool name for this shirt?" minlength="2" maxlength="110" style="width:490px" value="" data-autoname="yes">
						</div>
						<div class="fields">
							<span>description</span>
							<textarea name="ANORRL$PublishShirt$Description" placeholder="describe... what does it portray?" style="width:490px; max-width: 490px; height:60px"></textarea>
						</div>
						<div style="display: flex; gap: 10px;">
							<div class="fields">
								<span>price</span>
								<input type="number" name="ANORRL$PublishShirt$Price" min="0" max="99999" value="10">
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
									<input type="checkbox" name="ANORRL$PublishShirt$PublicBox" checked>
									<span>public</span>
								</div>
								<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
									<input type="checkbox" name="ANORRL$PublishShirt$CommentsBox" checked>
									<span>comments</span>
								</div>
								<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
									<input type="checkbox" name="ANORRL$EditItem$OnSaleBox" checked>
									<span>on sale</span>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div style="margin:5px;">
					<div class="fields">
						<span>pick_your_template!</span>
					</div>
					<div class="box" style="border-color: var(--button-border-color); padding: 10px;">
						<input type="file" name="ANORRL$PublishShirt$File" value="pick a template" accept="image/*" image>
						<a href="/public/images/ShirtTemplate.png" download>Need a template?</a>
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