<?php
	use anorrl\utilities\ClientDetector;
	use anorrl\Page;

	if(!ClientDetector::IsStudio())
		exit_http(501);

	$page = new Page("create a hat");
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
		window.location.href="/develop/create/hat";
	}

	function generate_url(name, desc) {
		return get_upload_url(name, desc, "hat")
			+"&ispublic="+($("#ANORRL_PublishHat_PublicBox").val() ? "True" : "False")
			+"&hattype="  +$("#ANORRL_PublishHat_Type").val();
	}
</script>
<?php $page->loadTemplate("layouts/uploader"); ?>
<form method="POST" enctype="multipart/form-data" id="container">
	<h2 class="page-title"  style="width: 145px;">.upload_hat</h2>
	<div class="box" style="padding: 10px;">
		<div class="fields">
			<span>name</span>
			<input type="text">
		</div>
		<div class="fields">
			<span>description</span>
			<textarea style="width: 400px;height:100px;"></textarea>
		</div>
		<div class="fields">
			<div class="fields.checkbox" style="padding: 5px">
				<input type="checkbox" id="ANORRL_PublishHat_PublicBox" checked>
				<label for="ANORRL_PublishHat_PublicBox">public</label>
			</div>
			<div class="fields">
				<span>type</span>
				<select id="ANORRL_PublishHat_Type">
					<option value="0" selected>hair</option>
					<option value="1">face</option>
					<option value="2">neck</option>
					<option value="3">shoulder</option>
					<option value="4">front</option>
					<option value="5">back</option>
					<option value="6">waist</option>
				</select>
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