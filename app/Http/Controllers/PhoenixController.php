<?php

namespace App\Http\Controllers;

class PhoenixController extends Controller
{
    const AuthenticationHeaderName = 'Authentication';

    const TimestampHeaderName = 'Timestamp';

    const RandomHeaderName = 'Random';

    const serverUrl = 'https://phoenixdev.newportworldresorts.com/api';

    const publicUserId = 'masayadev';

    const publicAPIKey = '2b1327aa507aef4a7d6d9cf770befca268f77922';

    public $userId = self::publicUserId;

    public $apiKey = self::publicAPIKey;

    public $server = self::serverUrl;

    public function __construct()
    {
        $a = func_get_args();
        $i = func_num_args();
        if (method_exists($this, $f = '__construct'.$i)) {
            call_user_func_array([$this, $f], $a);
        }
    }

    public function __construct1($a1)
    {
        $this->userId = $a1;
    }

    public function __construct2($a1, $a2)
    {
        $this->userId = $a1;
        $this->apiKey = $a2;
    }

    public function __construct3($a1, $a2, $a3)
    {
        $this->userId = $a1;
        $this->apiKey = $a2;
        $this->server = $a3;
    }

    public function send($json)
    {
        return $this->sendRaw($json, 'application/json');
    }

    public function sendRaw($request, $contentType)
    {
        $t = gmdate('D, j M Y H:i:s e', time());
        $r = strtolower(self::GUID());
        $m = 'POST '.$t.' '.$r.' /api';
        $sig = base64_encode(hash_hmac('sha256', $m, strtoupper($this->apiKey), true));
        $ch = curl_init();
        // Initialize cURL
        curl_setopt($ch, CURLOPT_URL, $this->server);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $request);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        // Assemble Headers
        $headers = [
            'Content-Type: '.$contentType,
            self::TimestampHeaderName.': '.$t,
            self::AuthenticationHeaderName.': '.$this->userId.':'.$sig,
            self::RandomHeaderName.': '.$r,
            'User-Agent: '.$_SERVER['HTTP_USER_AGENT'],
        ];
        // Set Headers
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $res = curl_exec($ch);
        if (curl_errno($ch)) {
            $res = '{"request":'.$request.', "exitCode":0, "response":{"error":"'.curl_error($ch).'"}}';
        }
        curl_close($ch);

        return $res;
    }

    public function GUID()
    {
        if (function_exists('com_create_guid') === true) {
            return trim(com_create_guid(), '{}');
        }

        return sprintf('%04X%04X-%04X-%04X-%04X-%04X%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));
    }
}
