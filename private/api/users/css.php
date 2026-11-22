<?php
	set_content_type(ARLTYPECSS);

	use anorrl\User;
	use anorrl\utilities\Utilities;

	if(!isset($id))
		die();

	$user = User::FromID(intval($id));

	if($user == null || ($user && $user->isBanned()))
		die();

	$settings = $user->getSettings();
	
	if(Utilities::IsValidCSS($settings->css) || isset($_GET['force']))
		die($settings->css);

?>
