<?php

namespace App\Models;

use CodeIgniter\Model;

class GuestModel extends Model
{
    protected $table = 'guests';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'first_name', 'last_name', 'email', 'phone',
        'address', 'id_proof_type', 'id_proof_number', 'nationality'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'first_name' => 'required',
        'last_name'  => 'required',
        'email'      => 'permit_empty|valid_email'
    ];

    public function getGuestWithBookings($guest_id)
    {
        $bookingModel = new BookingModel();
        
        $guest = $this->find($guest_id);
        $bookings = $bookingModel->select('bookings.*, rooms.room_number, rooms.room_type')
                                  ->join('rooms', 'rooms.id = bookings.room_id')
                                  ->where('guest_id', $guest_id)
                                  ->orderBy('created_at', 'DESC')
                                  ->findAll();
        
        return [
            'guest' => $guest,
            'bookings' => $bookings,
            'total_bookings' => count($bookings),
            'total_spent' => array_sum(array_column($bookings, 'total_price'))
        ];
    }

    public function searchGuests($keyword)
    {
        return $this->like('first_name', $keyword)
                    ->orLike('last_name', $keyword)
                    ->orLike('email', $keyword)
                    ->orLike('phone', $keyword)
                    ->orLike('id_proof_number', $keyword)
                    ->findAll(20);
    }

    public function getGuestStats()
    {
        $total = $this->countAll();
        $new_this_month = $this->where('created_at >=', date('Y-m-01 00:00:00'))
                               ->countAllResults();
        
        return [
            'total' => $total,
            'new_this_month' => $new_this_month
        ];
    }
}