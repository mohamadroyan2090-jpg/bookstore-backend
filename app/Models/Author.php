<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'photo', 'bio'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }

    // Add accessor for photo URL
    public function getPhotoUrlAttribute()
    {
        if ($this->photo) {
            return asset('storage/authors/' . $this->photo);
        }
        return null;
    }
}
