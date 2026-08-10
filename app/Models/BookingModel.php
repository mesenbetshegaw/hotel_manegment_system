<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'booking_number', 'guest_id', 'room_id', 'check_in_date',
        'check_out_date', 'adults', 'children', 'total_price',
        'booking_status', 'payment_status', 'special_requests', 'created_by'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'guest_id'       => 'required|numeric',
        'room_id'        => 'required|numeric',
        'check_in_date'  => 'required|valid_date',
        'check_out_date' => 'required|valid_date',
        'adults'         => 'required|numeric|greater_than[0]'
    ];

    public function getBookingDetails($id)
    {
        return $this->select('bookings.*, guests.first_name, guests.last_name, guests.email, guests.phone, guests.address, guests.id_proof_type, guests.id_proof_number, guests.nationality, rooms.room_number, rooms.room_type, rooms.price as room_price, rooms.floor, users.full_name as staff_name')
                    ->join('guests', 'guests.id = bookings.guest_id')
                    ->join('rooms', 'rooms.id = bookings.room_id')
                    ->join('users', 'users.id = bookings.created_by', 'left')
                    ->where('bookings.id', $id)
                    ->first();
    }

    public function getTodaysCheckins()
    {
        return $this->select('bookings.*, guests.first_name, guests.last_name, guests.phone, rooms.room_number, rooms.room_type')
                    ->join('guests', 'guests.id = bookings.guest_id')
                    ->join('rooms', 'rooms.id = bookings.room_id')
                    ->where('check_in_date', date('Y-m-d'))
                    ->where('booking_status', 'confirmed')
                    ->findAll();
    }

    public function getTodaysCheckouts()
    {
        return $this->select('bookings.*, guests.first_name, guests.last_name, guests.phone, rooms.room_number, rooms.room_type')
                    ->join('guests', 'guests.id = bookings.guest_id')
                    ->join('rooms', 'rooms.id = bookings.room_id')
                    ->where('check_out_date', date('Y-m-d'))
                    ->where('booking_status', 'confirmed')
                    ->findAll();
    }

    public function getRecentBookings($limit = 10)
    {
        return $this->select('bookings.*, guests.first_name, guests.last_name, rooms.room_number')
                    ->join('guests', 'guests.id = bookings.guest_id')
                    ->join('rooms', 'rooms.id = bookings.room_id')
                    ->orderBy('bookings.created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    public function getUpcomingBookings($days = 7)
    {
        $future_date = date('Y-m-d', strtotime("+{$days} days"));
        
        return $this->select('bookings.*, guests.first_name, guests.last_name, guests.phone, rooms.room_number')
                    ->join('guests', 'guests.id = bookings.guest_id')
                    ->join('rooms', 'rooms.id = bookings.room_id')
                    ->where('check_in_date >=', date('Y-m-d'))
                    ->where('check_in_date <=', $future_date)
                    ->where('booking_status', 'confirmed')
                    ->orderBy('check_in_date', 'ASC')
                    ->findAll();
    }

    public function getBookingStats($from_date, $to_date)
    {
        $total = $this->where('created_at >=', $from_date . ' 00:00:00')
                      ->where('created_at <=', $to_date . ' 23:59:59')
                      ->countAllResults();
        
        $confirmed = $this->where('created_at >=', $from_date . ' 00:00:00')
                          ->where('created_at <=', $to_date . ' 23:59:59')
                          ->where('booking_status', 'confirmed')
                          ->countAllResults();
        
        $cancelled = $this->where('created_at >=', $from_date . ' 00:00:00')
                          ->where('created_at <=', $to_date . ' 23:59:59')
                          ->where('booking_status', 'cancelled')
                          ->countAllResults();
        
        $completed = $this->where('created_at >=', $from_date . ' 00:00:00')
                          ->where('created_at <=', $to_date . ' 23:59:59')
                          ->where('booking_status', 'completed')
                          ->countAllResults();
        
        return [
            'total' => $total,
            'confirmed' => $confirmed,
            'cancelled' => $cancelled,
            'completed' => $completed
        ];
    }
}