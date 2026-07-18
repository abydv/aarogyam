<?php
namespace App\Models;
use CodeIgniter\Model;
class BlogModel extends Model {
    protected $table='blogs'; protected $primaryKey='id';
    protected $allowedFields=['slug','title_en','title_hi','excerpt_en','excerpt_hi','body_en','body_hi','image','author','tags','published'];
    protected $useTimestamps=true; protected $returnType='array';
}
