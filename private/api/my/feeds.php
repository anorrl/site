<?php
	set_content_type(ARLTYPEJSON);

	use anorrl\Status;
	use anorrl\utilities\Utilities;

	$user = SESSION ? SESSION->user : null;

	if($user != null) {

		$page = 1;
		if(isset($_GET['p'])) {
			$page = intval($_GET['p']);
		}

		if($page < 1) {
			redirect("/api/my/feeds?p=1");
		}

		$statuses = Status::GetLatestFeedsPaged($page, 5);

		$statuses_raw = [];

		if(count($statuses) != 0) {
			foreach($statuses as $status) {
				if($status instanceof Status) {
					$statuses_raw[] = [
						"id" => $status->id,
						"poster" => [
							"id" => $status->poster->id,
							"name" => $status->poster->name,
							"thumbnail" => $status->poster->getThumbsUrl(75)
						],
						"content" => $status->content,
						"time_posted" => $status->time_posted->getTimestamp(),
						"time_posted_label" => Utilities::GetTimeAgo($status->time_posted)
					];
				}
			}
		}

		$pre_total_pages = Status::GetLatestFeedsCount()/5;

		if($pre_total_pages < 0.5) {
			$pre_total_pages += 0.5;
		}

		$total_pages = floor($pre_total_pages);

		if($total_pages == 0) {
			$total_pages++;
		}
		else {
			if(Status::GetLatestFeedsPaged($total_pages, 5) == 0) {
				$total_pages--;
			}
		}

		die(json_encode(["feed" => $statuses_raw, "page" => $page, "total_pages" => $total_pages]));
	} else {
		die(json_encode(["success" => false, "reason" => "User not logged in."]));
	}
?>