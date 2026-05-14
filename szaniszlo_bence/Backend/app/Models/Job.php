<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'jobs_2';

    protected $fillable = ['type', 'quantity', 'output_quantity', 'customer_id', 'state'];

    public function customer(){
        return $this->belongsTo(Customer::class);
    }
}
