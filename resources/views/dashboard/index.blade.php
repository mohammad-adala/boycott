@extends('layouts.admin')

@section('title', 'لوحة التحكم')
@section('page-title', 'نظرة عامة على لوحة التحكم')

@section('content')
<style>
    .dashboard-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .welcome-section {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 16px;
        padding: 32px;
        color: white;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
    }
    
    .welcome-section::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 200px;
        height: 200px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        transform: translate(50%, -50%);
    }
    
    .welcome-title {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
        position: relative;
        z-index: 1;
    }
    
    .welcome-subtitle {
        font-size: 16px;
        opacity: 0.9;
        position: relative;
        z-index: 1;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 24px;
        margin-bottom: 32px;
    }
    
    .stat-card {
        background: white;
        border-radius: 12px;
        padding: 24px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        transition: all 0.3s ease;
        border: 1px solid #e5e7eb;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.15);
    }
    
    .stat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 16px;
    }
    
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }
    
    .stat-icon.blue {
        background: #3b82f6;
    }
    
    .stat-icon.green {
        background: #10b981;
    }
    
    .stat-icon.red {
        background: #ef4444;
    }
    
    .stat-icon.purple {
        background: #8b5cf6;
    }
    
    .stat-title {
        font-size: 14px;
        font-weight: 500;
        color: #6b7280;
        margin-bottom: 4px;
    }
    
    .stat-value {
        font-size: 32px;
        font-weight: 700;
        color: #1f2937;
    }
    
    .stat-change {
        font-size: 14px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 4px;
    }
    
    .stat-change.positive {
        color: #10b981;
    }
    
    .stat-change.negative {
        color: #ef4444;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }
    
    .content-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    
    .content-card-header {
        padding: 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .content-card-title {
        font-size: 18px;
        font-weight: 600;
        color: #1f2937;
    }
    
    .view-all-link {
        color: #4338ca;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 4px;
        transition: color 0.3s;
    }
    
    .view-all-link:hover {
        color: #3730a3;
    }
    
    .content-card-body {
        padding: 24px;
    }
    
    .recent-brand-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 16px;
        border-radius: 8px;
        transition: background-color 0.3s;
    }
    
    .recent-brand-item:hover {
        background: #f9fafb;
    }
    
    .recent-brand-item:not(:last-child) {
        margin-bottom: 8px;
    }
    
    .brand-logo {
        width: 48px;
        height: 48px;
        border-radius: 8px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    
    .brand-logo img {
        width: 32px;
        height: 32px;
        object-fit: contain;
    }
    
    .brand-logo-fallback {
        color: #6b7280;
        font-size: 16px;
    }
    
    .brand-info {
        flex: 1;
    }
    
    .brand-name {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 2px;
    }
    
    .brand-date {
        font-size: 12px;
        color: #6b7280;
    }
    
    .brand-status {
        padding: 4px 8px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .brand-status.active {
        background: #dcfce7;
        color: #166534;
    }
    
    .brand-status.inactive {
        background: #fee2e2;
        color: #dc2626;
    }
    
    .quick-action-item {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px;
        border-radius: 8px;
        text-decoration: none;
        transition: all 0.3s;
        color: inherit;
    }
    
    .quick-action-item:hover {
        transform: translateY(-2px);
    }
    
    .quick-action-item:not(:last-child) {
        margin-bottom: 12px;
    }
    
    .quick-action-item.purple {
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
    }
    
    .quick-action-item.purple:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
    }
    
    .quick-action-item.blue {
        background: #f0f9ff;
        border: 1px solid #e0f2fe;
    }
    
    .quick-action-item.blue:hover {
        background: #e0f2fe;
        border-color: #bae6fd;
    }
    
    .quick-action-item.green {
        background: #f0fdf4;
        border: 1px solid #dcfce7;
    }
    
    .quick-action-item.green:hover {
        background: #dcfce7;
        border-color: #bbf7d0;
    }
    
    .quick-action-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 16px;
    }
    
    .quick-action-icon.purple {
        background: #8b5cf6;
    }
    
    .quick-action-icon.blue {
        background: #3b82f6;
    }
    
    .quick-action-icon.green {
        background: #10b981;
    }
    
    .quick-action-content h3 {
        font-size: 14px;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 2px;
    }
    
    .quick-action-content p {
        font-size: 12px;
        color: #6b7280;
    }
    
    .empty-state {
        text-align: center;
        padding: 48px 24px;
        color: #6b7280;
    }
    
    .empty-state-icon {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    
    .empty-state-text {
        font-size: 16px;
        margin-bottom: 8px;
    }
    
    .empty-state-link {
        color: #4338ca;
        text-decoration: none;
        font-weight: 500;
    }
    
    .empty-state-link:hover {
        text-decoration: underline;
    }
    
    /* Responsive Design */
    @media (max-width: 1024px) {
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .stats-grid {
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        }
    }
    
    @media (max-width: 768px) {
        .welcome-section {
            padding: 24px;
        }
        
        .welcome-title {
            font-size: 24px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .stat-card {
            padding: 20px;
        }
        
        .content-card-header,
        .content-card-body {
            padding: 20px;
        }
    }
</style>

<div class="dashboard-container fade-in">
    <!-- Welcome Section -->
    <div class="welcome-section">
        <h1 class="welcome-title">مرحباً بعودتك، {{ Auth::user()->name }}!</h1>
        <p class="welcome-subtitle">إليك ما يحدث مع شركاتك اليوم.</p>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-title">إجمالي الشركات</div>
                    <div class="stat-value">{{ $stats['total_brands'] }}</div>
                </div>
                <div class="stat-icon blue">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-change positive">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                </svg>
                12% من الشهر الماضي
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-title">الشركات النشطة</div>
                    <div class="stat-value">{{ $stats['active_brands'] }}</div>
                </div>
                <div class="stat-icon green">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-change positive">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                </svg>
                8% من الشهر الماضي
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-title">الشركات غير النشطة</div>
                    <div class="stat-value">{{ $stats['inactive_brands'] }}</div>
                </div>
                <div class="stat-icon red">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-change negative">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                </svg>
                3% من الشهر الماضي
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div>
                    <div class="stat-title">إجمالي المستخدمين</div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                </div>
                <div class="stat-icon purple">
                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                </div>
            </div>
            <div class="stat-change positive">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"></path>
                </svg>
                5% من الشهر الماضي
            </div>
        </div>
    </div>

    <!-- Content Grid -->
    <div class="content-grid">
        <!-- Recent Brands -->
        <div class="content-card">
            <div class="content-card-header">
                <h3 class="content-card-title">الشركات الأخيرة</h3>
                <a href="{{ route('admin.brands.index') }}" class="view-all-link">
                    عرض الكل
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>
            <div class="content-card-body">
                @if($recent_brands->count() > 0)
                    @foreach($recent_brands as $brand)
                        <div class="recent-brand-item">
                            <div class="brand-logo">
                                <img src="{{ Storage::url($brand->image_url) }}" alt="{{ $brand->name }}" onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">
                                <div class="brand-logo-fallback" style="display: none;">
                                    <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            </div>
                            <div class="brand-info">
                                <div class="brand-name">{{ $brand->name }}</div>
                                <div class="brand-date">{{ $brand->created_at->diffForHumans() }}</div>
                            </div>
                            <div class="brand-status {{ $brand->is_active ? 'active' : 'inactive' }}">
                                {{ $brand->is_active ? 'نشط' : 'غير نشط' }}
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                        </div>
                        <div class="empty-state-text">لا توجد شركات بعد</div>
                        <a href="{{ route('admin.brands.create') }}" class="empty-state-link">إنشاء شركتك الأولى</a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-card">
            <div class="content-card-header">
                <h3 class="content-card-title">الإجراءات السريعة</h3>
            </div>
            <div class="content-card-body">
                <a href="{{ route('admin.brands.create') }}" class="quick-action-item purple">
                    <div class="quick-action-icon purple">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h3>إضافة شركة جديدة</h3>
                        <p>إنشاء مدخل شركة جديد</p>
                    </div>
                </a>

                <a href="{{ route('admin.brands.index') }}" class="quick-action-item blue">
                    <div class="quick-action-icon blue">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h3>إدارة الشركات</h3>
                        <p>تحرير وإدارة الشركات الموجودة</p>
                    </div>
                </a>

                <a href="{{ route('brands.index') }}" target="_blank" class="quick-action-item green">
                    <div class="quick-action-icon green">
                        <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                        </svg>
                    </div>
                    <div class="quick-action-content">
                        <h3>عرض الموقع</h3>
                        <p>مشاهدة صفحة الشركات العامة</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection 