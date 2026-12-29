<?php
	set_content_type(ARLTYPEJSON);

	use anorrl\Place;
	use anorrl\Universe;
	use anorrl\utilities\AssetUtils;
	use anorrl\enums\AssetType;
	use anorrl\enums\CatalogFilter;
	use anorrl\enums\Genre;

	Place::UpdateAllPlaces();

	if(!isset($_GET['placeid'])) {
		$filter = CatalogFilter::MostPopular->ordinal();
		$genre = Genre::ALL->ordinal();
		$page = 1;
		$query = "";
		
		if(isset($_GET['f'])) {
			$filter = intval($_GET['f']);
		}

		if(isset($_GET['p'])) {
			$page = intval($_GET['p']);
		}

		if(isset($_GET['q'])) {
			$query = $_GET['q'];
		}

		if(isset($_GET['g'])) {
			$genre = $_GET['g'];
		}

		if($page < 1) {
			redirect("/api/games?q=$query&p=1");
		}

		$catalog_filter = CatalogFilter::index($filter);
		$game_genre = Genre::index($genre);

		$retrievedassets = AssetUtils::GetFilteredGames($catalog_filter, $game_genre, $query, $page, 9);

		$assets = [];

		if(count($retrievedassets) != 0) {
			foreach($retrievedassets as $asset) {
				if($asset instanceof anorrl\Place) {
					$assets[] = [
						"id" => $asset->id,
						"creator" => [
							"id" => $asset->creator->id,
							"name" => $asset->creator->name
						],
						"name" => $asset->name,
						"url" => $asset->getURL(),
						"favouritescount" => $asset->favourites_count,
						"activeplayers" => $asset->current_playing_count,
						"visits" => $asset->visit_count,
						"thumbnail" => $asset->getThumbsUrl(189, 106)
					];
				}
			}
		}
		
		$pre_total_pages = AssetUtils::GetFilteredGamesCount($catalog_filter, $game_genre, $query)/9;

		if($pre_total_pages < 0.5) {
			$pre_total_pages += 0.5;
		}

		$total_pages = floor($pre_total_pages);

		if($total_pages == 0) {
			$total_pages++;
		}
		else {
			if(AssetUtils::GetFilteredGamesCount($catalog_filter, $game_genre, $query, $total_pages, 12) == 0) {
				$total_pages--;
			}
		}

		if($total_pages < $page && $total_pages != $page && $page != 1) {
			redirect("/api/games?q=$query&p=1");
		}
		echo (json_encode(["games" => $assets, "page" => $page, "total_pages" => $total_pages]));
	} else {
		$placeid = intval($_GET['placeid']);

		$place = Place::FromID($placeid);
		if($place == null) {
			die(json_encode(["success" => false, "reason" => "Place not found!"]));
		} else {
			die(json_encode([
				"success" => true,
				"place" => [
					"id" => $place->id,
					"name" => $place->name,
					"description" => $place->description,
					"thumbnail" => $place->getThumbsUrl(300, 169)
				]
			]));
		}
	}	
?>
