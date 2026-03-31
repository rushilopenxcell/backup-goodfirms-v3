<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyAiTool extends Model
{
    protected $table = "company_ai_tools";

    public function aitool()
    {
        return $this->belongsTo(AiTool::class,'ai_tool_id');
    }
}
