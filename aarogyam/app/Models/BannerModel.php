<?php
namespace App\Models;
use CodeIgniter\Model;
class BannerModel extends Model {
    protected $table='banners'; protected $primaryKey='id';
    protected $allowedFields=['title_en','title_hi','subtitle_en','subtitle_hi','image','cta_text_en','cta_text_hi','cta_link','sort_order','is_active'];
    protected $useTimestamps=true; protected $returnType='array';
}
