<?php

namespace App\Models;

use CodeIgniter\Model;

class PassSlipModel extends Model
{
    protected $table = 'pass_slips';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'employee_name',
        'department',
        'date_submitted',
        'purpose',
        'reason',
        'departure',
        'return_time',
        'actual_out',
        'actual_return',
        'status',
        'qr_code'
    ];
}