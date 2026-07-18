<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $allowedFields = ['name','email','phone','password','role','gender','dob','address'];
    protected $useTimestamps = true;
    protected $validationRules = [
        'name'  => 'required|min_length[2]|max_length[120]',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'required|min_length[6]',
    ];

    public function verify(string $email, string $password): ?array
    {
        $u = $this->where('email', $email)->first();
        if ($u && password_verify($password, $u['password'])) return $u;
        return null;
    }
}
