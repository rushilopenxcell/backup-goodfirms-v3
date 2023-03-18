<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyPortfolio extends App
{
    function company_profile(): BelongsTo
    {
        return $this->belongsTo(CompanyProfile::class, 'company_profile_id');
    }

    function portfolio_images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class, 'company_portfolio_id');
    }
}
