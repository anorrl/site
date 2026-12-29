<?php
    use anorrl\User;

    set_content_type(ARLTYPEJSON);

    if(!ARLAUTH)
        die_json(["success" => false, "reason" => "Not authorised to perform this action!"]);

    $user = SESSION->user;
    $settings = SESSION->settings;
    
	if(isset($_POST['ANORRL$Update$Profile$BGM'])) {
		$settings->setBackgroundMusic(intval(trim($_POST['ANORRL$Update$Profile$BGM'])));
        die_json(["success" => true]);
	}
    elseif(isset($_POST['ANORRL$Update$Profile$PLIcon'])) {
		$settings->setPlayerListIcon(intval(trim($_POST['ANORRL$Update$Profile$PLIcon'])));
        die_json(["success" => true]);
	}
	elseif(isset($_POST['ANORRL$Update$Profile$CSS'])) {
		$result = $settings->setCSS(trim($_POST['ANORRL$Update$Profile$CSS']));

		if(!$result)
            die_json(["success" => false, "reason" => "Invalid CSS parsed!"]);
        else
            die_json(["success" => true]);

	}
	elseif(isset($_POST['action']) && $_POST['action'] == 'ANORRL$Update$Profile$resetProfilePicture') {
		$user->resetProfilePicture();
        die_json(["success" => true]);
	}
	elseif(isset($_POST['ANORRL$Update$Settings$Toggles'])) {
		$headshots_enabled     = isset($_POST['ANORRL$Update$Settings$HeadshotsEnabled']);
		$nightbg_enabled       = isset($_POST['ANORRL$Update$Settings$NightBGEnabled']);
		$profile_music_enabled = isset($_POST['ANORRL$Update$Settings$ProfileMusicEnabled']);

		$settings->setHeadshotsEnabled($headshots_enabled);
		$settings->setNightBGEnabled($nightbg_enabled);
		$settings->setProfileMusicEnabled($profile_music_enabled);
        die_json(["success" => true]);
	}
    else if(isset($_POST['ANORRL$Update$Settings$Pronouns'])) {
		die_json($user->updatePronouns($_POST['ANORRL$Update$Settings$Pronouns']));
    }
	else if(isset($_POST['ANORRL$Update$Settings$Username'])) {
        die_json($user->updateUsername($_POST['ANORRL$Update$Settings$Username']));
    }
    else if(isset($_POST['ANORRL$Update$Settings$Password'])) {
        die_json($user->updatePassword($_POST['ANORRL$Update$Settings$Password']));
    }
    else {
        die_json(["success" => false, "reason" => "Unrecognised action."]);
    }
?>
