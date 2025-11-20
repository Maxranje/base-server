<?php

class Zy_Core_Service {
    
    public $request ;
    public $adption ; 

    public function __construct($request = array(), $adption = array()) {
        $this->request = $request;
        $this->adption = $adption;
    }

    public function checkAdmin () {
        if (empty($this->adption['type']) 
            || !in_array($this->adption['type'], Service_Data_Profile::ADMIN_GRANT)) {
            return false;
        }
        return true;
    }

    public function checkSuper () {
        if (empty($this->adption['type']) 
            || $this->adption['type'] != Service_Data_Profile::USER_TYPE_SUPER) {
            return false;
        }
        return true;
    }

    // 用户登录信息
    public function getAuthInfo ($userInfo) {
        $roleType = 0 ;
        if ($userInfo["type"] == Service_Data_Profile::USER_TYPE_SUPER ||  
            (!empty($this->adption["pages"]) || !empty($userInfo["pages"])) ||
            (!empty($this->adption["mocks"]) || !empty($userInfo["mocks"]))) {
            $roleType = 1;
        }
        if ($userInfo["type"] == Service_Data_Profile::USER_TYPE_STUDENT && 
            !empty($userInfo["is_mock"])) {
            $roleType = 2; // 学员时候是否有权限状态
        }
        return array(
            "user" => array(
                "nickname"  => $userInfo["nickname"],
                "type"      => $userInfo["type"],
                "uid"       => $userInfo["uid"],
                "sex"       => $userInfo["sex"], 
                "avatar"    => $userInfo["avatar"],    
                "school"    => $userInfo["school"],
                "graduate"  => $userInfo["graduate"],
                "sopname"   => empty($userInfo["sopname"])? "" : $userInfo["sopname"],
                "roleType"  => $roleType,
            ),
            "auth_token" => Zy_Helper_Authtoken::buildToken($userInfo["uid"]),
        );
    }
}