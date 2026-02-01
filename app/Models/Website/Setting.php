<?php

namespace App\Models\Website;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    use HasFactory;
    protected $fillable = [

        'company_name',
        'slogan',
        'address',
        'company_bank_info',
        'website',
        'contact_no',
        'email',
        'facebook',
        'twitter',
        'youtube',
        'linkedin',
        'instagram',
        'logo',
        'favicon',
        'authority_signature',
        'app_login_banner',
        'app_login_logo',
        'growup_invoice_logo',
        'properties_invoice_logo',
        'social_share_logo',
        'footer_text',
    ];
}
