<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table = 'payments';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'booking_id', 'amount', 'payment_date', 
        'payment_method', 'transaction_id', 'payment_status', 'notes'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = '';

    protected $validationRules = [
        'booking_id' => 'required|numeric',
        'amount' => 'required|numeric|greater_than[0]',
        'payment_date' => 'required|valid_date',
        'payment_method' => 'required'
    ];

    public function getPaymentDetails($id)
    {
        return $this->select('payments.*, bookings.booking_number, guests.first_name, guests.last_name, guests.email, rooms.room_number')
                    ->join('bookings', 'bookings.id = payments.booking_id')
                    ->join('guests', 'guests.id = bookings.guest_id')
                    ->join('rooms', 'rooms.id = bookings.room_id')
                    ->where('payments.id', $id)
                    ->first();
    }

    public function getPaymentsByDateRange($from_date, $to_date)
    {
        return $this->where('payment_date >=', $from_date)
                    ->where('payment_date <=', $to_date)
                    ->orderBy('payment_date', 'DESC')
                    ->findAll();
    }

    public function getMonthlyRevenue($year)
    {
        return $this->select("EXTRACT(MONTH FROM payment_date) as month, TO_CHAR(payment_date, 'Month') as month_name, SUM(amount) as total")
                    ->where('EXTRACT(YEAR FROM payment_date)', $year)
                    ->groupBy('month, month_name')
                    ->orderBy('month')
                    ->findAll();
    }

    public function getDailyRevenue($date)
    {
        return $this->select('DATE(payment_date) as date, SUM(amount) as total')
                    ->where('DATE(payment_date)', $date)
                    ->get()
                    ->getRowArray();
    }

    public function getPaymentMethodBreakdown($from_date, $to_date)
    {
        return $this->select('payment_method, COUNT(*) as count, SUM(amount) as total')
                    ->where('payment_date >=', $from_date)
                    ->where('payment_date <=', $to_date)
                    ->groupBy('payment_method')
                    ->findAll();
    }
}