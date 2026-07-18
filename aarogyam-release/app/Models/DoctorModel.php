<?php
namespace App\Models;
use CodeIgniter\Model;
class DoctorModel extends Model {
    protected $table='doctors'; protected $primaryKey='id';
    protected $allowedFields=['slug','name','title','specialty','qualification','experience','bio_en','bio_hi','photo','is_active'];
    protected $useTimestamps=true; protected $returnType='array';
}
