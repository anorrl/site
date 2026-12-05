<?php
	use anorrl\Page;
	use anorrl\Application;

	if(!Application::HasApplicationPending())
		redirect("/");

	$application = Application::GetPendingApplication();

	if(!$application) {
		Application::GetRidOfApplication();
		redirect("/");
	}

	if($application->accepted)
		redirect("/register");

	$page = new Page("Applications");

	$page->loadHeader();
?>
<div class="box">
	hi this is still work in progres if you somehow sent one then wtf<br><br>
	I JUST ADDED IT.
</div>
<div class="box">
	<h2>You have an application pending!</h2>
	<div>You should wait on an admin to moderate it...</div>
</div>
<div class="box">
	<h3>Your form....</h3>
	<hr>
	<div>.info</div>
	<div style="white-space: pre"><?= $application->about ?></div>
	<div>.profile_url</div>
	<div style="white-space: pre"><?= $application->profile_url ?></div>
	<div>.words</div>
	<div style="white-space: pre"><?= $application->secret_words ?></div>
</div>
<?php
	$page->loadFooter();
?>