<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserBillInfo extends Model
{
    protected $table = 'userbillinfo';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'planName',
        'hotspot_id',
        'hotspotlocation',
        'contactperson',
        'company',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'country',
        'zip',
        'paymentmethod',
        'cash',
        'creditcardname',
        'creditcardnumber',
        'creditcardverification',
        'creditcardtype',
        'creditcardexp',
        'notes',
        'changeuserbillinfo',
        'lead',
        'coupon',
        'ordertaker',
        'billstatus',
        'lastbill',
        'nextbill',
        'nextinvoicedue',
        'billdue',
        'postalinvoice',
        'faxinvoice',
        'emailinvoice',
        'batch_id',
        'creationdate',
        'creationby',
        'updatedate',
        'updateby',
    ];
}