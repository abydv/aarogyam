<?php
namespace App\Models;
use CodeIgniter\Model;
class TestimonialModel extends Model {
    protected $table='testimonials'; protected $primaryKey='id';
    protected $allowedFields=['name','city','message_en','message_hi','rating','photo','is_active'];
    protected $useTimestamps=true; protected $returnType='array';
}
