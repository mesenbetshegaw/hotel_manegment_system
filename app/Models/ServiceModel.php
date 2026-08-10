<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'service_name', 'description', 'price', 'category'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';

    protected $validationRules = [
        'service_name' => 'required',
        'price' => 'required|numeric|greater_than[0]',
        'category' => 'required'
    ];

    public function getServicesByCategory()
    {
        return $this->select('category, COUNT(*) as count, SUM(price) as total_value')
                    ->groupBy('category')
                    ->findAll();
    }

    public function getPopularServices($limit = 5)
    {
        $bookingServiceModel = new BookingServiceModel();
        
        return $bookingServiceModel->select('services.service_name, services.category, SUM(booking_services.quantity) as total_quantity, SUM(booking_services.price * booking_services.quantity) as total_revenue')
                                   ->join('services', 'services.id = booking_services.service_id')
                                   ->groupBy('services.id, services.service_name, services.category')
                                   ->orderBy('total_quantity', 'DESC')
                                   ->limit($limit)
                                   ->findAll();
    }
}