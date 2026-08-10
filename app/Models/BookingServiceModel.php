<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingServiceModel extends Model
{
    protected $table = 'booking_services';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'booking_id', 'service_id', 'quantity', 'price'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';

    protected $validationRules = [
        'booking_id' => 'required|numeric',
        'service_id' => 'required|numeric',
        'quantity' => 'required|numeric|greater_than[0]',
        'price' => 'required|numeric|greater_than[0]'
    ];

    public function getBookingServices($booking_id)
    {
        return $this->select('booking_services.*, services.service_name, services.category')
                    ->join('services', 'services.id = booking_services.service_id')
                    ->where('booking_id', $booking_id)
                    ->findAll();
    }

    public function getTotalForBooking($booking_id)
    {
        return $this->selectSum('price * quantity', 'total')
                    ->where('booking_id', $booking_id)
                    ->get()
                    ->getRowArray()['total'] ?? 0;
    }
}