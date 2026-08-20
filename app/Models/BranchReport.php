<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BranchReport extends Model
{
    protected $fillable = [
        'branch_id',
        'report_date',
        'total_revenue',
        'total_expenses',
        'net_profit',
        'profit_percentage',
        'total_orders',
        'summary_notes'
    ];

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
