<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class BaseModel extends Model
{
    protected $connection = 'tenant';
}
