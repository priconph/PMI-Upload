<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SystemOneSubcon extends Model{
    protected $table = 'db_subcon.tbl_EmployeeInfo';
    protected $connection = 'mysql_systemone_subcon';
}