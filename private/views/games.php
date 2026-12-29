<?php
	
	use anorrl\Page;
	use anorrl\utilities\FileSplasher;
	use anorrl\enums\Genre;

	$randomsplash = new FileSplasher("titles/games", false, 'Games$Random$Splash')->getRandomSplash();

	$page = new Page(".games", "games");
	$page->addScript("/js/games.js");
	$page->addStylesheet("/css/games.css");

	$page->loadHeader();
?>
<div class="game" title="" template>
	<a href="">
		<img src="/public/images/spinner100x100_white.gif" width="128">
		<div id="name"></div>
	</a>
	<div id="currently-playing"></div>
	<div id="info">
		<div id="creator">by <a></a></div>
		<div id="visit-count"></div>
	</div>
</div>
<h2 class="page-title">.games</h2>
<h3 class="page-slogan"><?= $randomsplash ?></h3>
<div style="display: flex; gap: 10px;  align-items: flex-start;">
	<div class="box" style="flex: 0.35;">
		<h3 id="filters-heading">.filters</h3>
		<hr>
		<select style="margin: 5px; width: 227px" id="filter-select">
			<option value="11" selected>.random</option>
			<option value="7">.most_popular</option>
			<option value="8">.most_visited</option>
			<option value="6">.most_favourited</option>
			<option value="9">.highest_rated</option>
			<option value="10">.lowest_rated</option>
			<option value="1">.recently_created</option>
			<option value="2">.recently_updated</option>
		</select>
		<hr>
		<h3 id="filters-heading">.genres</h3>
		<hr>
		<select style="margin: 5px; width: 227px" id="genre-select">
			<?php foreach(Genre::values() as $genre): ?>
			<option value="<?= $genre->ordinal() ?>">.<?= strtolower($genre->label()) ?></option>
			<?php endforeach ?>
		</select>
	</div>
	<div style="flex: 1;">
		<div class="box" style="margin-bottom: 5px;">
			<div style="margin: 5px auto; text-align: center">
				<input id="search-box" name="query" type="text" placeholder="look for awesome games!!!" style="width: 460px;">
				<input class="button" type="submit" value="search" onclick="ANORRL.Games.Submit(); return false;">
			</div>
		</div>
		<div class="box" style="padding: 10px;">
			<h3 id="filter-name">.random</h3>
			<h4 id="genre-name" style="margin-top: -6px;text-align: right;">.genre</h4>
			<hr>
			<div id="statuses">
				<div class="status" id="loading-status">
					<img src="/public/images/ProgressIndicator4White.gif" width="90">
					<br>
					<b>finding games...</b>
				</div>
				<div class="status" id="nothing-status">
					<img src="/public/images/noassets.png" width="110">
					<br>
					<b>couldn't find any games like that...</b>
				</div>
			</div>
			<div id="games-container"></div>
			
			<div id="pager">
				<hr>
				<a href="javascript:ANORRL.Games.PrevPage()" id="back-pager">&lt;&lt; back</a>
				<input class="box input" type="text" maxlength="3" value="1"> of <span id="page-counter">1</span>
				<a href="javascript:ANORRL.Games.NextPage()" id="next-pager">next &gt;&gt;</a>
			</div>
		</div>
	</div>
</div>
<?php $page->loadFooter() ?>