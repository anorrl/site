<?php
	use anorrl\utilities\ClientDetector;

	if(!ClientDetector::IsStudio())
		exit_http(501);
?>
<!DOCTYPE html>
<html>
	<head>
		<link rel="stylesheet" href="/public/css/base.css">
		<link rel="stylesheet" href="/public/css/webkit.css">
		<script src="/public/js/core/jquery.js"></script>

	</head>
	<body>
		
		<style>
			body {
				padding: 10px;
			}

			.fields {
				*padding: 5px;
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
				*width: 200px;
				width: 400px;
			}
		</style>
		<script>
			function goBack() {
				window.location.href="/develop/create/model";
			}

			$(function() {
				$("form").submit(function(event) {
					event.preventDefault();

					var name = $(this).find("input").val();
					var desc = $(this).find("textarea").val();

					if(name.trim().length <= 0)
						window.alert("You need to provide a name for this model!");

					var domain = "<?= CONFIG->baseurl ?>";

									/*  isset($_GET['type']) &&
					isset($_GET['name']) &&
					isset($_GET['description']) &&
					isset($_GET['ispublic']) &&
					isset($_GET['commentsenabled'])*/

					var encoded_name = encodeURI()

					try {
						window.external.SaveUrl(`https://${domain}/Data/Upload.ashx?assetid=0&type=model&name=${encodeURI(name)}`);
						document.getElementById("Uploading").style.display='none';
						document.getElementById("Confirmation").style.display='block';
					} catch (ex) {
						try {
							window.external.SaveUrl('https://'+domain+'/Data/Upload.ashx?assetid=0&type=model');
							document.getElementById("Uploading").style.display='none';
							document.getElementById("Confirmation").style.display='block';
						} catch (ex2) {
							document.getElementById("Uploading").style.display='none';
							document.getElementById("Failure").style.display='block';
						}
					}
				})
			})
		</script>
		<form method="POST" enctype="multipart/form-data">
			<h2 class="page-title"  style="width: 145px;">.upload_model</h2>
			<div class="box" style="padding: 10px;">
				<div class="fields">
					<span>name</span>
					<input class="box input" type="text" name="ANORRL$PublishModel$PublicBox">
				</div>
				<div class="fields">
					<span>description</span>
					<textarea class="box input" style="width: 400px;height:100px;" name="ANORRL$PublishModel$PublicBox"></textarea>
				</div>
				<!--<div class="fields">
					<span>toggles</span>
					<div class="fields.checkbox" style="padding: 5px">
						<input type="checkbox" id="ANORRL_PublishModel_PublicBox" name="ANORRL$PublishModel$PublicBox">
						<label for="ANORRL_PublishModel_PublicBox">public</label>
					</div>
					<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
						<input type="checkbox" id="ANORRL_PublishModel_CommentsBox" name="ANORRL$PublishModel$CommentsBox">
						<label for="ANORRL_PublishModel_CommentsBox">comments</label>
					</div>
					<div class="fields.checkbox" style="padding: 5px; padding-top: 0px;">
						<input type="checkbox" id="ANORRL_PublishModel_OnSaleBox" name="ANORRL$PublishModel$OnSaleBox">
						<label for="ANORRL_PublishModel_OnSaleBox">on sale</label>
					</div>
				</div>-->
				
			</div>
			<hr>
			<div class="box">
				<input class="button" type="submit" value="upload">
				<button class="button" onclick="goBack(); return false">cancel</button>
			</div>
		</form>
	</body>
</html>