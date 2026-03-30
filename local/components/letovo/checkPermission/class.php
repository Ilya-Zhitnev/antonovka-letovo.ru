<?php


class CheckPermissionComponent extends CBitrixComponent
{
    function executeComponent()
    {
        if(self::check()){
            $this->includeComponentTemplate();
        }
    }

    private static function check(){
        global $USER;
        return !in_array('6',$USER->GetUserGroupArray());
    }
}