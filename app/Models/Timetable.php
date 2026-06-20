<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
#[Fillable(['class_name','academic_year','day_of_week','start_time','end_time','subject','teacher_name','room'])]
class Timetable extends Model {}