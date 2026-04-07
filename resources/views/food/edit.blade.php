@extends('food.layout')

@section('content')

<style>
    .form-container {
        background-color: white;
        padding: 40px;
        border-radius: 8px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        max-width: 800px;
        margin: 0 auto;
    }

    .form-title {
        color: var(--primary-green);
        text-transform: uppercase;
        margin-top: 0;
        margin-bottom: 30px;
        font-weight: 700;
        text-align: center;
        border-bottom: 2px solid #eaeaea;
        padding-bottom: 15px;
    }

    .form-group {
        margin-bottom: 25px;
    }

    .form-label {
        display: block;
        font-weight: 600;
        margin-bottom: 8px;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-family: inherit;
        font-size: 15px;
        box-sizing: border-box;
        transition: border-color 0.3s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-green);
        box-shadow: 0 0 0 3px rgba(140, 198, 63, 0.2);
    }

    .is-invalid {
        border-color: #e3342f !important;
        background-color: #fff8f8;
    }

    .invalid-feedback {
        color: #e3342f;
        font-size: 13px;
        margin-top: 5px;
        font-weight: 600;
    }

    .alert-danger-top {
        background-color: #f8d7da;
        color: #721c24;
        padding: 15px 20px;
        margin-bottom: 30px;
        border-radius: 4px;
        border: 1px solid #f5c6cb;
    }

    .alert-danger-top ul {
        margin: 0;
        padding-left: 20px;
    }

    .btn-submit {
        background-color: var(--primary-green);
        color: white;
        border: none;
        padding: 12px 30px;
        border-radius: 30px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: transform 0.3s, background-color 0.3s;
        display: block;
        width: 100%;
        margin-top: 40px;
    }

    .btn-submit:hover {
        background-color: #7ab231;
        transform: translateY(-2px);
    }
</style>

<div class="form-container">
    <h2 class="form-title">Chỉnh Sửa Sản Phẩm</h2>

    @if ($errors->any())
        <div class="alert-danger-top">
            <strong>Vui lòng kiểm tra lại thông tin nhập!</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foods.update', $food->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label class="form-label" for="name">Tên sản phẩm *</label>
            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $food->name) }}" placeholder="Nhập tên sản phẩm...">
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label" for="category">Danh mục *</label>
            <select id="category" name="category" class="form-control @error('category') is-invalid @enderror">
                <option value="">-- Chọn danh mục --</option>
                <option value="Hoa quả" {{ old('category', $food->category) == 'Hoa quả' ? 'selected' : '' }}>Hoa quả</option>
                <option value="Thực phẩm khô" {{ old('category', $food->category) == 'Thực phẩm khô' ? 'selected' : '' }}>Thực phẩm khô</option>
                <option value="Rau hữu cơ" {{ old('category', $food->category) == 'Rau hữu cơ' ? 'selected' : '' }}>Rau hữu cơ</option>
                <option value="Sản phẩm nổi bật" {{ old('category', $food->category) == 'Sản phẩm nổi bật' ? 'selected' : '' }}>Sản phẩm nổi bật</option>
            </select>
            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div style="display:flex; gap:20px;">
            <div class="form-group" style="flex:1;">
                <label class="form-label" for="price">Giá hiện tại (VNĐ) *</label>
                <input type="number" id="price" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $food->price) }}" placeholder="VD: 150000">
                @error('price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="flex:1;">
                <label class="form-label" for="old_price">Giá cũ (nếu có)</label>
                <input type="number" id="old_price" name="old_price" class="form-control @error('old_price') is-invalid @enderror" value="{{ old('old_price', $food->old_price) }}" placeholder="VD: 200000">
                @error('old_price')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group" style="padding: 15px; background: #f9f9f9; border-radius: 8px; border: 1px dashed #ccc;">
            <label class="form-label" style="color: var(--primary-dark);">Thay đổi hình ảnh (Chọn 1 trong 2 cách)</label>
            @if($food->image)
                <div style="margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid #ddd;">
                    <p style="margin: 0 0 10px 0; font-size: 13px; color: #555;">Ảnh hiện tại:</p>
                    <img src="{{ $food->image }}" alt="Current Image" style="height: 100px; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
                </div>
            @endif
            
            <div style="margin-bottom: 15px;">
                <label class="form-label" for="image_file" style="font-size: 13px;">Cách 1: Tải ảnh mới từ máy tính</label>
                <input type="file" id="image_file" name="image_file" class="form-control @error('image_file') is-invalid @enderror" accept="image/*">
                @error('image_file')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div style="text-align: center; font-weight: bold; margin: 10px 0; color: #888;">HOẶC</div>

            <div>
                <label class="form-label" for="image_url" style="font-size: 13px;">Cách 2: Dán đường dẫn URL</label>
                <input type="text" id="image_url" name="image_url" class="form-control @error('image_url') is-invalid @enderror" value="{{ old('image_url', (filter_var($food->image, FILTER_VALIDATE_URL) ? $food->image : '')) }}" placeholder="VD: https://domain.com/fruit.jpg">
                @error('image_url')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <small style="color: #666; margin-top:10px; display:inline-block;">Bỏ trống nếu muốn giữ nguyên ảnh hiện tại.</small>
        </div>

        <div class="form-group">
            <label class="form-label" for="description">Mô tả sản phẩm</label>
            <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" placeholder="Mô tả chi tiết sản phẩm, công dụng, dinh dưỡng...">{{ old('description', $food->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn-submit">LƯU CẬP NHẬT</button>
    </form>
</div>

@endsection
