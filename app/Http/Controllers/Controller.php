<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Get the URL for a public image
     */
    protected function publicImage($path)
    {
        return asset('images/' . ltrim($path, '/'));
    }
    
    /**
     * Get the URL for a storage image
     */
    protected function storageImage($path)
    {
        return asset('storage/images/' . ltrim($path, '/'));
    }
    
    /**
     * Get brand logo URL (checks both storage and public)
     */
    protected function brandLogo($filename)
    {
        // First check storage (for uploaded logos)
        $storagePath = storage_path('app/public/images/brands/' . $filename);
        if (file_exists($storagePath)) {
            return $this->storageImage('brands/' . $filename);
        }
        
        // Fallback to public directory
        $publicPath = public_path('images/brands/' . $filename);
        if (file_exists($publicPath)) {
            return $this->publicImage('brands/' . $filename);
        }
        
        // Return placeholder if not found
        return $this->publicImage('logos/placeholder.png');
    }
    
    /**
     * Get banner image URL
     */
    protected function bannerImage($filename)
    {
        $publicPath = public_path('images/banners/' . $filename);
        if (file_exists($publicPath)) {
            return $this->publicImage('banners/' . $filename);
        }
        
        return $this->publicImage('banners/default-banner.jpg');
    }
}
