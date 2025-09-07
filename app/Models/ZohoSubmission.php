<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class ZohoSubmission extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected $fillable = [
        'name', 'email_address', 'phone_number', 'zip_code', 'description', 'city', 'state', 
        'country', 'website', 'coverage_area', 'created_by', 'updated_by', 'deleted_by'
    ];

    public static function boot()
    {
        parent::boot();
 
        static::creating(function ($model) {
            $model->created_by = Auth::check() ? Auth::id() : null;
        });

        static::updating(function ($model) {
            $model->updated_by = Auth::check() ? Auth::id() : null;
        });

        static::deleting(function ($model) {
            $model->deleted_by = Auth::check() ? Auth::id() : null;
            $model->save(); // Make sure to save the model after modifying the deleted_by field.
        });
    }
}