function loadTab(type) {
	window.location.hash = type;
	var element = $("li[data-category=\""+type+"\"]")

	if(element.length == 0) {
		loadTab("basic");
		return;
	}

	$("li[data-category]").each(function() {
		$(this).removeAttr("selected");
		$(this).find("img").remove();
	});
	
	element.attr("selected", "");
	element.find("span").prepend('<img src="/public/images/icons/selection.png">');
	$("[data-tabname]").css("display", "none")
	$("[data-tabname=\""+type+"\"]").css("display", "block");
}

$(function() {
	if(window.location.hash == "")
		loadTab("basic")
	else
		loadTab(window.location.hash.substring(1));

	$("li[data-category]").on("click", function() {
		var type = $(this).data("category");

		$("li[data-category]").each(function() {
			$(this).removeAttr("selected");
			$(this).find("img").remove();
		});
	
		window.location.hash = type;
		$(this).attr("selected", "");
		$(this).find("span").prepend('<img src="/public/images/icons/selection.png">');

		$("[data-tabname]").css("display", "none")
		$("[data-tabname=\""+type+"\"]").css("display", "block");
		
	})

	$("input[type='file']").change(function() {

		var name_input = $("input[data-autoname]");
		if(name_input.data("autoname") == "yes")
			name_input.val(this.files[0].name.replace(/\.[^/.]+$/, ""));
		
		if($("#image-thumbnail").length > 0) {
			var reader = new FileReader();
			$("#image-thumbnail").attr('src', "/public/images/thumbnails/unavailable-320.jpg");
			reader.onload = function (e) {
				$("#image-thumbnail").attr('src', e.target.result);
			};
			reader.readAsDataURL(this.files[0]);
		}
	})

	$("input[data-autoname]").change(function() {
		if($(this).val().length > 0)
			$(this).data("autoname", "no")
		else
			$(this).data("autoname", "yes")
	})

	$("input[value='cancel']").click(function(e) {
		e.preventDefault();

		window.location.href = "/develop/creations/"+$("body").data("type");
	})

	$("form").submit(function(e) {
		e.preventDefault();

		$.ajax("/develop/publish/"+$("body").data("type"), {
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
						ANORRL.MessageBox.Show(0, "Successfully uploaded item!", function () {
							window.location.href = data['url'];
						})
					}
				}
			},
			error() {
				ANORRL.MessageBox.Show(2, "Something went wrong with the publishing!");
			},
		});
	});

})