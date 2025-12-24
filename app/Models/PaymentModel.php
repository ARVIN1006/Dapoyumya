<?php namespace App\Models;
use CodeIgniter\Model;

class PaymentModel extends Model {
    protected $table = 'user_payments';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'bank_name', 'account_number', 'account_holder'];
}