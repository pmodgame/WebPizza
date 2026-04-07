@extends('food.layout')

@section('content')

<style>
    .header-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 40px;
    }

    .tabs {
        display: flex;
        gap: 30px;
    }

    .tab {
        font-weight: 700;
        color: #888;
        text-transform: uppercase;
        letter-spacing: 1px;
        cursor: pointer;
        padding: 10px 20px;
        border-radius: 30px;
        position: relative;
        text-decoration: none;
        transition: all 0.3s ease;
        background: transparent;
    }

    .tab:hover {
        color: var(--primary);
        background: rgba(69, 182, 73, 0.1);
    }

    .tab.active {
        color: white;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        box-shadow: 0 4px 15px rgba(69, 182, 73, 0.3);
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 40px;
        margin-bottom: 80px;
    }

    .product-card {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(255,255,255,0.4);
        border-radius: 20px;
        padding: 20px;
        text-align: center;
        transition: transform 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275), box-shadow 0.4s ease, border-color 0.4s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 10px 20px rgba(0,0,0,0.03);
        position: relative;
        overflow: hidden;
        transform: translateZ(0); /* Create rendering layer to prevent lag */
    }

    .product-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; width: 100%; height: 100%;
        background: linear-gradient(135deg, rgba(255,255,255,0.6) 0%, rgba(255,255,255,0) 100%);
        pointer-events: none;
    }

    .product-card:hover {
        transform: translateY(-10px) scale(1.02);
        box-shadow: 0 20px 40px rgba(69, 182, 73, 0.15);
        border-color: rgba(69, 182, 73, 0.3);
    }

    .image-container {
        width: 100%;
        height: 240px;
        border-radius: 15px;
        overflow: hidden;
        margin-bottom: 25px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s ease;
        will-change: transform;
    }

    .product-card:hover .product-image {
        transform: scale(1.1) rotate(2deg);
    }
    
    .product-info {
        padding: 0 10px;
        position: relative;
        z-index: 2;
    }

    .product-name {
        font-family: 'Playfair Display', serif;
        font-size: 20px;
        font-weight: 700;
        margin: 0 0 10px 0;
        color: var(--text-dark);
        letter-spacing: 0.5px;
    }

    .price-area {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .price-current {
        color: var(--primary-dark);
        font-weight: 800;
        font-size: 20px;
    }

    .price-old {
        color: #a4b0be;
        text-decoration: line-through;
        font-size: 15px;
        font-weight: 500;
    }

    .action-overlay {
        position: absolute;
        bottom: -60px;
        left: 0;
        width: 100%;
        padding: 15px;
        background: linear-gradient(0deg, rgba(255,255,255,1) 0%, rgba(255,255,255,0.8) 100%);
        transition: bottom 0.3s ease;
        z-index: 3;
    }

    .product-card:hover .action-overlay {
        bottom: 0px;
    }

    .btn-detail {
        display: inline-block;
        background-color: var(--primary);
        color: white;
        padding: 10px 25px;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 700;
        font-size: 13px;
        letter-spacing: 1px;
        box-shadow: 0 4px 10px rgba(69, 182, 73, 0.3);
        transition: background-color 0.3s, transform 0.2s;
        width: 80%;
    }

    .btn-detail:hover {
        background-color: var(--primary-dark);
        transform: scale(1.05);
    }
</style>

<div class="header-actions">
    <div class="tabs">
        <a href="?category=Hoa quả" class="tab {{ request('category') == 'Hoa quả' || !request('category') ? 'active' : '' }}">HOA QUẢ</a>
        <a href="?category=Thực phẩm khô" class="tab {{ request('category') == 'Thực phẩm khô' ? 'active' : '' }}">THỰC PHẨM KHÔ</a>
        <a href="?category=Rau hữu cơ" class="tab {{ request('category') == 'Rau hữu cơ' ? 'active' : '' }}">RAU HỮU CƠ</a>
        <a href="?category=Sản phẩm nổi bật" class="tab {{ request('category') == 'Sản phẩm nổi bật' ? 'active' : '' }}">SẢN PHẨM NỔI BẬT</a>
    </div>
    <a href="{{ route('foods.create') }}" class="btn-premium">+ Thêm Mới</a>
</div>

<div class="products-grid">
    @php
        $activeCategory = request('category', 'Hoa quả');
        $displayFoods = $foods->get($activeCategory, collect());
    @endphp

    @forelse($displayFoods as $food)
    <div class="product-card">
        <div class="image-container">
            <img src="{{ $food->image ?? 'https://via.placeholder.com/300?text=No+Image' }}" alt="{{ $food->name }}" class="product-image">
        </div>
        
        <div class="product-info">
            <h3 class="product-name">{{ $food->name }}</h3>
            <div class="price-area">
                <span class="price-current">{{ number_format($food->price, 0, ',', '.') }}đ</span>
                @if($food->old_price)
                    <span class="price-old">{{ number_format($food->old_price, 0, ',', '.') }}đ</span>
                @endif
            </div>
        </div>

        <div class="action-overlay">
            <a href="{{ route('foods.show', $food->id) }}" class="btn-detail">XEM CHI TIẾT</a>
        </div>
    </div>
    @empty
    <div style="grid-column: 1/-1; text-align: center; color: #888; padding: 100px; background: white; border-radius: 20px; font-size: 18px;">
        🌿 Chưa có sản phẩm nào trong danh mục này.
    </div>
    @endforelse
</div>

@endsection
