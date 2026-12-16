<?php
	use anorrl\User;
	use anorrl\Page;

	// No id parameter? GET OUT!
	if(!isset($id)) {
		redirect("/my/home");
	}

	$get_user = User::FromID(intval($id));

	if($get_user == null) {
		redirect("/my/home");
	}
	
	$user = SESSION->user;

	$header_data = $get_user;
	
	$following = $get_user->getFollowing();

	$page = new Page("{$get_user->name}'s following");
	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter() ?>