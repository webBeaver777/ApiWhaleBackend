<?php

namespace App\Support\Websockets;

use Illuminate\Support\Facades\Log;
use Messenger;
use React\EventLoop\Loop;

class WebsocketsManager
{
    private $ws;

    private $toUsers;

    private $from;

    private $chat_key;

    private $message_key;

    private $event;

    private $data;

    private $encryption_method = 'aes-256-cbc';

    private $secret_key;

    private $salt;

    public function __construct()
    {
        $this->ws = env('WS_HOST');

        $this->secret_key = env('USER_HASH_SECRET');
        $this->salt = env('USER_HASH_SALT');
    }

    public function private($from)
    {
        $this->from = $from;

        return $this;
    }

    public function toUsers(array $toUsers)
    {
        $this->toUsers = $toUsers;

        return $this;
    }

    public function toData(array $data)
    {
        $this->data = $data;

        return $this;
    }

    public function toChat($chat_key)
    {
        $this->chat_key = $chat_key;

        return $this;
    }

    public function toMessage($message_key)
    {
        $this->message_key = $message_key;

        return $this;
    }

    public function event($event)
    {
        $this->event = $event;

        return $this;
    }

    private function wsUrl()
    {
        $array = [
            'appKey' => env('WS_APP_KEY'),
            'wsKey' => env('WS_KEY'),
        ];

        if ($this->from !== null) {
            $array['auth'] = $this->encryptUser($this->from->id);
            unset($array['wsKey']);
        }

        /*
        if(null !== $this->chat_key) {
            $array['chat_key'] = $this->chat_key;
        }
        */

        $res = [];
        foreach ($array as $key => $value) {
            $res[] = sprintf('%s=%s', $key, $value);
        }

        return sprintf('%s?%s', $this->ws, implode('&', $res));
    }

    public function send($message = '', $title = '', $data = [])
    {
        if (config('app.env') == 'testing') {
            return;
        }

        $array = [
            'event' => $this->event,
        ];

        if ($message) {
            $array['message'] = $message;
        }

        if ($title) {
            $array['title'] = $title;
        }

        if ($data) {
            $array['data'] = $data;
        } else {
            $array['data'] = $this->data;
        }

        // direct use toUsers[]
        if ($this->toUsers !== null && $this->toUsers) {

            foreach ($this->toUsers as $user_id) {
                $array['to'][] = (int) $user_id;
            }

        }

        if ($this->message_key !== null) {
            $array['key'] = $this->message_key;
        }

        if ($this->chat_key !== null) {

            $array['chat_key'] = $this->chat_key;

            $array['to'] = Messenger::getChatUserList($this->chat_key)->toArray();
        }

        $this->push(json_encode($array));
    }

    /**
     * pawl ratchet
     */
    private function push($msg)
    {
        $loop = Loop::get();
        $connector = new \Ratchet\Client\Connector($loop);

        $connector($this->wsUrl())
            ->then(function (\Ratchet\Client\WebSocket $conn) use ($msg) {

                $conn->send($msg);
                $conn->close();

                if (app()->environment(['stage', 'local', 'production'])) {
                    Log::channel('websockets')->info($msg);
                }

            }, function (\Exception $e) use ($loop) {

                if (app()->environment(['stage', 'local', 'production'])) {
                    Log::channel('websockets')->info($e->getMessage());
                }

                $loop->stop();
            });

        $loop->run();
    }

    private function encryptUser(int $user_id)
    {
        $key = substr(hash('sha256', $this->secret_key), 0, 32);
        $iv = substr(hash('sha256', $this->salt), 0, 16);

        return base64_encode(openssl_encrypt($user_id, $this->encryption_method, $key, 0, $iv));
    }
}
