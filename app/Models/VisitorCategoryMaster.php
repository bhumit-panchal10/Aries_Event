<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorCategoryMaster extends Model
{
    use HasFactory;
    protected $table = 'visitor_category_masters';

    protected $primaryKey = 'id';

    protected $fillable = [
        'strVisitorCategory',
        'strIP',
        'entry_by',
        'iStatus',
        'isDelete'
    ];
}
