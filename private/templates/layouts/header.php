<?php
	if(session_status() == PHP_SESSION_NONE)
		session_start();

	if($this->internal_name != "user_profile")
		unset($_SESSION['ANORRL$Owner$StopLooking']);

	if($this->internal_name != "anorrl_profile")
		unset($_SESSION['ANORRL$Profile$ID']);

	if($this->internal_name != "anorrl_asset")
		unset($_SESSION['ANORRL$Asset$ID']);

	if(ARLAUTH)
		$this->addValue("nightbg",SESSION->settings->nightbg);

	$this->addValue("authenticated", ARLAUTH);
	$event_style = $this->event ? "background:url('/public/images/header/header_new_{$this->event}.jpg?v=1');" : "";
?>
<!DOCTYPE html>
<html>
	<head>
		<title><?= $this->title ?><?php if(!str_contains($this->title, "ANORRL") || $this->ignore_anorrl): ?> - ANORRL<?php endif ?></title>
		<link rel="icon" type="image/x-icon" href="<?= $this->icon ?>">
		
		<?php foreach($this->scripts as $script): ?>
		<script src="<?= $script ?>"></script>
		<?php endforeach ?>
		
		<?php foreach($this->stylesheets as $stylesheet): ?>
		<link rel="stylesheet" href="<?= $stylesheet ?>">
		<?php endforeach ?>

		<?php foreach($this->metas as $meta): ?>
		<meta property="<?= $meta['type'] ?>" content="<?= $meta['contents'] ?>">
		<?php endforeach ?>
	</head>
	<body
	<?php foreach($this->data_values as $data) :?>
	data-<?= $data['name'] ?>="<?= is_bool($data['value']) ? ($data['value'] ? "true":"false") : $data['value'] ?>"
	<?php endforeach ?>
	>
	<?php if(ARLAUTH): ?>
		<div id="place-launcher">
			<h2 class="page-title">.launcher</h2>
			<div class="box">
				<img src="/public/images/ProgressIndicator4White.gif" width="110">
				<div>currently trying to launch your place!</div><hr>
				<button class="button" rel="modal:close">cancel</button>
			</div>
		</div>
	<?php endif ?>
		<div style="position: fixed; left: 0px; right: 0px; top: 0px; z-index: 999">
			<div id="header" style="<?= $event_style ?><?= !SESSION ? "" : "border-width: 2px;" ?>">
				<div id="logo" style="float: left;">
					<a href="/">
						<img src="/public/images/logos/title_small.png">
					</a>
				</div>
				<?php if(SESSION): ?>
				<div style="float: right;margin-top: 6px;margin-right: 6px;">
					<a class="header-link" href="/api/logout?redirect=/" title="You sure you want to do this?">Logout</a>
				</div>
				<?php else: ?>
				<div style="float: right;margin-top: 6px;margin-right: 6px;">
					<a class="header-link" href="/login" title="Cmon!">Login</a>
				</div>
				<?php endif ?>
				<div id="container">
					<div id="links">
						<a class="header-link" href="/my/home" <?php if($this->internal_name == "my/home"):  ?>selected<?php endif ?>>Home</a>
						<a class="header-link" href="/games"   <?php if($this->internal_name == "games"):    ?>selected<?php endif ?>>Games</a>
						<a class="header-link" href="/catalog" <?php if($this->internal_name == "catalog"):  ?>selected<?php endif ?>>Catalog</a>
						<a class="header-link" href="/develop" <?php if(str_starts_with($this->internal_name, "develop")):  ?>selected<?php endif ?>>Develop</a>
						<a class="header-link" href="/vandals" <?php if($this->internal_name == "vandals"):  ?>selected<?php endif ?>>Vandals</a>
					</div>
				</div>
			</div>
			<?php if(ARLAUTH): ?>
			<div id="submenu">
				<div id="container">
					<?php if(SESSION->user->admin): ?>
					<a href="/admin/" <?php if($this->internal_name == "admin"):  ?>selected<?php endif ?>>Admin</a>
					<?php endif ?>
					<a href="<?= SESSION->user->getURL() ?>" <?php if($this->internal_name == "user_profile"):  ?>selected<?php endif ?>>Profile</a>
					<a href="/my/account" <?php                    if($this->internal_name == "my/profile"):    ?>selected<?php endif ?>>Account</a>
					<a href="/my/avatar" <?php                     if($this->internal_name == "my/character"):  ?>selected<?php endif ?>>Character</a>
					<a href="/my/friends" <?php                    if($this->internal_name == "my/friends"):    ?>selected<?php endif ?>>Friends</a>
					<a href="/develop/creations/" <?php            if($this->internal_name == "develop"):       ?>selected<?php endif ?>>Create</a>
					<a href="/my/stuff" <?php                      if($this->internal_name == "my/stuff"):      ?>selected<?php endif ?>>Stuff</a>
				</div>
				<div id="billboard" style="z-index: 10;">
					<div id="container">
						<div style="padding: 5px">
							<table id="profile">
								<tbody>
									<tr>
										<td width="40" title="Hey! That's you!"><img class="header-pfp-image" src="<?= SESSION->user->getThumbsUrl() ?>" width="42"></td>
										<td title="Hey! That's you!"><a href="<?= SESSION->user->getURL() ?>"><?= SESSION->user->name ?></a></td>
									</tr>
								</tbody>
							</table>
							<hr>
							<table style="text-align: center">
								<tbody>
									<tr>
										<td>
											<a href="/my/trade-requests" title="Your incoming requests"><img src="/public/images/icons/messages.png">0</a>
										</td>
										<td>
											<a href="/my/friends" title="Your friends"><img src="/public/images/icons/friends.png"><?= SESSION->user->getPendingFriendRequestsCount() ?></a>
										</td>
										<td>
											<a href="/my/balance" title="Your balance"><img src="/public/images/icons/traffic_cone.png">0</a>
										</td>
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		
		<?php endif ?>
		<div id="submenu">
			<div style="padding: 5px; font-size: 16px;letter-spacing: 10px;font-weight:bold;font-style:italic; background: #a40000; font-family: monospace">
				THIS IS A TESTING SERVER!!! (ON HIATUS)
			</div>
			<?php if(CONFIG->arbiter->disabled && ARLAUTH): ?>
			<div style="padding: 5px; font-size: 16px;font-weight:bold;font-style:italic; background: #a40000; font-family: monospace;padding-top: 0px;">
				GameServers / Renders are down
			</div>
			<?php endif ?>
		</div>
		
		</div>
		<div id="body" style="<?php if(!SESSION): ?>margin-top:69px;<?php else: ?>margin-top: 93px;<?php endif ?> min-height: calc(100vh - 260px); position: relative">
			<?php if($this->winter): ?>
			<div class="snowflakes" aria-hidden="true">
          	  <div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div>
				<div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div><div class="snowflake">❅</div><div class="snowflake">❆</div>
			</div>
			<?php endif ?>
			<div id="container">