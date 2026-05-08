<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Nahid\Talk\Facades\Talk;

class ChatController extends Controller
{
    public function inbox()
    {
        Talk::setAuthUserId(auth()->id());
        $inboxes = Talk::getInbox();
        return view('inbox', compact('inboxes'));
    }

    public function conversation($userId)
    {
        Talk::setAuthUserId(auth()->id());
        $conversations = Talk::getConversationsByUserId($userId);
        if (!$conversations || !isset($conversations->withUser)) {
            // إنشاء محادثة جديدة إذا لم تكن موجودة
            Talk::sendMessageByUserId($userId, 'مرحباً، هذه بداية المحادثة!');
            $conversations = Talk::getConversationsByUserId($userId);
        }
        return view('conversation', compact('conversations', 'userId'));
    }

    public function sendMessage(Request $request, $userId)
    {
        Talk::setAuthUserId(auth()->id());
        Talk::sendMessageByUserId($userId, $request->message);
        return back();
    }
}