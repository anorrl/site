<style>
	.decal {
		user-select: none;
		width: 100%;
		transition: transform 0.25s;
		text-align: center;
		padding: 5px;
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
		*z-index: 99;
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
</style>
<script>
	ANORRL.Creations.HandleDropdownClick = function(event) {
		var assetid = $(this).parent().data("id");
		var action = $(this).data("actionid");

		if(action == 1) {
			window.location.href = "/develop/"+assetid+"/configure";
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
		<img id="thumbnail" src>
		<span id="name"></span>
	</a>
	<div class="cog-dropdown">
		<button class="button cog" style="padding: 5px 10px" class=""><img src="/public/images/icons/cog.png" ></button>
		<ul>
			<li data-actionid="1"><span>&gt;</span> configure</li>
			<li data-actionid="2"><span>&gt;</span> advertise</li>
			<li data-actionid="3"><span>&gt;</span> take off-sale</li>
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