<?php
	use anorrl\enums\AssetStatus;
	use anorrl\Page;
	use anorrl\Application;

	if(!Application::HasApplicationPending())
		redirect("/");

	$application = Application::GetPendingApplication();

	if(!$application) {
		Application::GetRidOfApplication();
		redirect("/");
	}
	
	if($application->status == AssetStatus::ACCEPTED)
		redirect("/register/{$application->id}/");

	$page = new Page("Applications");

	$page->loadHeader();
?>
<style>
	.box.input {
		width: 922px;
		font-family: monospace;
		white-space: pre;
	}

	body {
		background-image: url('/public/images/backgrounds/pending.png');
	}
</style>

<h2 class="page-title">.application</h2>
<div class="box" style="padding: 15px;font-family: 'Fira Mono';">
	<h2 style="margin-bottom:2px;margin-top:2px;">You have an application pending!</h2>
	<div style="font-style: italic">You should wait on an admin to moderate it...</div>
	<div style="font-style: italic; font-size: 10px; margin-top:5px;color:#ccc;">submitted on: <?= $application->date->format("d/m/Y H:i:s A") ?></div>
</div>
<div class="box" style="padding: 15px;margin-top:5px;">
	<div class="info-bit">
		<h3 style="margin: 5px 0px;">.info</h3>
		<hr>
		<div class="box"><?= $application->about ?></div>
	</div>
	<div class="info-bit">
		<h3 style="margin: 5px 0px;">.profile_url</h3>
		<hr>
		<div class="box"><?= $application->profile_url ?></div>
	</div>
	<div class="info-bit">
		<h3 style="margin: 5px 0px;">.secret_words</h3>
		<hr>
		<div class="box"><?= $application->secret_words ?></div>
	</div>
</div>
<?php
	$page->loadFooter();
?>