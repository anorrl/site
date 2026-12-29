<style>
	.item {
		width: 100%;
		border: 2px solid var(--border-color);
		padding: 5px;
  		margin: 5px 0px;
		transition: transform 0.25s;
		background-image: url("/public/images/gradients/purple_input.png");
	background-size: 100% 100%;
	}
	.item #url {
		font-family: 'Fira Mono';
	}
	.item #info, .item #profile_url, .item #date {
		font-family: monospace;
		color: var(--special-pink);
		
	}
	.item #info {
		white-space: pre;
		max-width: 600px;
		overflow:hidden;
		text-overflow: ellipsis;
		max-height: 36px;
	}

	.item #profile_url {
		font-weight:bold;
	}

	.item #date {
		font-style:italic;
		color: #ccc;
	}

	.item:hover {
		transform: scale(1.05);
		position: relative;
		right: -2px;
		z-index: 99;
	}
</style>
<table class="item" id="id" title template>
	<tr>
		<td width="232">
			<a id="url" href><span id="id"></span></a>
			<hr>
			<div id="info"></div>
			<hr>
			<div id="profile_url"></div>
			<div id="date"></div>
		</td>
		<td style="vertical-align: middle;text-align: right">
			<a id="url" href><input type="submit" class="button" value="view"></a>
		</td>
	</tr>
</table>
<div id="panel">
	<div class="box" style="padding: 15px;">
		<h2>.applications <!--<input class="box input" id="search-box" style="padding: 0px 5px;" placeholder="search whatever dude...">--></h2>
		<hr>
		<?php generate_statuses() ?>
		<div data-loadtype="applications"></div>
	</div>
</div>