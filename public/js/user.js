if(typeof(ANORRL) == "undefined") {
	ANORRL = {}
}

ANORRL.User = {
	/*
		0: send friend req
		1: pending req (sent)
		2: pending req (incom)
		3: friends

		these states are only for frontend purposes, its basically binary backend wise
	*/
	GetURL: function(endpoint) {
		return "/users/"+$("body").data("profile")+"/"+endpoint;
	},
	UpdateFriendButton: function() {
		$.get(this.GetURL("friend"), function(data) {
			if(!data['success'])
				ANORRL.MessageBox.Show(2, data['reason']);
			
			$("#friends-count").html(data['count']);
			$("#friends-label").html(data['count'] == 1 ? "Friend" : "Friends");
			ANORRL.User.SetStateOfFriendButton(data['result']);
			
		});
	},
	SetStateOfFriendButton: function(state) {
		var btn = $("#friend-btn");

		switch(state) {
			case 0:
				btn.html("friend");
				break;
			case 1:
				btn.html("cancel");
				break;
			case 2:
				btn.html("accept");
				break;
			case 3:
				btn.html("unfriend");
				break;
		}
	},
	Friend: function() {
		$.post(this.GetURL("friend"), {'ANORRL$Friend$Request': true}, function(data) {
			if(!data['success'] && data["reason"])
				ANORRL.MessageBox.Show(2, data['reason']);

			$("#friends-count").html(data['count']);
			$("#friends-label").html(data['count'] == 1 ? "Friend" : "Friends");
			ANORRL.User.SetStateOfFriendButton(data['result']);
			
		});
	},

	UpdateFollowButton: function() {
		$.get(this.GetURL("follow"), function(data) {
			if(!data['success'] && data["reason"])
				ANORRL.MessageBox.Show(2, data['reason']);
			
			$("#followers-count").html(data['count']);
			$("#followers-label").html(data['count'] == 1 ? "Follower" : "Followers");
			ANORRL.User.SetStateOfFollowButton(data['result']);
			
		});
	},
	SetStateOfFollowButton: function(state) {
		$("#follow-btn").html(state ? "unfollow" : "follow");
	},
	Follow: function() {
		$.post(this.GetURL("follow"), {'ANORRL$Follow$Request': true}, function(data) {
			if(!data['success'] && data.includes("reason"))
				ANORRL.MessageBox.Show(2, data['reason']);

			$("#followers-count").html(data['count']);
			$("#followers-label").html(data['count'] == 1 ? "Follower" : "Followers");
			ANORRL.User.SetStateOfFollowButton(data['result']);
			
		});
	},
	
}

$(function(){
	$("input[type='file'][hidden]").on("change", function() {
		var type = $(this).data("type");
		if(type != "pfp" && type != "banner") {
			ANORRL.MessageBox.Show(2, "Something went wrong!");
			return;
		}

		var reader = new FileReader();

		reader.onload = function (e) {
			$("#crop-modal").attr("type", type);
			$("#crop-modal").modal();
			$('#cropper-img').attr('src', e.target.result).width(500);
			$('#cropper-img').cropper({
				viewMode: 1
			});
			$('#cropper-img').data("cropper").replace(e.target.result);	
			$("#cropper-img").cropper("setAspectRatio", type == "banner" ? 97 / 22 : 1/1);
		};

		reader.readAsDataURL(this.files[0]);
	})

	function getDatBlob(blob) {
		var type = $('#cropper-img').parent().attr("type");
		if(type != "pfp" && type != "banner") {
			ANORRL.MessageBox.Show(2, "Something went wrong!");
			return;
		}
		
		const formData = new FormData();
		formData.append('croppedImage', blob);
		$.ajax('/users/update/' + type, {
			method: 'POST',
			data: formData,
			processData: false,
			contentType: false,
			success: function(data) {
				if(data['success']) {
					var image = $("#cropper-img").cropper("getCroppedCanvas").toDataURL(type == "banner" ?  'image/png' :  'image/jpeg');
					
					if(type == "banner") {
						$("#profile-container").css("background-image", "url("+image+")");
					} else {
						$("#profile-picture a img").attr("src", image);
						$("#panel img#profile").attr("src", image);
					}
				}
				else {
					ANORRL.MessageBox.Show(2, "Something went wrong: " + data['reason']);
				}
			},
			error: function() {
				ANORRL.MessageBox.Show(2, 'Upload error');
			},
		});
		
		
	}

	$("#crop-modal button[rel='save']").click(function() {
		var type = $('#cropper-img').parent().attr("type");
		if(type != "pfp" && type != "banner") {
			ANORRL.MessageBox.Show(2, "Something went wrong!");
			return;
		}
		$('#cropper-img').data("cropper").getCroppedCanvas().toBlob(getDatBlob, type == "banner" ?  'image/png' :  'image/jpeg');
	})

	$("button[data-method]").click(function() {
		var method = $(this).data("method");

		if(method.startsWith("upload-")) {
			var type = method.replaceAll("upload-", "");
			var file = $("input[type='file'][hidden]");

			file.data("type", type);
			file.trigger("click");
		}
		else if(method.startsWith("remove-")) {
			var type = method.replaceAll("remove-", "");
			$.post("/users/remove/"+type, function() {window.location.reload();})
		}
	})

	$("a[href='open-modal']").click(function() {
		$("#image-modal").modal();
	});

	$("a[href='open-modal']").removeAttr("href");

	if($("[data-tab]").length > 0) {
		$(".button[data-tab]").click(function() {
			var type = $(this).data("tab");
			$("div[data-tab]").hide();
			$("div[data-tab='"+type+"']").show();
			$(".button[data-tab]").removeAttr("selected");
			$(this).attr("selected", "yes");
		})

		function setType(type) {
			if($(".button[data-tab='"+type+"']").length != 0) {
				$(".button[data-tab='"+type+"']").attr("selected", "yes");
				$("div[data-tab='"+type+"']").show();
			}
			else {
				setType("about");
				window.location.hash = "about";
			}
		}

		var hash = window.location.hash;
		if(hash.startsWith("#"))
			hash = hash.substring(1);

		setType(hash);
	}

	$("#open-more-games").click(function() {
		$("#more-games-panel").show();
		$(this).hide();
	})

	if($("body").data("authenticated")) {
		ANORRL.User.UpdateFriendButton();
		$("#friend-btn").click(function() {
			ANORRL.User.Friend();
		});

		ANORRL.User.UpdateFollowButton();
		$("#follow-btn").click(function() {
			ANORRL.User.Follow();
		});

		$("#block-btn").click(function() {
			ANORRL.MessageBox.Show(2, "blocking not implemented YET");
		});

		$("#profile-edit-btn").click(function() {
			var final = $("#profile-bio #final");
			var edit = $("#profile-bio #edit");

			if(edit.length == 0) return;

			if(final.is(":visible")) {
				final.hide();
				edit.show();
				$("#profile-bio").css("height", "auto");
			}
			else {
				final.show();
				edit.hide();
				$("#profile-bio").css("height", "");
			}
		});

		$("#profile-viewsrc-btn").click(function() {
			var final = $("#profile-bio #final");
			var srctab = $("#profile-bio #src");

			if(srctab.length == 0) return;

			if(final.is(":visible")) {
				final.hide();
				srctab.show();
				$(this).html("(close)");
			}
			else {
				final.show();
				srctab.hide();
				$(this).html("(view)");
			}
		});

		$("form").submit(function(e) {
			e.preventDefault();

			$.post($(this).data("action"), $(this).serialize(), function(data) {
				if(!data['success'])
					ANORRL.MessageBox.Show(2, data['reason']);
				else
					window.location.reload();
				
			});
		});
	}
	
});