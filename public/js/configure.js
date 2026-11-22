if(typeof(ANORRL) == "undefined") {
	ANORRL = {}
}

ANORRL.Configure  = {
	RemoveThumbnail: function() {
		$.post("/asset/"+$("body").data("asset")+"/resetthumbs", function(data) {
			if(!data['success'])
				ANORRL.MessageBox.Show(2, data['reason']);
			else
				ANORRL.MessageBox.Show(0, "Successfully reset thumbnail!");
		});
	}
};

$(function() {
	// go thru each data-action thing, gather all inputs and check if the submit button has been pressed and create formdata...
	// JSON!!!

	var form_selector = $("form").length > 0 && $("form[data-action]").length == 0 ? "form" : "form[data-action]";
	$(form_selector).submit(function(e) {
		e.preventDefault();
		console.log(typeof($(this).data("success")),  typeof($(this).data("redirect")));
		
		var redirect = null;
		var success_msg = "Successfully completed action!";

		if(typeof($(this).data("redirect")) != "undefined")
			redirect = $(this).data("redirect");
		else
			redirect = window.location.pathname;
		if(typeof($(this).data("success")) != "undefined")
			success_msg = $(this).data("success");
		else if(typeof($("body").data("success")) != "undefined")
			success_msg = $("body").data("success");

		$.ajax(form_selector == "form" ? $("body").data("action") : $(this).data("action"), {
			method: 'POST',
			data: $(this).serializeFiles(),
			processData: false,
			contentType: false,
			success(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				else {
					if(data["reason"]) {
						ANORRL.MessageBox.Show(1, data['reason']);
					} else {
						ANORRL.MessageBox.Show(0, success_msg, function() {
							if(redirect != null)
								window.location.href = redirect;
							if(redirect == null || redirect == "yes")
								window.location.href = $("body").data("redirect");
							if(redirect == "page")
								window.location.reload();
						});

					}
				}
					
			},
			error() {
				ANORRL.MessageBox.Show(2, "Something went wrong with the changes!");
			},
		});
	});
})