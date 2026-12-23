<?php
	use anorrl\User;

	set_content_type(ARLTYPEJSON);

	$user = null;

	if(isset($_GET['userid'])) {
		$user = User::FromID(intval($_GET['userid']));
	}

	if($user == null) {
		$user = User::FromID(1);
	}

	$thumbsurl = $user->getThumbsUrl();
	if(!str_starts_with($thumbsurl, "http"))
		$thumbsurl = (CONFIG->prefer_https ? "https:" : "http:").$thumbsurl;

	die(json_encode([
		"Final" => true,
		"Url" => $thumbsurl,
		"RetryUrl" => $thumbsurl,
	]));

?>