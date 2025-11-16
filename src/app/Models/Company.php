<?php

declare(strict_types=1);

namespace App\Models;

use App\Traits\HasVersioning;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;
    use HasVersioning;

    protected $fillable = [
        'name',
        'edrpou',
        'address',
        'version',
    ];

    public function versions(): HasMany
    {
        return $this->hasMany(CompanyVersion::class);
    }
}
