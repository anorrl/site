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
		<div id="body-container">
			<?php if(ARLAUTH): ?>
			<div id="account-panel">
				<div id="panel">
					<div style="display: flex; font-family: 'Punktype';">
						<div>
							<img id="profile" src="<?= SESSION->user->getThumbsUrl() ?>">
						</div>
						<div style="margin: auto; flex: 1; text-shadow: 0px 0px 5px black;font-size: 14px;"><?= SESSION->user->name ?></div>
					</div>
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
				</div>
				<div id="links">
					<?php if(SESSION->user->admin) :?>
					<a <?php if($this->internal_name == "admin"): ?>selected<?php endif ?> href="/admin/" style="background: url('/public/images/buttons/settings.png')">admin</a>
					<?php endif ?>
					<a <?php if($this->internal_name == "user_profile"): ?>selected<?php endif ?> href="<?= SESSION->user->getURL() ?>" style="background: url('/public/images/buttons/profile.png')">profile</a>
					<a <?php if($this->internal_name == "my/character"): ?>selected<?php endif ?> href="/my/avatar" style="background: url('/public/images/buttons/avatar.png')">avatar</a>
					<a <?php if($this->internal_name == "my/friends"):   ?>selected<?php endif ?> href="/my/friends" style="background: url('/public/images/buttons/friends.png')">friends</a>
					<a <?php if($this->internal_name == "my/groups"):    ?>selected<?php endif ?> href="/my/groups" style="background: url('/public/images/buttons/groups.png')">groups</a>
					<a <?php if($this->internal_name == "my/profile"):   ?>selected<?php endif ?> href="/my/account" style="background: url('/public/images/buttons/settings.png')">settings</a>
				</div>
			</div>
			<?php endif ?>
			<div id="page-container">
				<header>
					<div id="domain">
						<a href="/" title="I AM SCREAMING AT YOU!"><img src="" height="160"></a>
					</div>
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