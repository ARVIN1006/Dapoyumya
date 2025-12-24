<?php namespace App\Models;
use CodeIgniter\Model;

class AddressModel extends Model {
    protected $table = 'user_addresses';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'label', 'recipient_name', 'phone', 'full_address', 'is_primary'];
}