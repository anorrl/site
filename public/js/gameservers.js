if(typeof(ANORRL) == "undefined") {
	ANORRL = {}
}

ANORRL.GameServers = {
    Loading: false,
    GetPlayerTemplate: function(player) {
        var template = $($(".player[template]").prop('outerHTML'));
        template.removeAttr("template");
        
        var name = player["name"];
        var id = player["id"];
        var thumbs = player["thumbs"];
        var url = `/users/${id}/profile`;

        template.find("a").attr("href", url);
        template.find("img").attr("src", thumbs);
        template.attr("title", name);

        return template;
    },
    GetTemplate: function(server) {
        var template = $($(".gameserver[template]").prop('outerHTML'));
        template.removeAttr("template");

        var players_container = template.find("#players");
        
        var id = server['id'];
        var players = server['players'];

        var player_count = server["playercount"];
        var max_player_count = server['maxplayercount'];

        template.find("#server-count").html(`${player_count}/${max_player_count}`);
        template.find("button").click(function () {
            ANORRL.Launcher.LaunchGame(id, true);
        })

        for (var key in players) {
            players_container.append(this.GetPlayerTemplate(players[key]));
        }

        return template;
    },
    GrabServers: function() {
        if(this.Loading) {
			return;
		} else {
			this.Loading = true;
		}

        var placeid = $("body").data("launch");
        var loadingMessage = $("#loading-status");
		var emptyMessage   = $("#nothing-status");

		emptyMessage.hide();
		loadingMessage.show();

		var serversContainer = $("#gameservers");
		serversContainer.children().remove();

		$.get("/api/gameservers/get", {placeId: placeid}, function(data) {
			
			var servers = data["servers"];
			var is_owner = data["is_owner"];
            // shutdown?
			loadingMessage.hide();
			
			if(servers.length == 0) {
				emptyMessage.show();
                
			} else {
				for (var key in servers) {
                    serversContainer.append(ANORRL.GameServers.GetTemplate(servers[key]))
				}
			}

			ANORRL.GameServers.Loading = false;
		});
    }
};

$(ANORRL.GameServers.GrabServers);