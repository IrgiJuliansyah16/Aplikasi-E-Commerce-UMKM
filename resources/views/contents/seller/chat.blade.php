@extends('layouts.apps')

@section('content')
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    .chat-container {
        display: flex;
        height: 85vh;
        border: 1px solid #ccc;
        border-radius: 10px;
        overflow: hidden;
        background-color: #fff;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }

    .chat-sidebar {
        width: 30%;
        background: linear-gradient(180deg, #f0f0f0 0%, #e0e0e0 100%);
        border-right: 1px solid #ccc;
        overflow-y: auto;
    }

    .chat-user {
        padding: 15px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        display: block;
        color: #333;
        transition: all 0.3s ease;
    }

    .chat-user:hover {
        background-color: #d6e4f0;
    }

    .chat-user.active {
        background: linear-gradient(to right, #38b2ac, #319795);
        color: white;
        font-weight: bold;
        border-left: 5px solid #2c7a7b;
    }

    .chat-main {
        width: 70%;
        display: flex;
        flex-direction: column;
        position: relative;
    }

    .chat-header {
        padding: 15px;
        background-color: #f7fafc;
        border-bottom: 1px solid #ccc;
        font-weight: 600;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .chat-messages {
        flex-grow: 1;
        padding: 20px;
        overflow-y: auto;
        background-color: #fdfdfd;
    }

    .chat-message {
        margin-bottom: 15px;
        animation: fadeInUp 0.4s ease;
    }

    .chat-message .bubble {
        padding: 12px 16px;
        border-radius: 20px;
        display: inline-block;
        max-width: 70%;
        position: relative;
        font-size: 0.95rem;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .chat-message.self {
        text-align: right;
    }

    .chat-message.self .bubble {
        background-color: #DCF8C6;
    }

    .chat-message.other .bubble {
        background-color: #f1f0f0;
    }

    .chat-input {
        padding: 15px;
        border-top: 1px solid #ccc;
        background-color: #fff;
    }

    .chat-input .form-control {
        border-radius: 10px;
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

    .product-preview {
        display: flex;
        align-items: center;
        margin-top: 10px;
        background: #f8f9fa;
        padding: 10px;
        border-radius: 10px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .product-preview img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 10px;
        margin-right: 10px;
    }

    @keyframes fadeInUp {
        0% { opacity: 0; transform: translateY(10px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    form button[title="Hapus"] {
        background: none;
        border: none;
        color: #e74c3c;
        cursor: pointer;
        transition: 0.2s;
        position: absolute;
        top: 5px;
        right: 10px;
        opacity: 0;
        pointer-events: none;
    }

    .chat-message.self:hover form button[title="Hapus"] {
        opacity: 1;
        pointer-events: auto;
    }
</style>

<div class="container-fluid mt-4">
    <div class="chat-container">
        <!-- Sidebar -->
        <div class="chat-sidebar">
            @foreach ($users as $user)
                <a href="{{ route('seller.chat', ['userId' => $user->id]) }}"
                   class="chat-user {{ $user->id == ($otherUser->id ?? null) ? 'active' : '' }}">
                    <i class="fas fa-user-circle me-2"></i>{{ $user->name }}
                </a>
            @endforeach
        </div>

        <!-- Main Chat -->
        <div class="chat-main" id="chatMain" style="{{ isset($otherUser) ? '' : 'display: none;' }}">
            <div class="chat-header">
                <span>Chat With {{ $otherUser->name ?? 'Tidak dipilih' }}</span>
                <button onclick="closeChat()" class="btn btn-sm btn-outline-danger">&times;</button>
            </div>

            @if(isset($product))
                <div class="product-preview">
                    <img src="{{ asset('fotoproduk/' . $product->gambar) }}" alt="product image">
                    <div>
                        <strong>{{ $product->nama_produk }}</strong><br>
                        <span class="text-danger">Rp{{ number_format($product->harga_jual, 0, ',', '.') }}</span>
                    </div>
                </div>
            @endif

            <div class="chat-messages" id="chatBox">
                @forelse($messages as $message)
                    <div class="chat-message {{ $message->sender_id == auth()->id() ? 'self' : 'other' }}">
                        <div class="bubble">
                            {!! $message->deleted_at ? '<em>Pesan ini telah dihapus.</em>' : e($message->message) !!}

                            @if ($message->product)
                                <div class="product-preview mt-2">
                                    <img src="{{ asset('fotoproduk/' . $message->product->gambar) }}">
                                    <div>
                                        <small><strong>{{ $message->product->nama_produk }}</strong><br>
                                            Rp{{ number_format($message->product->harga_jual, 0, ',', '.') }}</small>
                                    </div>
                                </div>
                            @endif

                            <br><small class="text-muted">{{ $message->created_at->format('H:i, d M Y') }}</small>

                            @if ($message->sender_id == auth()->id() && !$message->deleted_at)
                                <form method="POST" action="{{ route('chat.message.delete', $message->id) }}">
                                    @csrf
                                    <button type="submit" title="Hapus" onclick="return confirm('Hapus pesan ini?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-muted text-center mt-5">Tidak ada chat.</p>
                @endforelse
            </div>

            @if($otherUser)
                <form action="{{ route('seller.chat.send') }}" method="POST" class="chat-input">
                    @csrf
                    <input type="hidden" name="receiver_id" value="{{ $otherUser->id }}">
                    <input type="hidden" name="product_id" value="{{ $product->id ?? '' }}">
                    <div class="input-group">
                        <textarea class="form-control" name="message" rows="2" placeholder="Write a message..." required></textarea>
                        <button class="btn btn-primary ms-2" type="submit">Send</button>
                    </div>
                </form>
            @endif
        </div>
    </div>
</div>

<script>
    function closeChat() {
        document.getElementById("chatMain").style.display = "none";
    }

    const chatBox = document.getElementById('chatBox');
    if (chatBox) {
        chatBox.scrollTop = chatBox.scrollHeight;
    }
</script>
@endsection
