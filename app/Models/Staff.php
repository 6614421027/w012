<?php


namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Staff extends Model
{
    protected $table = "staff";
    protected $fillable = ["fname","lname","org_id","tit_id"];


    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'org_id');
    }
    public function Title(): BelongsTo
    {
        return $this->belongsTo(Title::class, 'tit_id');
    }
}
