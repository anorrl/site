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
		<script src="/public/js/publish.js"></script>
	</head>
	<body data-type="model">
		<style>
			body {
				padding: 10px;
			}

			.asset {
				display: inline-block;
				margin-bottom: 10px;
				margin-right: -3px;
				border: 2px solid #9f60c9;
				padding: 10px 7px;
				user-select: none;
				-webkit-user-select: none;
				cursor: pointer;
			}

			.asset:hover {
				background: linear-gradient(180deg,#1a0c23 0%, #492265 100%);
			}

			.asset img {
				width: 110px;
				height: 110px;
				border: 1px solid #c2740f;
				position: relative;
			}

			.asset a {
				border: none;
				width: 0;
				height: 0;
				text-decoration: none;
				position: relative;
			}

			.asset p {
				width: 110px;
				margin: 0 auto;
				text-align: center;
				font-size: 12px;
				text-overflow: ellipsis;
				white-space: nowrap;
				overflow: hidden;
			}
		</style>
		<h2 class="page-title" style="width: 175px;">.publish_a_model</h2>
		<div class="box">
			<div class="grid">
				<div class="asset" data-assetid="createnew">
					<img src="/public/images/thumbnails/placeholder.png" alt="Create New">
					<p>(Create New)</p>
				</div>
			</div>
		</div>
		<div class="box" style="margin-top:5px;">
			<button class="button" onclick="window.close();">cancel</button>
		</div>

	</body>
</html>