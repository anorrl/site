<?php
	use anorrl\Page;
	use anorrl\User;
	
	// No id parameter? GET OUT!
	if(!isset($id)) {
		redirect("/my/home");
	}

	$get_user = User::FromID($id);

	if($get_user == null) {
		redirect("/my/home");
	}
	
	$user = SESSION->user;

	$header_data = $get_user;

	$friends = $get_user->getFriends();

	$page = new Page("{$get_user->name}'s friends");
	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter(); ?>
