<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserInfo extends Model
{
    protected $table = 'userinfo';
    public $timestamps = false;

    protected $fillable = [
        'username',
        'firstname',
        'lastname',
        'email',
        'department',
        'company',
        'workphone',
        'homephone',
        'mobilephone',
        'address',
        'city',
        'state',
        'country',
        'zip',
        'notes',
        'changeuserinfo',
        'portalloginpassword',
        'enableportallogin',
        'creationdate',
        'creationby',
        'updatedate',
        'updateby',
    ];
}