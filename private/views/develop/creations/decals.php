<style>
	.decal {
		user-select: none;
		width: 100%;
		transition: transform 0.25s;
		text-align: center;
		padding: 10px 5px;
		position: relative;
	}

	.decal #thumbnail {
		width: 160px;
		height: 160px;
		object-fit: cover;
		border: 1px solid var(--border-color);
	}

	.decal:hover {
		border: 2px solid var(--border-color);
		margin: -2px;
		background: linear-gradient(180deg,#1a0c23 0%, #492265 100%);

		transform: scale(1.05);
		position: relative;
	}

	.decal span#name {
		display: inline-block;
		font-size: 13px;
		font-weight: bold;
		width: 160px;
		text-overflow: ellipsis;
		overflow: hidden;
		white-space: nowrap;
		padding-top: 5px;
		text-align: center;
		margin: 0 auto;
	}

	.decal .cog-dropdown {
		position: absolute;
		top: 0px;
		right: 0px;
	}

	.decal:hover a span {
		text-decoration: underline;
	}

	.decal > #onsale[href] > * {
		display: none;
		font-weight: bold;
		font-style: italic;
		letter-spacing: 2px;
	}

	.decal > #onsale [onsale-tag] {
		color: chartreuse;
	}

	.decal > #onsale [offsale-tag] {
		color: gray;
	}

	.decal > #onsale  div#priced,
	.decal > #onsale[href="true"]  [onsale-tag],
	.decal > #onsale[href="false"] [offsale-tag] {
		display: block;
	}

	.decal > #onsale > #priced {
		margin-top: 3px;
		color: #dabcd6;
	}

	.decal > #onsale > #priced > * {
		display: none;
	}

	.decal > #onsale > #priced[href="true"]  [price-tag],
	.decal > #onsale > #priced[href="false"] [free-tag] {
		display: block;
	}

	.decal > #onsale > #priced [price-tag] img {
		margin-bottom: -5px;
		margin-right: 3px;
	}

	.decal .cog-dropdown #onsale[href] [onsale-tag],
	.decal .cog-dropdown #onsale[href] [offsale-tag] {
		display: none;
	}

	.decal .cog-dropdown #onsale[href="true"]  [onsale-tag],
	.decal .cog-dropdown #onsale[href="false"] [offsale-tag] {
		display: inline;
	}
</style>
<script>
	ANORRL.Creations.HandleDropdownClick = function(event) {
		var assetid = $(this).parent().data("id");
		var action = $(this).data("actionid");

		if(action == 1) {
			window.location.href = "/develop/"+assetid+"/configure";
		}
		else if(action == 3) {
			//
			$.post("/asset/"+assetid+"/toggle-sale", function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				
				ANORRL.Creations.Refresh();
			})
		}
	}

	ANORRL.Creations.HandleCogClick = function(event) {
		event.stopPropagation();

		var was_active = typeof($(this).attr("active")) == "undefined";

		ANORRL.Creations.HandleWindowClick();

		if(was_active) {
			$(this).attr("active",true);
			$(this).parent().find("ul").css("display", "block");
		}

		$(this).parent().parent().css("z-index", 999);
	};
</script>
<div class="decal" id="name" title template>
	<a href id="url">
		<img id="thumbnail" data-src>
		<span id="name"></span>
	</a>
	<div id="onsale" href>
		<span onsale-tag >on-sale</span>
		<span offsale-tag>off-sale</span>
		<div id="priced" href>
			<span free-tag>free</span>
			<span price-tag><img src="/public/images/icons/traffic_cone.png"><span id="price" html></span></span>
		</div>
	</div>
	<div class="cog-dropdown">
		<button class="button cog" style="padding: 5px 10px" class=""><img src="/public/images/icons/cog.png" ></button>
		<ul>
			<li data-actionid="1"><span>&gt;</span> configure</li>
			<li data-actionid="2"><span>&gt;</span> advertise</li>
			<li data-actionid="3" id="onsale" href>
				<span>&gt;</span>
				<span onsale-tag>take off-sale</span>
				<span offsale-tag>put on-sale</span>
			</li>
		</ul>
	</div>
</div>
<div id="panel">
	<div class="box" style="padding: 15px;">
		<table style="width: 100%">
			<td>
				<h2>.decals <input class="box input" id="search-box" style="padding: 0px 5px;" placeholder="search whatever dude..."></h2>
			</td>
			<td style="text-align: right;">
				<input type="submit" class="button" value="upload a decal" createbtn>
			</td>
		</table>
		<hr>
		<?php generate_statuses() ?>
		<div data-loadtype="13" grid></div>
	</div>
</div>

<script>
	$("input[createbtn]").click(function() {
		window.location.href="/develop/create/decal";
	})
</script>