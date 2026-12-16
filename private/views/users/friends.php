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

	if(isset($_GET['page'])) {
		if(intval($_GET['page']) == 1) {
			die(include get_path_sitefile("private/gameapis/users/friends.php"));
		} else {
			set_content_type(ARLTYPEJSON);
			die("{}");
		}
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
