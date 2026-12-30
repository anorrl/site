<?php
	use anorrl\Page;
	
	if(ARLAUTH)
		redirect("/my/home");

	$page = new Page("Welcome to ANORRL!", null, false);

	$page->loadHeader();
?>
<style>
	.page table td {
		vertical-align: top;
	}

	.page table {
		width: 100%;
	}

	.blog-item {
		font-size: 14px;
		margin: 5px;
	}

	.blog-item #timeago {
		font-size: 11px; color: #aaa; font-style: italic;
	}

	body {
		background-image: url('/public/images/backgrounds/frontpage.png');
	}
</style>
<table>
	<td>
		<img src="/public/images/frontpage_logo.png">
	</td>
</table>
<table>
	<td width="750">
		<div class="card">
			<h2>.about</h2>
			<div id="container" style="padding: 10px 15px;text-align: center">
				<p>ANORRL (ANOther Roblox Retake Lol) aims to provide a viable alternative creative outlet for Roblox.</p>
				<p>We are constantly trying to innovate the client and site as to make sure everything is just right!</p>
				<p>Some would call this a revival but it's not our intention. We want to provide an alternative, not a gimmick!</p>
				<p>We want to allow as much creativity as possible, and not the same reuploaded garbage seen elsewhere...</p>
			</div>
		</div>
	</td>
	<td>
		<div class="card">
			<h2>.news</h2>
			<div id="container">
				<div class="blog-item">
					<div><a href="">thing 1</a></div>
					<div id="timeago">1 day ago</div>
				</div>
				<div class="blog-item">
					<div><a href="">thing 1</a></div>
					<div id="timeago">1 day ago</div>
				</div>

				<div class="blog-item">
					<div><a href="">thing 1</a></div>
					<div id="timeago">1 day ago</div>
				</div>
			</div>
		</div>
	</td>
</table>
<?php 
unset($_SESSION['application_error']);
$page->loadFooter() ?>