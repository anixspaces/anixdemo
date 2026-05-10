<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model {
    use HasFactory;
    protected $fillable = ['name','slug','description','image','is_active','sort_order'];
    protected $casts    = ['is_active' => 'boolean'];

    protected static function booted(): void {
        static::creating(function ($m) {
            if (empty($m->slug)) $m->slug = Str::slug($m->name);
        });
    }
    public function products() { return $this->hasMany(Product::class); }
    public function scopeActive($q) { return $q->where('is_active', true); }
    public function getImageUrlAttribute(): string {
        return $this->image ? asset('storage/'.$this->image) : asset('images/placeholder-category.jpg');
    }
    public function getRouteKeyName(): string { return 'slug'; }
}