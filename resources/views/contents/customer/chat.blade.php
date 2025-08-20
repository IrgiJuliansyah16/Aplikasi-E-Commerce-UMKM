@extends('layouts.dashboard')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        background-color: #f8f9fa;
    }

    .chat-container {
        display: flex;
        height: calc(100vh - 120px);
        margin-top: 80px;
        border: 1px solid #ccc;
        border-radius: 10px;
        overflow: hidden;
        background-color: #fff;
        transition: all 0.3s ease-in-out;
    }

    .chat-sidebar {
        width: 30%;
        background: linear-gradient(180deg, #f0f0f0 0%, #e0e0e0 100%);
        border-right: 1px solid #ccc;
        overflow-y: auto;
    }

    .chat-sidebar .chat-user {
        padding: 15px;
        border-bottom: 1px solid #ddd;
        cursor: pointer;
        text-decoration: none;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: background 0.2s;
    }

    .chat-sidebar .chat-user:hover {
        background-color: #cbd5e0;
        color: #2d3748;
    }

    .chat-sidebar .chat-user.active {
        background: linear-gradient(to right, #38b2ac, #319795);
        color: white;
        font-weight: bold;
        border-left: 5px solid #2c7a7b;
    }

    .chat-main {
        width: 70%;
        display: flex;
        flex-direction: column;
        background-color: #fff;
        transition: transform 0.3s ease-in-out;
        position: relative;
    }

    .chat-main.hidden {
        transform: translateX(100%);
    }

    .chat-header {
        padding: 15px;
        background-color: #f7fafc;
        border-bottom: 2px solid #e2e8f0;
        font-weight: 600;
        font-size: 1.1rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .chat-header .toggle-btn {
        background: none;
        border: none;
        font-size: 1.2rem;
        color: #888;
        cursor: pointer;
        transition: color 0.2s ease-in-out;
    }

    .chat-header .toggle-btn:hover {
        color: #e74c3c;
    }

    .product-preview {
        display: flex;
        align-items: center;
        border: 1px solid #ccc;
        border-radius: 10px;
        background-color: #fff;
        padding: 10px;
        margin: 10px 15px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        transition: transform 0.2s ease;
    }

    .product-preview:hover {
        transform: scale(1.02);
    }

    .product-preview img {
        width: 80px;
        height: 80px;
        object-fit: cover;
        margin-right: 15px;
        border-radius: 10px;
    }

    .chat-messages {
        flex-grow: 1;
        padding: 15px;
        overflow-y: auto;
        background-color: #fefefe;
    }

    .chat-message {
        margin-bottom: 15px;
    }

    .chat-message .bubble {
        padding: 10px 15px;
        border-radius: 12px;
        display: inline-block;
        max-width: 70%;
        position: relative;
        font-size: 0.95rem;
        line-height: 1.4;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .chat-message.self {
        text-align: right;
    }

    .chat-message.self .bubble {
        background-color: #DCF8C6;
    }

    .chat-message.other .bubble {
        background-color: #f1f1f1;
    }

    .chat-input {
        padding: 15px;
        border-top: 1px solid #ccc;
        background-color: #fff;
    }

    .chat-input .input-group textarea {
        resize: none;
        border-radius: 10px;
        padding: 10px;
        border: 1px solid #ced4da;
    }

    .chat-input .btn-primary {
        border-radius: 10px;
        background: linear-gradient(90deg, #667eea, #764ba2);
        border: none;
        transition: background 0.3s ease-in-out;
    }

    .chat-input .btn-primary:hover {
        background: linear-gradient(90deg, #5a67d8, #6b46c1);
    }

    .empty-chat {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100%;
        color: #999;
        font-size: 1.2rem;
        text-align: center;
        padding: 20px;
    }

    /* Scrollbar */
    .chat-sidebar::-webkit-scrollbar,
    .chat-messages::-webkit-scrollbar {
        width: 8px;
    }

    .chat-sidebar::-webkit-scrollbar-thumb,
    .chat-messages::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 4px;
    }

    /* Delete button style */
    form button[title="Delete Message"] {
        background: none;
        border: none;
        color: #e74c3c;
        cursor: pointer;
        padding: 5px;
        border-radius: 4px;
        transition: background-color 0.3s ease, color 0.3s ease;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        pointer-events: none;
        position: absolute;
        top: 5px;
        right: 5px;
    }

    .chat-message.self:hover form button[title="Delete Message"] {
        opacity: 1;
        pointer-events: auto;
        background-color: rgba(231, 76, 60, 0.1);
    }

    form button[title="Delete Message"]:hover {
        background-color: rgba(231, 76, 60, 0.2);
        color: #c0392b;
    }
</style>

<div class="container-fluid" style="padding-top: 10px;">
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="chat-sidebar">
            @foreach ($users as $user)
                <a href="{{ route('chat.show', ['userId' => $user->id]) }}"
                   class="chat-user {{ $otherUser && $user->id == $otherUser->id ? 'active' : '' }}">
                    <i class="fas fa-user-circle"></i> {{ $user->nama_usaha }}
                </a>
            @endforeach
        </div>

        <!-- Main Chat Area -->
        <div class="chat-main {{ !$otherUser ? 'hidden' : '' }}" id="mainChat">
            @if($otherUser)
                <div class="chat-header">
                    <span><i class="fas fa-comments me-2"></i>Chat with {{ $otherUser->nama_usaha }}</span>
                    <button class="toggle-btn" onclick="toggleChat()" title="Close Chat"><i class="fas fa-times"></i></button>
                </div>

                @if (isset($product))
                    <div class="product-preview">
                        <img src="{{ asset('fotoproduk/' . $product->gambar) }}" alt="product-image">
                        <div class="product-info">
                            <h6>{{ $product->nama_produk }}</h6>
                            <p>
                                @if (($product->harga_jual ?? 0) > 0)
                                    Rp{{ number_format($product->harga_jual, 0, ',', '.') }}
                                @endif
                            </p>
                        </div>
                    </div>
                @endif

                <div class="chat-messages" id="chatBox">
                    @forelse ($messages as $message)
                        @if ($message->deleted_at)
                            <div class="chat-message {{ $message->sender_id == auth()->id() ? 'self' : 'other' }}">
                                <div class="bubble" style="font-style: italic; color: #999;">
                                    This message has been deleted.<br>
                                    <small style="font-size: 0.7em; color: #888;">{{ $message->created_at->format('H:i, d M Y') }}</small>
                                </div>
                            </div>
                        @else
                            <div class="chat-message {{ $message->sender_id == auth()->id() ? 'self' : 'other' }}">
                                <div class="bubble">
                                    {{ $message->message }}
                                    @if ($message->product)
                                        <div class="product-preview" style="margin-top: 10px;">
                                            <img src="{{ asset('fotoproduk/' . $message->product->gambar) }}" alt="product-image" style="width:50px; height:50px;">
                                            <div class="product-info">
                                                <h6 style="font-size: 0.9rem;">{{ $message->product->nama_produk }}</h6>
                                                <p style="font-size: 0.8rem;">
                                                    @php $price = $message->product->harga_jual ?? 0; @endphp
                                                    @if ($price > 0)
                                                        Rp{{ number_format($price, 0, ',', '.') }}
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    @endif
                                    <br>
                                    <small style="font-size: 0.7em; color: #888;">{{ $message->created_at->format('H:i, d M Y') }}</small>
                                    @if ($message->sender_id == auth()->id())
                                        <form action="{{ route('chat.message.delete', $message->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" title="Delete Message" onclick="return confirm('Are you sure you want to delete this message?');">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endif
                    @empty
                        <p style="text-align:center; color:#999;">No messages</p>
                    @endforelse
                </div>

                <form action="{{ route('chat.send') }}" method="POST" class="chat-input">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id ?? '' }}">
                    <div class="input-group">
                        <textarea name="message" class="form-control" rows="2" placeholder="Write a message..." required></textarea>
                        <button type="submit" class="btn btn-primary ms-2">Send</button>
                    </div>
                </form>
            @else
                <div class="empty-chat">
                    <p>Please select a user from the list on the left to start a conversation.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const chatBox = document.getElementById("chatBox");
        if (chatBox) {
            chatBox.scrollTo({
                top: chatBox.scrollHeight,
                behavior: "smooth"
            });
        }

        // Highlight user clicked
        const users = document.querySelectorAll('.chat-user');
        users.forEach(user => {
            user.addEventListener('click', () => {
                users.forEach(u => u.classList.remove('active'));
                user.classList.add('active');
            });
        });
    });

    function toggleChat() {
        const chatMain = document.getElementById('mainChat');
        chatMain.classList.toggle('hidden');
        chatMain.style.transition = 'transform 0.4s ease-in-out';
    }
</script>
@endsection
