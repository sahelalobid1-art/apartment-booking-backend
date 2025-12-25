<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Apartment extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'title',
        'description',
        'governorate',
        'city',
        'address',
        'price_per_night',
        'bedrooms',
        'bathrooms',
        'area',
        'max_guests',
        'amenities',
        'status',
        'average_rating',
        'total_reviews',
    ];

    protected $casts = [
        'amenities' => 'array',
        'price_per_night' => 'decimal:2',
        'area' => 'decimal:2',
        'average_rating' => 'decimal:2',
    ];

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function images()
    {
        return $this->hasMany(ApartmentImage::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function scopeFilter($query, $filters)
    {
        if (isset($filters['governorate'])) {
            $query->where('governorate', $filters['governorate']);
        }

        if (isset($filters['city'])) {
            $query->where('city', $filters['city']);
        }

        if (isset($filters['min_price'])) {
            $query->where('price_per_night', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price_per_night', '<=', $filters['max_price']);
        }

        if (isset($filters['bedrooms'])) {
            $query->where('bedrooms', '>=', $filters['bedrooms']);
        }

        if (isset($filters['bathrooms'])) {
            $query->where('bathrooms', '>=', $filters['bathrooms']);
        }

        if (isset($filters['max_guests'])) {
            $query->where('max_guests', '>=', $filters['max_guests']);
        }

        return $query;
    }

    public function updateRating()
{
    $this->average_rating = $this->reviews()->avg('rating') ?? 0;
    $this->total_reviews = $this->reviews()->count();
    $this->save();
}
}
// Add this method to Apartment model
