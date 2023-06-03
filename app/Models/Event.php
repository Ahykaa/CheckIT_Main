<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
    public function attendances()
    {
        return $this->hasMany(Attendance::class, 'eventId');
    }

    public function fines()
    {
        return $this->hasMany(Fine::class, 'eventId');
    }

    public function eventDateTimeEnd()
    {
        if ($this->startDateTime && $this->duration) {
            return $this->startDateTime->addHours($this->duration);
        }

        return null; // or handle the case when startDateTime or duration is null
    }

}