<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    public $timestamps = false;
    protected $fillable = ['role', 'can_post_jobs', 'can_view_salary', 'can_approve_offers', 'can_manage_users'];
    protected $casts = ['can_post_jobs' => 'bool', 'can_view_salary' => 'bool', 'can_approve_offers' => 'bool', 'can_manage_users' => 'bool'];
}
