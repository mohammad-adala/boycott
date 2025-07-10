@extends('layouts.admin')

@section('title', $brand->name)
@section('page-title', 'Brand Details')

@section('content')
<style>
    .show-container {
        max-width: 1000px;
        margin: 0 auto;
    }
    
    .page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 32px;
    }
    
    .header-left {
        display: flex;
        align-items: center;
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
        margin-right: 16px;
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
    
    .header-actions {
        display: flex;
        gap: 12px;
    }
    
    .action-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 16px;
        border: none;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
        text-decoration: none;
    }
    
    .action-btn.primary {
        background: #4338ca;
        color: white;
    }
    
    .action-btn.primary:hover {
        background: #3730a3;
    }
    
    .action-btn.secondary {
        background: #f59e0b;
        color: white;
    }
    
    .action-btn.secondary:hover {
        background: #d97706;
    }
    
    .action-btn.success {
        background: #10b981;
        color: white;
    }
    
    .action-btn.success:hover {
        background: #059669;
    }
    
    .content-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 32px;
    }
    
    .main-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    
    .main-card-body {
        padding: 32px;
    }
    
    .brand-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 32px;
    }
    
    .brand-logo {
        width: 96px;
        height: 96px;
        border-radius: 12px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        padding: 12px;
    }
    
    .brand-logo img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }
    
    .brand-logo-fallback {
        color: #6b7280;
        font-size: 32px;
    }
    
    .brand-info h1 {
        font-size: 24px;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .brand-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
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
    
    .brand-status-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
    }
    
    .brand-status.active .brand-status-dot {
        background: #10b981;
    }
    
    .brand-status.inactive .brand-status-dot {
        background: #ef4444;
    }
    
    .brand-description {
        font-size: 16px;
        color: #6b7280;
        line-height: 1.6;
        margin-bottom: 16px;
    }
    
    .brand-website {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #4338ca;
        text-decoration: none;
        font-weight: 500;
        font-size: 14px;
        transition: color 0.3s;
    }
    
    .brand-website:hover {
        color: #3730a3;
    }
    
    .website-preview {
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        margin-top: 24px;
    }
    
    .browser-header {
        background: #f9fafb;
        padding: 12px 16px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .browser-dots {
        display: flex;
        gap: 4px;
    }
    
    .browser-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    
    .browser-dot.red {
        background: #ef4444;
    }
    
    .browser-dot.yellow {
        background: #f59e0b;
    }
    
    .browser-dot.green {
        background: #10b981;
    }
    
    .browser-url {
        flex: 1;
        background: white;
        border-radius: 4px;
        padding: 4px 8px;
        font-size: 12px;
        color: #6b7280;
    }
    
    .website-content {
        aspect-ratio: 16/9;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        gap: 12px;
        color: #6b7280;
    }
    
    .website-content-icon {
        font-size: 48px;
        opacity: 0.5;
    }
    
    .website-content p {
        font-size: 14px;
    }
    
    .website-content a {
        color: #4338ca;
        text-decoration: none;
        font-weight: 500;
    }
    
    .website-content a:hover {
        text-decoration: underline;
    }
    
    .sidebar {
        display: flex;
        flex-direction: column;
        gap: 24px;
    }
    
    .sidebar-card {
        background: white;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border: 1px solid #e5e7eb;
        overflow: hidden;
    }
    
    .sidebar-card-header {
        padding: 20px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .sidebar-card-title {
        font-size: 16px;
        font-weight: 600;
        color: #1f2937;
    }
    
    .sidebar-card-icon {
        color: #4338ca;
        font-size: 16px;
    }
    
    .sidebar-card-body {
        padding: 20px;
    }
    
    .info-item {
        margin-bottom: 16px;
    }
    
    .info-item:last-child {
        margin-bottom: 0;
    }
    
    .info-label {
        font-size: 12px;
        font-weight: 500;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 4px;
    }
    
    .info-value {
        font-size: 14px;
        color: #1f2937;
    }
    
    .info-value.code {
        font-family: 'Monaco', 'Menlo', 'Ubuntu Mono', monospace;
        background: #f3f4f6;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
    }
    
    .quick-actions {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px;
        border-radius: 8px;
        text-decoration: none;
        color: inherit;
        transition: all 0.3s;
        border: none;
        background: none;
        cursor: pointer;
        width: 100%;
        text-align: left;
    }
    
    .quick-action:hover {
        background: #f9fafb;
    }
    
    .quick-action.blue {
        color: #3b82f6;
    }
    
    .quick-action.green {
        color: #10b981;
    }
    
    .quick-action.purple {
        color: #8b5cf6;
    }
    
    .quick-action.red {
        color: #ef4444;
    }
    
    .quick-action-icon {
        font-size: 16px;
    }
    
    .quick-action-text {
        font-size: 14px;
        font-weight: 500;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .show-container {
            max-width: 100%;
        }
        
        .page-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }
        
        .content-grid {
            grid-template-columns: 1fr;
        }
        
        .main-card-body {
            padding: 24px;
        }
        
        .brand-header {
            flex-direction: column;
            align-items: flex-start;
            text-align: left;
        }
        
        .brand-logo {
            width: 80px;
            height: 80px;
        }
        
        .sidebar-card-body {
            padding: 16px;
        }
        
        .header-actions {
            width: 100%;
        }
        
        .action-btn {
            flex: 1;
            justify-content: center;
        }
    }
</style>

<div class="show-container fade-in">
    <!-- Page Header -->
    <div class="page-header">
        <div class="header-left">
            <a href="{{ route('admin.brands.index') }}" class="back-btn">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
            </a>
            <div>
                <h1>{{ $brand->name }}</h1>
                <p>Brand details and information</p>
            </div>
        </div>
        
        <div class="header-actions">
            <a href="{{ route('admin.brands.edit', $brand) }}" class="action-btn primary">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                </svg>
                Edit Brand
            </a>
            
            <form method="POST" action="{{ route('admin.brands.toggle-status', $brand) }}" style="display: inline;">
                @csrf
                @method('PATCH')
                <button type="submit" class="action-btn {{ $brand->is_active ? 'secondary' : 'success' }}">
                    <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($brand->is_active)
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L5.636 5.636"></path>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        @endif
                    </svg>
                    {{ $brand->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            </form>
        </div>
    </div>

    <div class="content-grid">
        <!-- Brand Preview Card -->
        <div class="main-card">
            <div class="main-card-body">
                <div class="brand-header">
                    <div class="brand-logo">
                        <img 
                            src="{{ Storage::disk('public')->url($brand->image_url) }}" 
                            alt="{{ $brand->name }}" 
                            class="max-w-full max-h-64 object-contain"
                            onerror="this.src='{{ asset('images/brands/no-logo.png') }}'"
                        >
                        <div class="brand-logo-fallback" style="display: none;">
                            <svg width="32" height="32" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="brand-info">
                        <h1>
                            {{ $brand->name }}
                            <span class="brand-status {{ $brand->is_active ? 'active' : 'inactive' }}">
                                <span class="brand-status-dot"></span>
                                {{ $brand->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </h1>
                        <p class="brand-description">{{ $brand->description ?: 'No description provided' }}</p>
                        
                        @if($brand->website_url)
                            <a href="{{ $brand->website_url }}" target="_blank" class="brand-website">
                                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                </svg>
                                Visit Website
                            </a>
                        @endif
                    </div>
                </div>
                
                <!-- Website Preview (if URL exists) -->
                @if($brand->website_url)
                    <div class="website-preview">
                        <div class="browser-header">
                            <div class="browser-dots">
                                <div class="browser-dot red"></div>
                                <div class="browser-dot yellow"></div>
                                <div class="browser-dot green"></div>
                            </div>
                            <div class="browser-url">
                                {{ $brand->website_url }}
                            </div>
                        </div>
                        <div class="website-content">
                            <div class="website-content-icon">
                                <svg width="48" height="48" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                                </svg>
                            </div>
                            <p>Website preview not available</p>
                            <a href="{{ $brand->website_url }}" target="_blank">Click to visit</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">
            <!-- Brand Information -->
            <div class="sidebar-card">
                <div class="sidebar-card-header">
                    <svg class="sidebar-card-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="sidebar-card-title">Brand Information</h3>
                </div>
                <div class="sidebar-card-body">
                    <div class="info-item">
                        <div class="info-label">Slug</div>
                        <div class="info-value code">{{ $brand->slug }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Created</div>
                        <div class="info-value">{{ $brand->created_at->format('F j, Y \a\t g:i A') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Last Updated</div>
                        <div class="info-value">{{ $brand->updated_at->format('F j, Y \a\t g:i A') }}</div>
                    </div>
                    
                    <div class="info-item">
                        <div class="info-label">Time Since Created</div>
                        <div class="info-value">{{ $brand->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="sidebar-card">
                <div class="sidebar-card-header">
                    <svg class="sidebar-card-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                    <h3 class="sidebar-card-title">Quick Actions</h3>
                </div>
                <div class="sidebar-card-body">
                    <div class="quick-actions">
                        <a href="{{ route('brands.show', $brand) }}" target="_blank" class="quick-action blue">
                            <svg class="quick-action-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span class="quick-action-text">View on Website</span>
                        </a>
                        
                        <button onclick="copyToClipboard('{{ Storage::url($brand->image_url) }}')" class="quick-action green">
                            <svg class="quick-action-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                            </svg>
                            <span class="quick-action-text">Copy Image URL</span>
                        </button>
                        
                        @if($brand->website_url)
                            <button onclick="copyToClipboard('{{ $brand->website_url }}')" class="quick-action purple">
                                <svg class="quick-action-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                </svg>
                                <span class="quick-action-text">Copy Website URL</span>
                            </button>
                        @endif
                        
                        <form method="POST" action="{{ route('admin.brands.destroy', $brand) }}" onsubmit="return confirm('Are you sure you want to delete this brand? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="quick-action red">
                                <svg class="quick-action-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                <span class="quick-action-text">Delete Brand</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            // Create a temporary toast notification
            const toast = document.createElement('div');
            toast.style.cssText = `
                position: fixed;
                bottom: 20px;
                right: 20px;
                background: #10b981;
                color: white;
                padding: 12px 16px;
                border-radius: 8px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 1000;
                font-size: 14px;
                font-weight: 500;
            `;
            toast.textContent = 'Copied to clipboard!';
            document.body.appendChild(toast);
            
            setTimeout(() => {
                toast.remove();
            }, 2000);
        }).catch(err => {
            console.error('Failed to copy text: ', err);
        });
    }
</script>
@endsection 