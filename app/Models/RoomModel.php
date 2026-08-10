<?php

namespace App\Models;

use CodeIgniter\Model;

class RoomModel extends Model
{
    protected $table = 'rooms';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'room_number', 'room_type', 'price', 'capacity', 
        'status', 'description', 'amenities', 'floor'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'room_number' => 'required|is_unique[rooms.room_number,id,{id}]',
        'room_type'   => 'required',
        'price'       => 'required|numeric|greater_than[0]',
        'capacity'    => 'required|numeric|greater_than[0]'
    ];

    protected $validationMessages = [
        'room_number' => [
            'is_unique' => 'Room number already exists'
        ]
    ];

    public function getAvailableRooms($check_in, $check_out)
    {
        $sql = "SELECT * FROM rooms WHERE status = 'available' 
                AND id NOT IN (
                    SELECT room_id FROM bookings 
                    WHERE booking_status != 'cancelled'
                    AND (
                        (check_in_date <= :check_out: AND check_out_date >= :check_in:)
                    )
                )";
        
        return $this->db->query($sql, [
            'check_in' => $check_in,
            'check_out' => $check_out
        ])->getResultArray();
    }

    public function getRoomTypes()
    {
        return $this->select('room_type')
                    ->distinct()
                    ->findAll();
    }

    public function getRoomStats()
    {
        $total = $this->countAll();
        $available = $this->where('status', 'available')->countAllResults();
        $occupied = $this->where('status', 'occupied')->countAllResults();
        $maintenance = $this->where('status', 'maintenance')->countAllResults();
        
        return [
            'total' => $total,
            'available' => $available,
            'occupied' => $occupied,
            'maintenance' => $maintenance
        ];
    }
}