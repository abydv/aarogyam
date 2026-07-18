<?php
namespace App\Models;
use CodeIgniter\Model;
class TreatmentHistoryModel extends Model {
    protected $table='treatment_history'; protected $primaryKey='id';
    protected $allowedFields=['user_id','appointment_id','doctor_id','diagnosis','prescription','notes','visit_date'];
    protected $useTimestamps=true; protected $returnType='array';
}
