<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Record extends Model
{
    protected $table = "records";
public function scopeWithQuiz($query)
{
    return $query->join('quizes', 'records.quiz_id', '=', 'quizes.id')
                 ->select('quizes.*', 'records.*');
}

 public function records()
  {
    return $this->belongsTo(Quiz::class);
  }

}
