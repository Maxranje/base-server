<?php
class Controller_Napi extends Zy_Core_Controller{

    public $actions = array(
        // 日历相关
        "calendar_student"     => "actions/napi/calendar/Student.php",
        "calendar_typelists"   => "actions/napi/calendar/Typelists.php",
        "calendar_platform"    => "actions/napi/calendar/Platform.php",
        "calendar_teacher"     => "actions/napi/calendar/Teacher.php",   
    );
}
