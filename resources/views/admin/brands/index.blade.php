@extends('layouts.admin')

@section('title', 'إدارة الشركات')
@section('page-title', 'إدارة الشركات')

@section('content')
<style>
    .brands-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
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
    
    .add-brand-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 20px;
        background: linear-gradient(135deg, #fbbf24, #d97706);
        color: white;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(251, 191, 36, 0.3);
    }
    
    .add-brand-btn:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(251, 191, 36, 0.4);
    }
    
    .search-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        margin-bottom: 24px;
    }
    
    .search-form {
        display: flex;
        gap: 16px;
        align-items: end;
    }
    
    .search-field {
        flex: 1;
    }
    
    .search-field label {
        display: block;
        font-size: 14px;
        font-weight: 500;
        color: #374151;
        margin-bottom: 6px;
    }
    
    .search-input {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        font-family: 'Cairo', sans-serif;
    }
    
    .search-input:focus {
        outline: none;
        border-color: #fbbf24;
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
    }
    
    .search-input-icon {
        position: relative;
    }
    
    .search-input-icon input {
        padding-right: 44px;
    }
    
    .search-input-icon svg {
        position: absolute;
        right: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: #6b7280;
        width: 16px;
        height: 16px;
    }
    
    .select-field {
        min-width: 140px;
    }
    
    .search-select {
        width: 100%;
        padding: 12px 16px;
        border: 2px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        background: white;
        transition: all 0.3s;
        font-family: 'Cairo', sans-serif;
    }
    
    .search-select:focus {
        outline: none;
        border-color: #fbbf24;
        box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.1);
    }
    
    .search-buttons {
        display: flex;
        gap: 8px;
    }
    
    .search-btn {
        padding: 12px 16px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .search-btn.primary {
        background: linear-gradient(135deg, #fbbf24, #d97706);
        color: white;
    }
    
    .search-btn.primary:hover {
        background: linear-gradient(135deg, #d97706, #b45309);
    }
    
    .search-btn.secondary {
        background: #6b7280;
        color: white;
    }
    
    .search-btn.secondary:hover {
        background: #4b5563;
    }
    
    .brands-table-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    
    .brands-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .brands-table th {
        background: #f9fafb;
        padding: 16px;
        text-align: right;
        font-size: 12px;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .brands-table td {
        padding: 16px;
        border-bottom: 1px solid #f3f4f6;
        vertical-align: middle;
        text-align: right;
    }
    
    .brands-table tr:hover {
        background: #f9fafb;
    }
    
    .brand-logo {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        object-fit: contain;
    }
    
    .brand-name {
        font-weight: 600;
        color: #1f2937;
        text-decoration: none;
    }
    
    .brand-name:hover {
        color: #fbbf24;
    }
    
    .brand-description {
        font-size: 14px;
        color: #6b7280;
        max-width: 300px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    
    .impact-badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .impact-badge.low {
        background: #dcfce7;
        color: #15803d;
    }
    
    .impact-badge.medium {
        background: #fef9c3;
        color: #854d0e;
    }
    
    .impact-badge.high {
        background: #ffedd5;
        color: #9a3412;
    }
    
    .impact-badge.very-high {
        background: #fee2e2;
        color: #991b1b;
    }
    
    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        color: #6b7280;
        transition: all 0.2s;
    }
    
    .action-btn:hover {
        background: #f3f4f6;
        color: #374151;
    }
    
    .action-btn.edit {
        color: #fbbf24;
    }
    
    .action-btn.delete {
        color: #ef4444;
    }
    
    .action-btn.edit:hover {
        background: #fef3c7;
    }
    
    .action-btn.delete:hover {
        background: #fee2e2;
    }
</style>

<div class="brands-container">
    <div class="page-header">
        <div>
            <h1>إدارة الشركات</h1>
            <p>قم بإدارة وتنظيم قائمة الشركات</p>
        </div>
        <a href="{{ route('admin.brands.create') }}" class="add-brand-btn">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            إضافة شركة جديدة
        </a>
    </div>

    <div class="search-card">
        <form action="{{ route('admin.brands.index') }}" method="GET" class="search-form">
            <div class="search-field">
                <label for="search">البحث</label>
                <div class="search-input-icon">
                    <input 
                        type="text" 
                        id="search" 
                        name="search" 
                        class="search-input" 
                        placeholder="ابحث عن طريق اسم الشركة أو الوصف"
                        value="{{ request('search') }}"
                    >
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="select-field">
                <label for="impact">مستوى التأثير</label>
                <select id="impact" name="impact" class="search-select">
                    <option value="">الكل</option>
                    <option value="low" {{ request('impact') == 'low' ? 'selected' : '' }}>منخفض</option>
                    <option value="medium" {{ request('impact') == 'medium' ? 'selected' : '' }}>متوسط</option>
                    <option value="high" {{ request('impact') == 'high' ? 'selected' : '' }}>عالي</option>
                    <option value="very high" {{ request('impact') == 'very high' ? 'selected' : '' }}>عالي جداً</option>
                </select>
            </div>

            <div class="search-buttons">
                <button type="submit" class="search-btn primary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                    بحث
                </button>
                <a href="{{ route('admin.brands.index') }}" class="search-btn secondary">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    إعادة تعيين
                </a>
            </div>
        </form>
    </div>

    <div class="brands-table-card">
        <table class="brands-table">
            <thead>
                <tr>
                    <th>الشعار</th>
                    <th>اسم الشركة</th>
                    <th>الوصف</th>
                    <th>البلد</th>
                    <th>مستوى التأثير</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($brands as $brand)
                    <tr>
                        <td>
                            <img src="{{ Storage::url($brand->image_url) }}" alt="{{ $brand->name }}" class="brand-logo">
                        </td>
                        <td>
                            <a href="{{ route('admin.brands.show', $brand) }}" class="brand-name">
                                {{ $brand->name }}
                            </a>
                        </td>
                        <td>
                            <div class="brand-description" title="{{ $brand->description }}">
                                {{ $brand->description }}
                            </div>
                        </td>
                        <td>{{ $brand->country }}</td>
                        <td>
                            <span class="impact-badge {{ str_replace(' ', '-', $brand->impact) }}">
                                @switch($brand->impact)
                                    @case('low')
                                        منخفض
                                        @break
                                    @case('medium')
                                        متوسط
                                        @break
                                    @case('high')
                                        عالي
                                        @break
                                    @case('very high')
                                        عالي جداً
                                        @break
                                @endswitch
                            </span>
                        </td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.brands.edit', $brand) }}" class="action-btn edit" title="تعديل">
                                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                    </svg>
                                </a>
                                <form action="{{ route('admin.brands.destroy', $brand) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn delete" title="حذف" onclick="return confirm('هل أنت متأكد من حذف هذه الشركة؟')">
                                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-8 text-gray-500">
                            لا توجد شركات لعرضها
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="p-4">
            {{ $brands->links() }}
        </div>
    </div>
</div>
@endsection 