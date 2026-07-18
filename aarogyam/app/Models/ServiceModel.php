<?php
namespace App\Models;
use CodeIgniter\Model;
class ServiceModel extends Model {
    protected $table='services'; protected $primaryKey='id';
    protected $allowedFields=['slug','title_en','title_hi','short_en','short_hi','body_en','body_hi','image','price','duration_min','category','is_active'];
    protected $useTimestamps=true; protected $returnType='array';
}
