<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartieHolderModel extends Model
{
    //
     protected $table = 'parties_user';


    protected $fillable = [
        'full_name',
        'phone_no',
        'address',
        'parties_id',
        'account_holder',
        'branch_address',
        'account_nr',
        'bank_name',
        'nib'
    ];
}
