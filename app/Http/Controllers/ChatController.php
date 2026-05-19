<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    // Customer: Get or create conversation with admin
    public function getOrCreateConversation()
    {
        $customer = auth()->user();

        $conversation = Conversation::where('customer_id', $customer->id)->first();

        if (!$conversation) {
            $admin = \App\Models\User::where('role', 'admin')->first();

            $conversation = Conversation::create([
                'customer_id' => $customer->id,
                'admin_id' => $admin ? $admin->id : null,
                'subject' => 'Chat dengan Customer',
                'status' => 'active'
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $conversation->load('messages.sender', 'messages.receiver')
        ]);
    }

    // Customer: Send message
    public function sendMessage(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'conversation_id' => 'required|exists:conversations,id',
            'message' => 'required|string|min:1'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => $validator->errors()], 422);
        }

        $user = auth()->user();
        $conversation = Conversation::find($request->conversation_id);

        // Determine receiver
        $receiverId = $user->role === 'customer' ? $conversation->admin_id : $conversation->customer_id;

        $message = Message::create([
            'conversation_id' => $request->conversation_id,
            'sender_id' => $user->id,
            'receiver_id' => $receiverId,
            'message' => $request->message,
            'status' => 'sent'
        ]);

        return response()->json([
            'success' => true,
            'data' => $message->load('sender', 'receiver')
        ]);
    }

    // Get messages for conversation
    public function getMessages($conversationId)
    {
        $user = auth()->user();

        $conversation = Conversation::with(['messages.sender', 'messages.receiver'])->find($conversationId);

        if (!$conversation) {
            return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
        }

        // Mark messages as read
        Message::where('conversation_id', $conversationId)
            ->where('receiver_id', $user->id)
            ->where('status', '!=', 'read')
            ->update(['status' => 'read']);

        return response()->json([
            'success' => true,
            'data' => $conversation
        ]);
    }

    // Admin: Get all conversations
    public function getAllConversations()
    {
        $conversations = Conversation::with(['customer', 'lastMessage'])->orderBy('updated_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $conversations
        ]);
    }

    // Admin: Get messages for specific conversation
    public function getConversationMessages($id)
    {
        $conversation = Conversation::with(['messages.sender', 'messages.receiver', 'customer'])->find($id);

        if (!$conversation) {
            return response()->json(['success' => false, 'message' => 'Conversation not found'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $conversation
        ]);
    }
}
