<?php

	use anorrl\Application;
	
	set_content_type(ARLTYPEJSON);

	$page = 1;
	if(isset($_GET['p'])) {
		$page = intval($_GET['p']);
	}
	$limit = 12;
	if(isset($_GET['l'])) {
		$limit = intval($_GET['l']);
	}

	$query = "";

	if(isset($_GET['q'])) {
		$query = trim($_GET['q']);
	}

	$count = Application::GetPendingApplicationsCount();

	$total_pages = floor($count/$limit)+1;

	if($total_pages <= 0)
		$total_pages = 1;

	if($total_pages < $page) {
		redirect("/api/my/creations?c=$type&p=1&q=$query&l=$limit");
	}

	$applications = [];

	foreach(Application::GetPendingApplications($page, $limit) as $application)
		$applications[] = $application->getJSON();
	
	die(json_encode(["items" => $applications, "page" => $page, "total_pages" => $total_pages]));
	
?>