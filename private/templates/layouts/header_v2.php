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
		<style>
			/* FUCK YOU 
			* {
				background-image: url("/public/images/settings.jpg") !important; 
				background-size: 100% 100% !important;
			}*/
		</style>
	</head>
	<body
	<?php foreach($this->data_values as $data) :?>
	data-<?= $data['name'] ?>="<?= is_bool($data['value']) ? ($data['value'] ? "true":"false") : $data['value'] ?>"
	<?php endforeach ?>
	>
		<table id="body-container" >
			<td style="vertical-align: top;">
			<div id="account-panel" >
				<div id="panel">
					<table style="width: 100%; font-family: 'Punktype';">
						<td width="74">
							<img id="profile" src="<?= ARLAUTH ? SESSION->user->getThumbsUrl() : "/public/images/auth/no_pfp.jpg" ?>">
						</td>
						<td style="text-shadow: 0px 0px 5px black;font-size: 14px;">
							<span id="profile-username" title="<?= ARLAUTH ? SESSION->user->name : "No account" ?>"><?= ARLAUTH ? SESSION->user->name : "No account" ?></span>
						</td>
					</table>
					<?php if(ARLAUTH): ?>
					<hr style="border: 1px solid black;">
					<table style="text-align: center; width: 100%">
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
					<?php endif ?>
				</div>
				<?php if(ARLAUTH): ?>
				<div id="links" style="border-bottom: 2px solid black; text-align: center">
					<button onclick="ANORRL.Logout()">logout</button>
				</div>
				<div id="links">
					<?php if(SESSION->user->admin) :?>
					<a <?php if($this->internal_name == "admin"): ?>selected<?php endif ?> href="/admin/" style="background: url('/public/images/buttons/settings.png')">admin</a>
					<?php endif ?>
					<a <?php if($this->internal_name == "user_profile"): ?>selected<?php endif ?> href="<?= SESSION->user->getURL() ?>" style="background: url('/public/images/buttons/profile.png')">profile</a>
					<a <?php if($this->internal_name == "my/avatar"):    ?>selected<?php endif ?> href="/my/avatar" style="background: url('/public/images/buttons/avatar.png')">avatar</a>
					<a <?php if($this->internal_name == "my/friends"):   ?>selected<?php endif ?> href="/my/friends" style="background: url('/public/images/buttons/friends.png')">friends</a>
					<a <?php if($this->internal_name == "my/groups"):    ?>selected<?php endif ?> href="/my/groups" style="background: url('/public/images/buttons/groups.png')">groups</a>
					<a <?php if($this->internal_name == "my/profile"):   ?>selected<?php endif ?> href="/my/account" style="background: url('/public/images/buttons/settings.png')">settings</a>
				</div>
				<?php else: ?>
				<div id="links" style="text-align: center;">
					<div style="padding: 6px;">Seems like you don't have an account.</div>
					<div style="padding: 6px;padding-top: 0px;">Would you like to:</div>
					<a <?php if($this->internal_name == "login"): ?>selected<?php endif ?> href="/login" style="background: url('/public/images/buttons/login.png')">login</a>
					<div style="padding: 6px;">Or</div>
					<a <?php if($this->internal_name == "application"): ?>selected<?php endif ?> href="/application" style="background: url('/public/images/buttons/signup.png')">signup</a>

				</div>
				<?php endif ?>
			</div>
			</td>
			<td>
			<div id="page-container">
				<header>
					<?php $this->loadTemplate($this->profile_user ? "layouts/banner/profile" : "layouts/banner/main") ?>
					<div id="links">
						<div id="container">
							<a <?php if($this->internal_name == "my/home"):  ?>selected<?php endif ?> href="/my/home" class="header-link-button" style="background: url('/public/images/buttons/home.png')">Home</a>
							<a <?php if($this->internal_name == "games"):    ?>selected<?php endif ?> href="/games" class="header-link-button" style="background: url('/public/images/buttons/games.png')">Games</a>
							<a <?php if($this->internal_name == "catalog"):  ?>selected<?php endif ?> href="/catalog" class="header-link-button" style="background: url('/public/images/buttons/catalog.png')">Catalog</a>
							<a <?php if($this->internal_name == "develop"):  ?>selected<?php endif ?> href="/develop" class="header-link-button" style="background: url('/public/images/buttons/create.png')">Create</a>
							<a <?php if($this->internal_name == "inventory"):?>selected<?php endif ?> href="/my/inventory" class="header-link-button" style="background: url('/public/images/buttons/inventory.png')">Inventory</a>
							<a <?php if($this->internal_name == "vandals"):  ?>selected<?php endif ?> href="/vandals" class="header-link-button" style="background: url('/public/images/buttons/vandals.png')">Vandals</a>
						</div>
					</div>
				</header>
				<div class="page" style="position:relative">
					<div id="icons"></div>
					<!-- only need this because icons would get in the way #fucked up! -->
					<div style="position: relative; z-index: 2">