<?php
    use anorrl\Session;
    use anorrl\User;

    $data = file_get_contents("php://input");
    $json = json_decode($data);

    //User::FromID(1)->updatePassword("anorrl.com.yeah");

    set_content_type(ARLTYPEJSON);

    if(!$json)
        die_json(["success" => false, "message" => "Malformed data passed."]);

    if(!isset($json->username) || !isset($json->password)) 
        die_json(["success" => false, "message" => "Malformed data passed."]);

    if(!SESSION) {
        $result = Session::login($json->username, urldecode($json->password));

        if($result['success']) {
            die_json(["success"=>true, "ticket" => base64_encode(User::FromName($json->username)->security_key)]);
        }
        else {
            die_json(["success"=>false, "message"=>"Incorrect details."]);
        }
    }
?>