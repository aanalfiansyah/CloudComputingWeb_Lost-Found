<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'location_id', 
        'title', 'description', 'type', 'status', 'date', 'image'
    ];

    protected $casts = [
        'date' => 'date',
    ];

    // Relasi ke user (pemilik)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke lokasi
    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    // Relasi klaim
    public function claims()
    {
        return $this->hasMany(Claim::class);
    }

    // Relasi komentar
    public function comments()
    {
        return $this->hasMany(Comment::class)->latest();
    }
}
