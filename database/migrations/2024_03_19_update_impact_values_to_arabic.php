<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Brand;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $impactMap = [
            'low' => 'منخفض',
            'medium' => 'متوسط',
            'high' => 'عالي',
            'very high' => 'عالي جداً'
        ];

        foreach (Brand::all() as $brand) {
            if (isset($impactMap[$brand->impact])) {
                $brand->update(['impact' => $impactMap[$brand->impact]]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $impactMap = [
            'منخفض' => 'low',
            'متوسط' => 'medium',
            'عالي' => 'high',
            'عالي جداً' => 'very high'
        ];

        foreach (Brand::all() as $brand) {
            if (isset($impactMap[$brand->impact])) {
                $brand->update(['impact' => $impactMap[$brand->impact]]);
            }
        }
    }
}; 