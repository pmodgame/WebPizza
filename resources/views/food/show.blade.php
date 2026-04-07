@extends('food.layout')

@section('content')

<style>
    .detail-container {
        display: flex;
        background: var(--glass-bg);
        margin-top: 30px;
        gap: 60px;
        align-items: center;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.05);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.6);
        overflow: hidden;
    }

    .detail-image-wrapper {
        flex: 1;
        position: relative;
        text-align: center;
        background: white;
        padding: 50px;
        border-right: 1px solid rgba(0,0,0,0.05);
    }

    .detail-image-wrapper img {
        max-width: 100%;
        height: auto;
        object-fit: contain;
        max-height: 500px;
        filter: drop-shadow(0 20px 30px rgba(0,0,0,0.15));
        transition: transform 0.5s ease;
    }

    .detail-image-wrapper:hover img {
        transform: scale(1.05);
    }

    /* Nutritional points simulating the image lines */
    .nutrition-point {
        position: absolute;
        display: flex;
        align-items: center;
        background: rgba(255,255,255,0.95);
        padding: 8px 20px;
        border-radius: 30px;
        font-size: 14px;
        font-weight: 700;
        box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        color: var(--text-dark);
        opacity: 0.9;
        transition: all 0.3s ease;
        cursor: default;
    }

    .nutrition-point:hover {
        opacity: 1;
        transform: scale(1.05);
    }

    .nutrition-point::before {
        content: '';
        display: block;
        width: 12px;
        height: 12px;
        background-color: var(--primary);
        border-radius: 50%;
        margin-right: 10px;
        box-shadow: 0 0 0 4px rgba(69, 182, 73, 0.2);
    }

    .np-1 { top: 15%; right: 5%; }
    .np-2 { top: 45%; right: -5%; }
    .np-3 { bottom: 15%; right: 10%; }

    .detail-info {
        flex: 1;
        padding: 50px 50px 50px 0;
    }

    .detail-title {
        font-family: 'Playfair Display', serif;
        font-size: 42px;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 0;
        margin-bottom: 20px;
        color: var(--text-dark);
        line-height: 1.2;
    }

    .detail-price-area {
        margin-bottom: 30px;
        display: flex;
        align-items: bottom;
        background: rgba(69, 182, 73, 0.05);
        padding: 20px;
        border-radius: 15px;
        border-left: 5px solid var(--primary);
    }

    .detail-current-price {
        font-size: 36px;
        color: var(--primary-dark);
        font-weight: 800;
    }

    .detail-old-price {
        font-size: 20px;
        color: #a4b0be;
        text-decoration: line-through;
        margin-left: 20px;
        font-weight: 500;
        align-self: flex-end;
        padding-bottom: 5px;
    }

    .detail-description {
        font-size: 16px;
        line-height: 1.8;
        color: #57606f;
        margin-bottom: 40px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 15px 50px;
        font-weight: 700;
        text-transform: uppercase;
        border-radius: 40px;
        text-decoration: none;
        transition: all 0.4s ease;
        box-shadow: 0 10px 20px rgba(69, 182, 73, 0.3);
        font-size: 16px;
        letter-spacing: 1px;
    }

    .btn-action:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(69, 182, 73, 0.5);
    }

    .btn-edit {
        background: linear-gradient(135deg, #f39c12 0%, #d68910 100%);
        box-shadow: 0 10px 20px rgba(243, 156, 18, 0.3);
    }
    .btn-edit:hover {
        box-shadow: 0 15px 30px rgba(243, 156, 18, 0.5);
    }

    .btn-delete {
        background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
        box-shadow: 0 10px 20px rgba(231, 76, 60, 0.3);
        border: none;
        cursor: pointer;
    }
    .btn-delete:hover {
        box-shadow: 0 15px 30px rgba(231, 76, 60, 0.5);
    }

    .action-group {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .back-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 700;
        font-size: 15px;
        display: inline-block;
        margin-bottom: 20px;
        transition: transform 0.3s ease;
    }
    
    .back-link:hover {
        transform: translateX(-5px);
    }

    @media (max-width: 900px) {
        .detail-container {
            flex-direction: column;
            gap: 20px;
        }

        .detail-image-wrapper {
            border-right: none;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 30px;
        }

        .detail-info {
            padding: 30px;
        }

        .nutrition-point {
            display: none;
        }
    }
</style>

<div>
    <a href="{{ route('foods.index') }}" class="back-link">← QUAY LẠI DANH SÁCH</a>
</div>

<div class="detail-container">
    <div class="detail-image-wrapper">
        <img src="{{ $food->image ?? 'https://via.placeholder.com/600?text=No+Image' }}" alt="{{ $food->name }}">
        
        <!-- Cosmetic Elements as seen in layout -->
        <div class="nutrition-point np-1">100% Organic</div>
        <div class="nutrition-point np-2">Vitamins A, C</div>
        <div class="nutrition-point np-3">Freshly Picked</div>
    </div>

    <div class="detail-info">
        <h1 class="detail-title">{{ $food->name }}</h1>
        <div class="detail-price-area">
            <span class="detail-current-price">{{ number_format($food->price, 0, ',', '.') }}đ</span>
            @if($food->old_price)
                <span class="detail-old-price">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
            @endif
        </div>

        <div class="detail-description">
            {{ $food->description ?? 'Đang cập nhật mô tả...' }}
        </div>

        <div class="action-group">
            <a href="#" class="btn-action">🛒 GIỎ HÀNG</a>
            <a href="{{ route('foods.edit', $food->id) }}" class="btn-action btn-edit">✏️ SỬA</a>
            <form action="{{ route('foods.destroy', $food->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-action btn-delete">🗑️ XÓA</button>
            </form>
        </div>
    </div>
</div>

@endsection
