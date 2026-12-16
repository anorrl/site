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