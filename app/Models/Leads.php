<?php

namespace App\Models;

use App\Mail\SaveQuoteMail;
use App\Mail\SaveQuoteMailCustomer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Mail;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Leads extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded =['id', 'created_at', 'updated_at'];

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
            $model->save(); 
        });
        static::created(function ($model) {
            $recipients = [
                'khalid@ledsigncity.com',
                'quotes@ledsigncity.com'
            ];
            $model->form_type = request()->input('form_type');
            $model->email_address = request()->input('email_address');
            $model->quote_link = request()->input('quote_link');
            $email_trigger = request()->input('email_trigger');
            if($email_trigger =="Yes"){
                Mail::to($recipients)->send(new SaveQuoteMail($model,$model->form_type));
            }
            $email_trigger_customer = request()->input('email_trigger_customer');
            if($email_trigger_customer =="Yes"){
                Mail::to($model->email_address)->send(new SaveQuoteMailCustomer($model,$model->form_type,$model->quote_link));
            }
        });
    }
}
