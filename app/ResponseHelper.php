<?php


namespace App;




class ResponseHelper {


    static function success($result, $message = 'Operation successful')
    {
        $response = [
            'success' => true,
            'data'    => $result,
            'message' => $message,
        ];

        return $response;
    }

    static function error($result = null, $errorMessages = 'Operation failed' )
    {
        $response = [
            'success' => false,
            'message' => $errorMessages,
            'data'    => $result
        ];



        return $response;
    }

}
