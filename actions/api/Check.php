<?php

class Actions_Check extends Zy_Core_Actions {

    // 执行入口
    public function execute() {
        $serivce = new Service_Page_Api_Check ($this->_request, $this->_userInfo);
        $this->_data = $serivce->execute();
        return $this->_data;
    }

}