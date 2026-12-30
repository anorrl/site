<?php
	use anorrl\enums\AssetType;
?>
<style>
	.game {
		user-select: none;
		width: 100%;
		transition: transform 0.25s;
	}

	.game td {
		vertical-align: top;
	}

	.game #url {
		font-size: 14px;
		font-weight: bold;
	}

	.game #url span {
		margin-top: 2px;
		display: block;

		width: 230px;
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
	}

	.game #thumbnail {
		width: 140px;
		height: 80px;
		*object-fit: contain;
	}

	.game:hover {
		border: 2px solid var(--border-color);
		padding: 2px;
  		margin: -4px;
		padding-right: 0px;
		background: linear-gradient(180deg,#1a0c23 0%, #492265 100%);

		transform: scale(1.05);
		position: relative;
		right: -2px;
		z-index: 99;
	}

	.game #info {
		display: none;
	}

	.game:hover #info {
		display: block;
	}

	.game #slot span#picture {
		width: 14px;
		height: 14px;
		display: inline-block;
		background-size: 100%;
		margin-left: -5px;
		margin-right: 2px;
		image-rendering: pixelated;
	}

	.game #slot[src="inactive"] span#picture {
		background-image: url("/public/images/icons/status/inactive.png");
	}

	.game #slot[src="active"] span#picture {
		background-image: url("/public/images/icons/status/active.png");
	}
</style>
<style>
	#games-count {
		display: block;margin-top: -15px;font-size: 10px;
	}
</style>
<script>
	ANORRL.Creations.HandleDropdownClick = function(event) {
		var universe = $(this).parent().data("universeid");
		var assetid = $(this).parent().data("id");
		var action = $(this).data("actionid");

		if(action == 1) {
			window.location.href = "/develop/universes/"+universe+"/configure";
		}
		if(action == 2) {
			window.location.href = "/develop/"+assetid+"/configure";
		}
		else if(action == 3) {
			$.post("/universes/"+universe+"/setactive", function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				
				ANORRL.Creations.Refresh();
			})
		}
		else if(action == 6) {
			$.post("/universes/"+universe+"/shutdown", function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				else
					ANORRL.MessageBox.Show(0, "Successfully sent signal to shutdown all servers!");
			})
		}
		else if(action == 7) {
			ANORRL.MessageBox.Show(2, "not legible for sex...");
		}
	}

	function launch(element) {
		// wank
		var placeid = $(element).parent().parent().find("ul").data("id");
		ANORRL.Launcher.LaunchStudio(placeid);
	}
</script>
<table class="game" id="name" title template>
	<tr>
		<td width="145">
			<a id="url" href>
				<img id="thumbnail" src="/public/images/spinner100x100_white.gif">
			</a>
		</td>
		<td width="232">
			<a id="url" href><span id="name"></span></a>
			<table style="margin-top:10px;width: 100%">
				<tr>
					<td id="slot" src><span id="picture">&nbsp;</span><span id="slot" html></span></td>
					<td>Updated <span id="updated"></span></td>
				</tr>
			</table>
		</td>
		<td width="130"  style="vertical-align: middle;">
			<div>Total Visitors: <span id="visits">0</span></div>
			<div>Last 7 Days: <span id="weekly_visits">0</span></div>
		</td>
		<td style="vertical-align: middle;text-align: right">
			<input type="submit" class="button" value="edit" onclick="launch(this);">
		</td>
		<td style="vertical-align: middle;text-align: center;">
			
			<div class="cog-dropdown">
				<button class="button cog" style="padding: 5px 10px" class=""><img src="/public/images/icons/cog.png" ></button>
				<ul>
					<li data-actionid="1"><span>&gt;</span> configure</li>
					<li data-actionid="2"><span>&gt;</span> configure starter place</li>
					<li data-actionid="3"><span>&gt;</span> toggle active</li>
					<li data-actionid="4"><span>&gt;</span> advertise</li>
					<li data-actionid="5"><span>&gt;</span> create badge</li>
					<li data-actionid="6"><span>&gt;</span> shutdown all servers</li>
					<li data-actionid="7"><span>&gt;</span> sex update</li>
				</ul>
			</div>
		</td>
	</tr>
</table>
<div id="panel">
	<div class="box" style="padding: 15px;">
		<?php 
			$games_count = 10 - $user->getOwnedAssetsCount(AssetType::GAME, "", true);
			$disabled_status = !$user->canCreateGames() ? "disabled" :"";
			generate_header("games", true, <<<EOT
			<span id="games-count">($games_count/10 left)</span>
			<input type="submit" class="button" value="create new asset" createbtn $disabled_status>
			EOT);
		?>
		<hr>
		<?php generate_statuses() ?>
		<div data-loadtype="98" data-limit="10"></div>
	</div>
</div>
<?php if($user->canCreateGames()): ?>
<script>
	$("input[createbtn]").click(function() {
		window.location.href="/develop/create/game";
	})
</script>
<?php endif ?>