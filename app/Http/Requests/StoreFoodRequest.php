<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreFoodRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'old_price' => 'nullable|numeric|min:0',
            'category' => 'required|string|max:255',
            'image_url' => 'nullable|string',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên sản phẩm.',
            'name.string' => 'Tên sản phẩm phải là chuỗi.',
            'name.max' => 'Tên sản phẩm không quá 255 ký tự.',
            'price.required' => 'Vui lòng nhập giá sản phẩm.',
            'price.numeric' => 'Giá sản phẩm phải là số.',
            'price.min' => 'Giá sản phẩm không được nhỏ hơn 0.',
            'old_price.numeric' => 'Giá cũ phải là số.',
            'old_price.min' => 'Giá cũ không được nhỏ hơn 0.',
            'category.required' => 'Vui lòng chọn hoặc nhập danh mục.',
            'image_url.string' => 'Đường dẫn hình ảnh không hợp lệ.',
            'image_file.image' => 'Tập tin tải lên phải là hình ảnh.',
            'image_file.mimes' => 'Hình ảnh phải có định dạng: jpeg, png, jpg, gif.',
            'image_file.max' => 'Hình ảnh không được vượt quá 2MB.',
        ];
    }
}
