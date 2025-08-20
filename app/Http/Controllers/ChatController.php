<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ChatController extends Controller
{
    /**
     * List chat rooms for authenticated user (customer).
     */
    public function customerChatRooms()
    {
        $authUserId = Auth::id();

        // Get distinct users who have chatted with auth user
        $chatUserIds = ChatMessage::where('sender_id', $authUserId)
            ->orWhere('receiver_id', $authUserId)
            ->select(DB::raw('CASE WHEN sender_id = ' . $authUserId . ' THEN receiver_id ELSE sender_id END as user_id'))
            ->distinct()
            ->pluck('user_id');

        // Filter users to only those with opposite role (seller)
        $users = User::whereIn('id', $chatUserIds)
            ->where('role', 'seller')
            ->get();

        // If no chat user, set otherUser to null
        $otherUser = $users->first();

        if ($otherUser) {
            return redirect()->route('chat.show', ['userId' => $otherUser->id]);
        } else {
            // No chat rooms yet, show empty chat view
            $kategori = \App\Models\Kategori::all();
            return view('contents.customer.chat', compact('users', 'otherUser', 'kategori'))->with('messages', collect())->with('product', null);
        }
    }

    /**
     * Display chat messages between authenticated user and another user for customer.
     */
    public function customerChat($userId, $productId = null)
    {
        $authUserId = Auth::id();

        // Prevent chatting with self
        if ($authUserId == $userId) {
            // Instead of aborting, redirect to chat rooms with a flash message
            return redirect()->route('chat.rooms')->with('error', 'Cannot chat with yourself.');
        }

        $otherUser = User::findOrFail($userId);

        // Ensure other user is seller
        if ($otherUser->role !== 'seller') {
            // Instead of aborting, redirect to chat rooms with a flash message
            return redirect()->route('chat.rooms')->with('error', 'Invalid chat user.');
        }

        $messages = ChatMessage::where(function ($query) use ($authUserId, $userId) {
            $query->where('sender_id', $authUserId)
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($authUserId, $userId) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', $authUserId);
        })->with('product')->orderBy('created_at', 'asc')->get();

        // Mark unread messages as read
        ChatMessage::where('sender_id', $userId)
            ->where('receiver_id', $authUserId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Fetch categories for the dashboard layout
        $kategori = \App\Models\Kategori::all();

        // Fetch all users except the authenticated user for chat sidebar
        $chatUserIds = ChatMessage::where('sender_id', $authUserId)
            ->orWhere('receiver_id', $authUserId)
            ->select(DB::raw('CASE WHEN sender_id = ' . $authUserId . ' THEN receiver_id ELSE sender_id END as user_id'))
            ->distinct()
            ->pluck('user_id');

        // Filter users to only sellers
        $users = User::whereIn('id', $chatUserIds)
            ->where('role', 'seller')
            ->get();

        $product = null;
        if ($productId) {
            $product = \App\Models\Produk::find($productId);
        }

        return view('contents.customer.chat', compact('messages', 'otherUser', 'kategori', 'users', 'product'));
    }

    /**
     * List chat rooms for authenticated user (seller).
     */
    public function sellerChatRooms()
    {
        $authUserId = Auth::id();

        // Get distinct users who have chatted with auth user
        $chatUserIds = ChatMessage::where('sender_id', $authUserId)
            ->orWhere('receiver_id', $authUserId)
            ->select(DB::raw('CASE WHEN sender_id = ' . $authUserId . ' THEN receiver_id ELSE sender_id END as user_id'))
            ->distinct()
            ->pluck('user_id');

        // Filter users to only those with opposite role (customer)
        $users = User::whereIn('id', $chatUserIds)
            ->where('role', 'customer')
            ->get();

        $otherUser = $users->first();

        if ($otherUser) {
            return redirect()->route('seller.chat', ['userId' => $otherUser->id]);
        } else {
            $kategori = \App\Models\Kategori::all();
            return view('contents.seller.chat', compact('users', 'otherUser', 'kategori'))->with('messages', collect());
        }
    }

    /**
     * Display chat messages between authenticated user and another user for seller.
     */
    public function sellerChat($userId, $productId = null)
    {
        $authUserId = Auth::id();

        // Prevent chatting with self
        if ($authUserId == $userId) {
            // Instead of aborting, redirect to chat rooms with a flash message
            return redirect()->route('chat.rooms')->with('error', 'Cannot chat with yourself.');
        }

        $otherUser = User::findOrFail($userId);

        // Ensure other user is customer
        if ($otherUser->role !== 'customer') {
            // Instead of aborting, redirect to chat rooms with a flash message
            return redirect()->route('chat.rooms')->with('error', 'Invalid chat user.');
        }

        $messages = ChatMessage::where(function ($query) use ($authUserId, $userId) {
            $query->where('sender_id', $authUserId)
                ->where('receiver_id', $userId);
        })->orWhere(function ($query) use ($authUserId, $userId) {
            $query->where('sender_id', $userId)
                ->where('receiver_id', $authUserId);
        })->orderBy('created_at', 'asc')->get();

        // Mark unread messages as read
        ChatMessage::where('sender_id', $userId)
            ->where('receiver_id', $authUserId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        // Fetch categories for the apps layout
        $kategori = \App\Models\Kategori::all();

        // Get chat users for sidebar
        $chatUserIds = ChatMessage::where('sender_id', $authUserId)
            ->orWhere('receiver_id', $authUserId)
            ->select(DB::raw('CASE WHEN sender_id = ' . $authUserId . ' THEN receiver_id ELSE sender_id END as user_id'))
            ->distinct()
            ->pluck('user_id');

        // Filter users to only customers
        $users = User::whereIn('id', $chatUserIds)
            ->where('role', 'customer')
            ->get();

        $product = null;
        if ($productId) {
            $product = \App\Models\Produk::find($productId);
        }

        return view('contents.seller.chat', compact('messages', 'otherUser', 'kategori', 'users', 'product'));
    }

    /**
     * Store a new chat message from customer.
     */
    public function customerSendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'product_id' => 'nullable|exists:produk,id',
        ]);

        // Prevent sending message to self
        if ($request->receiver_id == Auth::id()) {
            return redirect()->back()->withErrors(['receiver_id' => 'Cannot send message to yourself.']);
        }

        $receiver = User::findOrFail($request->receiver_id);

        // Ensure receiver is seller
        if ($receiver->role !== 'seller') {
            return redirect()->back()->withErrors(['receiver_id' => 'Invalid chat user.']);
        }

        $chatMessage = ChatMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'product_id' => $request->product_id,
        ]);

        // Create notification for the seller
        \App\Models\Notification::create([
            'seller_id' => $receiver->id,
            'message' => 'New chat message from ' . auth()->user()->name,
            'is_read' => false,
        ]);

        return redirect()->back();
    }

    /**
     * Store a new chat message from seller.
     */
    public function sellerSendMessage(Request $request)
    {
        $request->validate([
            'receiver_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'product_id' => 'nullable|exists:produk,id',
        ]);

        // Prevent sending message to self
        if ($request->receiver_id == Auth::id()) {
            return redirect()->back()->withErrors(['receiver_id' => 'Cannot send message to yourself.']);
        }

        $receiver = User::findOrFail($request->receiver_id);

        // Ensure receiver is customer
        if ($receiver->role !== 'customer') {
            return redirect()->back()->withErrors(['receiver_id' => 'Invalid chat user.']);
        }

        $chatMessage = ChatMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $request->receiver_id,
            'message' => $request->message,
            'product_id' => $request->product_id,
        ]);

        // Create notification for the customer (optional, but per requirement, focus is seller notifications)
        // No notification needed here for seller as receiver is customer

        return redirect()->back();
    }

    /**
     * Delete a chat message by ID (soft delete).
     */
    public function deleteMessage($id)
    {
        $message = ChatMessage::findOrFail($id);

        // Check if the authenticated user is the sender of the message
        if ($message->sender_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $message->delete();

        return redirect()->back()->with('success', 'Pesan berhasil dihapus.');
    }
    public function fetchNew($userId, $lastId)
    {
        $newMessages = \App\Models\Message::with('product')
            ->where('sender_id', $userId)
            ->where('receiver_id', auth()->id())
            ->where('id', '>', $lastId)
            ->orderBy('created_at')
            ->get();

        $formatted = $newMessages->map(function ($msg) {
            return [
                'id' => $msg->id,
                'message' => e($msg->message),
                'sender_id' => $msg->sender_id,
                'created_at' => $msg->created_at->format('H:i, d M Y'),
                'deleted_at' => $msg->deleted_at,
            ];
        });

        return response()->json(['newMessages' => $formatted]);
    }

}
