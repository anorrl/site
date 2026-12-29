<?php
	use anorrl\Page;

	$user = SESSION->user;
	$settings = SESSION->settings;

	$bgm = $settings->background_music;
	$plicon = $settings->playerlisticon;

	$page = new Page("Account", "my/profile");
	$page->addScript("/js/configure.js");
	$page->addValue("action", "/api/my/account");
	$page->loadHeader();
?>
<style>
	h3 {
		margin-bottom:0px;
		background: black;
		padding: 5px 10px;
		padding-left: 5px;
		width:fit-content;
		margin-left:  5px;
		margin-top:   8px;
	}
</style>
<div style="display: flex;gap: 10px;justify-content: center;">
	<div style="width:350px; text-align: center" >
		<h3>.change_your_name</h3>
		<form class="box"  style="padding: 10px;">
			<input name="ANORRL$Update$Settings$Username" style="text-align: center;width: 182px;" minlength="3" maxlength="20" value="<?= $user->name ?>">
			<input type="submit" value="change">
		</form>
		<br>
		<h3>.change_your_password</h3>
		<form class="box"  style="padding: 10px;">
			<input type="password" name="ANORRL$Update$Settings$Password" style="text-align: center;width: 182px;" minlength="7">
			<input type="submit" value="change">
		</form>
		<br>
		<h3>.pronouns</h3>
		<form class="box"  style="padding: 10px;">
			<input type="text" name="ANORRL$Update$Settings$Pronouns" style="text-align: center;width: 182px;" minlength="7" value="<?= $user->pronouns ?>">
			<input type="submit" value="change">
		</form>
	</div>
	<div style="width: 350px; text-align: center">
		<h3>.profile_css</h3>
		<form class="box">
			<textarea style="max-width: 300px; height: 150px; resize: vertical; overflow: scroll visible; width: 300px; overflow-wrap: normal; white-space: pre;" name="ANORRL$Update$Profile$CSS" placeholder="remember: this will apply to the whole site and on your profile for other users."><?= $settings->css; ?></textarea>
			<hr>
			<input type="submit" value="style!">
		</form>
		<br>
		<h3>.settings</h3>
		<form class="box" style="padding: 10px;">
			<table class="box" width="200" style="text-align: left; margin: 0 auto;">
				<tr title="Night time! (created by Sukaira)">
					<td>Night Background</td>
					<td style="text-align: center">
						<input name="ANORRL$Update$Settings$NightBGEnabled" type="checkbox" <?php if($settings->nightbg): ?>checked<?php endif ?>>
					</td>
				</tr>
				<tr title="Shows headshots instead of profile pictures when available.">
					<td>Headshots Only!</td>
					<td style="text-align: center">
						<input name="ANORRL$Update$Settings$HeadshotsEnabled" type="checkbox" <?php if($settings->headshots): ?>checked<?php endif ?>>
					</td>
				</tr>
				<tr title="Do you want to hear other peoples' music? No? You're boring.">
					<td>Enable Profile Music</td>
					<td style="text-align: center">
						<input name="ANORRL$Update$Settings$ProfileMusicEnabled" type="checkbox" <?php if($settings->profile_music): ?>checked<?php endif ?>>
					</td>
				</tr>
			</table>
			<hr>
			<div style="margin-top: 5px;">
				<input type="submit" value="update">
			</div>
			<input type="hidden" name="ANORRL$Update$Settings$Toggles">
		</form>
	</div>
</div>
<div style="display: flex;gap: 10px;justify-content: center;">
	
</div>
<div style="display: flex;gap: 10px;justify-content: center;">
	<div style="width: 350px; text-align: center">
		<h3>.profile_music</h3>
		<?php if($bgm): ?>
		<div class="box assetholder">
			<a href="<?= $bgm->getURL() ?>">
				<div id="img-container"><img data-src="<?= $bgm->getThumbsUrl() ?>"></div>
				<h4 id="name"><?= $bgm->name ?></h4>
			</a>
		</div>
		<?php else: ?>
		<div class="box assetholder">
			<a style="color: white; text-decoration: none">
				<div id="img-container"><img src="/public/images/noassets.png" style="height: 120px;object-fit: contain;"></div>
				<h4 id="name">you should set some music on your profile!</h4>
			</a>
		</div>
		<?php endif ?>
		<form class="box" style="padding: 10px;margin-top: 5px;">
			<input name="ANORRL$Update$Profile$BGM" style="text-align: center" value="<?= $bgm ? $bgm->id : "" ?>">
			<input class="button" type="submit" value="update">
		</form>
	</div>

	<div style="width: 350px; text-align: center">
		<h3>.playerlist_icon</h3>
		<?php if($plicon): ?>
		<div class="box assetholder">
			<a href="<?= $plicon->getURL() ?>">
				<div id="img-container"><img data-src="<?= $plicon->getThumbsUrl() ?>"></div>
				<h4 id="name"><?= $plicon->name ?></h4>
			</a>
		</div>
		<?php else: ?>
		<div class="box assetholder">
			<a style="color: white; text-decoration: none">
				<div id="img-container"><img src="/public/images/noassets.png" style="height: 120px;object-fit: contain;"></div>
				<h4 id="name">you should set a playerlist icon!</h4>
			</a>
		</div>
		<?php endif ?>
		<form class="box" style="padding: 10px;margin-top: 5px;">
			<input name="ANORRL$Update$Profile$PLIcon" style="text-align: center" value="<?= $plicon ? $plicon->id : "" ?>">
			<input class="button" type="submit" value="update">
		</form>
	</div>
</div>
<?php $page->loadFooter(); ?>