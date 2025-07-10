@extends('layouts.admin')

@section('title', 'تعديل الشركة')
@section('page-title', 'تعديل الشركة')

@section('content')
<style>
    .edit-container {
        max-width: 800px;
        margin: 0 auto;
    }
    
    .page-header {
        display: flex;
        align-items: center;
        margin-bottom: 32px;
    }
    
    .back-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background: #f3f4f6;
        border: none;
        border-radius: 8px;
        color: #6b7280;
        text-decoration: none;
        transition: all 0.3s;
        margin-left: 16px;
    }
    
    .back-btn:hover {
        background: #e5e7eb;
        color: #374151;
    }
    
    .page-header h1 {
        font-size: 24px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 4px;
    }
    
    .page-header p {
        font-size: 14px;
        color: #6b7280;
    }
    
    .form-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    
    .form-body {
        padding: 32px;
    }
    
    .form-group {
        margin-bottom: 24px;
    }
    
    .form-group:last-child {
        margin-bottom: 0;
    }
    
    .form-label {
        display: block;
        font-size: 16px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 10px;
    }
    
    .form-label .required {
        color: #ef4444;
    }
    
    .form-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        background: white;
        font-family: 'Cairo', sans-serif;
    }
    
    .form-input:focus {
        outline: none;
        border-color: #fbbf24;
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
    }
    
    .form-input.error {
        border-color: #ef4444;
    }
    
    .form-select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        background: white;
        font-family: 'Cairo', sans-serif;
        cursor: pointer;
    }
    
    .form-select:focus {
        outline: none;
        border-color: #fbbf24;
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
    }
    
    .form-textarea {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        resize: vertical;
        min-height: 120px;
        transition: all 0.3s;
        background: white;
        font-family: 'Cairo', sans-serif;
    }
    
    .form-textarea:focus {
        outline: none;
        border-color: #fbbf24;
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
    }
    
    .form-textarea.error {
        border-color: #ef4444;
    }
    
    .form-help {
        font-size: 13px;
        color: #6b7280;
        margin-top: 6px;
    }
    
    .form-error {
        font-size: 13px;
        color: #ef4444;
        margin-top: 6px;
    }
    
    .current-image {
        margin-top: 12px;
        padding: 12px;
        background: #f9fafb;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .current-image img {
        width: 48px;
        height: 48px;
        object-fit: contain;
        border-radius: 4px;
    }
    
    .current-image-text {
        font-size: 13px;
        color: #6b7280;
    }
    
    .submit-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 24px;
        background: linear-gradient(135deg, #fbbf24, #d97706);
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
    }
    
    .submit-btn:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
    }
    
    .submit-btn:active {
        transform: translateY(0);
    }
    
    .submit-btn svg {
        width: 20px;
        height: 20px;
        margin-left: 8px;
    }
</style>

<div class="edit-container">
    <div class="page-header">
        <a href="{{ route('admin.brands.index') }}" class="back-btn">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </a>
        <div>
            <h1>تعديل الشركة</h1>
            <p>قم بتحديث معلومات الشركة في النموذج أدناه</p>
        </div>
    </div>

    <div class="form-card">
        <form action="{{ route('admin.brands.update', $brand) }}" method="POST" enctype="multipart/form-data" class="form-body">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name" class="form-label">
                    اسم الشركة <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="name" 
                    name="name" 
                    class="form-input @error('name') error @enderror" 
                    value="{{ old('name', $brand->name) }}" 
                    required
                >
                @error('name')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="impact" class="form-label">
                    مستوى التأثير <span class="required">*</span>
                </label>
                <select 
                    id="impact" 
                    name="impact" 
                    class="form-select @error('impact') error @enderror" 
                    required
                >
                    <option value="">اختر مستوى التأثير</option>
                    <option value="منخفض" {{ old('impact', $brand->impact) == 'منخفض' ? 'selected' : '' }}>منخفض</option>
                    <option value="متوسط" {{ old('impact', $brand->impact) == 'متوسط' ? 'selected' : '' }}>متوسط</option>
                    <option value="عالي" {{ old('impact', $brand->impact) == 'عالي' ? 'selected' : '' }}>عالي</option>
                    <option value="عالي جداً" {{ old('impact', $brand->impact) == 'عالي جداً' ? 'selected' : '' }}>عالي جداً</option>
                </select>
                @error('impact')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="image" class="form-label">
                    شعار الشركة
                </label>
                <input 
                    type="file" 
                    id="image" 
                    name="image" 
                    class="form-input @error('image') error @enderror" 
                    accept="image/*"
                >
                <div class="form-help">يجب أن يكون الشعار بصيغة JPG، PNG، أو GIF وبحجم أقل من 2MB</div>
                @if($brand->image_url)
                    <div class="current-image">
                        <img src="{{ Storage::url($brand->image_url) }}" alt="{{ $brand->name }}">
                        <span class="current-image-text">الشعار الحالي</span>
                    </div>
                @endif
                @error('image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description" class="form-label">
                    وصف الشركة <span class="required">*</span>
                </label>
                <textarea 
                    id="description" 
                    name="description" 
                    class="form-textarea @error('description') error @enderror" 
                    required
                >{{ old('description', $brand->description) }}</textarea>
                @error('description')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="country" class="form-label">
                    البلد <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="country" 
                    name="country" 
                    class="form-input @error('country') error @enderror" 
                    value="{{ old('country', $brand->country) }}" 
                    required
                >
                @error('country')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <button type="submit" class="submit-btn">
                    حفظ التغييرات
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection 