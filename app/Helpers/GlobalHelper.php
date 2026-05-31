<?php 

class GlobalHelper {

    public static function setActive($path, $active = 'current-list-item')
    {
        return call_user_func_array('Request::is', (array)$path) ? $active : '';
    }

    public static function setActiveSidebar($path, $active = 'active',$sub=null)
    { 
        if($sub !=null){
            $active = 'active '.$sub;
        }
        return call_user_func_array('Request::is', (array)$path) ? $active : '';
    }

    public static function getDayName($dayNumber)
    {   
        $dayNames = [
            "Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu",
        ];
        return $dayNames[$dayNumber];
    }

    public static function httpResponse($success=true,$status=200,$message=null,array $data=null){
        return [
            "success" => $success,
            "status" => $status,
            "message" => $message,
            "data" => $data
        ];
    }
}
?>