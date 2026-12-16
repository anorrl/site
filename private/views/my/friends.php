<?php
	use anorrl\Page;
	use anorrl\User;
	use anorrl\Database;

	$user = SESSION->user;

	$fetch = Database::singleton()->run(
		"SELECT * FROM `friends` WHERE (`sender` = :id OR `reciever` = :id) ORDER BY `status` ASC",
		[ ":id" => $user->id ]
	)->fetchAll(\PDO::FETCH_OBJ);

	$number_of_friends = count($fetch);

	$page = new Page("Your Friends", "my/friends");
	$page->loadHeader();
?>
<div class="card">
	<h2>.notice</h2>
	<div id="container" style="text-align: center">
		page about to be reworked because it was ass.
	</div>
</div>
<?php $page->loadFooter(); ?>