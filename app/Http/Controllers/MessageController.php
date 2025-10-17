<?php

namespace App\Http\Controllers;

use App\Events\StoreMessageEvent;
use App\Http\Requests\Message\StoreRequest;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Symfony\Component\Mailer\Event\MessageEvent;

class MessageController extends Controller
{

//    public string $name = 'Alex';
//    public Message $message;
    public function index(): \Inertia\Response|\Inertia\ResponseFactory
    {
        $messages = Message::query()->latest()->get();
        $messages = MessageResource::collection($messages)->resolve();

        return inertia('Message/Index', compact('messages'));
    }

    public function store(StoreRequest $request): array
    {
        $data = $request->validated();
        $message = Message::query()->create($data);

        broadcast(new StoreMessageEvent($message))->toOthers();

        return MessageResource::make($message)->resolve();
    }

    public static function myFunc(int $num) :int
    {
        return $num + 1;
    }
}
