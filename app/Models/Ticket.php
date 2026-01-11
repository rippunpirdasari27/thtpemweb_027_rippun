<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    // Menggunakan 'description' agar sinkron dengan kolom di database
  protected $fillable = [
    'user_id', 
    'category_id', 
    'title', 
    'description', 
    'status',
    'location',
    'image_path', 
];


    /**
     * Relasi ke User (Pemilik Laporan)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Kategori
     * Sangat penting agar Dashboard bisa menampilkan $ticket->category->name
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}