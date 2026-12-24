<?php
	use anorrl\utilities\ClientDetector;
	use anorrl\Page;

	//if(!ClientDetector::IsStudio())
	//	exit_http(501);

	$page = new Page("create a model");
	$page->addScript("/js/studio-publish.js");
	$page->loadBasicHeader();
?>
<style>
	body {
		padding: 10px;
		width: auto;
	}

	.fields > div  {
		margin-top:5px;
	}

	.fields > span {
		display: block;
		margin-top: 5px;
		font-size: 11px;
		font-weight: bold;
		letter-spacing: 2px;
		font-style: italic;
	}

	.fields textarea,
	.fields input[type="text"] {
		width: 400px;
	}
</style>
<script>
	function goBack() {
		window.location.href="/develop/create/model";
	}

	function generate_url(name, desc) {
		return get_upload_url(name, desc, "model")
			+"&ispublic="+($("#ANORRL_PublishModel_PublicBox").val() ? "True" : "False");
	}
</script>
<?php $page->loadTemplate("layouts/uploader"); ?>
<form method="POST" enctype="multipart/form-data" id="container">
	<h2 class="page-title"  style="width: 145px;">.upload_model</h2>
	<div class="box" style="padding: 10px;">
		<div class="fields">
			<span>name</span>
			<input type="text" name="ANORRL$PublishModel$PublicBox">
		</div>
		<div class="fields">
			<span>description</span>
			<textarea style="width: 400px;height:100px;" name="ANORRL$PublishModel$PublicBox"></textarea>
		</div>
		<div class="fields">
			<span>toggles</span>
			<div class="fields.checkbox" style="padding: 5px">
				<input type="checkbox" id="ANORRL_PublishModel_PublicBox" name="ANORRL$PublishModel$PublicBox" checked>
				<label for="ANORRL_PublishModel_PublicBox">public</label>
			</div>
		</div>
		
	</div>
	<hr>
	<div class="box">
		<input class="button" type="submit" value="upload">
		<button class="button" onclick="goBack(); return false">cancel</button>
	</div>
</form>
<?php $page->loadBasicFooter(); ?>