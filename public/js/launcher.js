if(typeof(ANORRL) == "undefined") {
	ANORRL = {}
}

ANORRL.Launcher = {
    Launching: false,
    Close: function() {
        ANORRL.Launcher.Launching = false;
        $("[rel='modal:close']").trigger("click");
    },
    LaunchStudio: function(placeid) {
        if(this.Launching)
            return;
        this.Launching = true;
        $("#place-launcher").modal();
         $.post("/api/ticketer", placeid == null ? null : {editID: placeid}, function(data) {
            if(data['success'])
                window.open(data['result'], "_self");
            else
                ANORRL.MessageBox.Show(2, data['reason']);
        })
        setTimeout(this.Close, 2500);
    },
    LaunchGame: function(id, server) {
		if(server == null)
			server = false;
        if(this.Launching)
            return;
        this.Launching = true;
        $("#place-launcher").modal();
        // fuck javascript what the fuck is this
        $.post("/api/ticketer", server ? {serverID: id} : {placeID: id}, function(data) {
            if(data['success'])
                window.open(data['result'], "_self");
            else
                ANORRL.MessageBox.Show(2, data['reason']);
        })
        setTimeout(this.Close, 2500);
    }
};
