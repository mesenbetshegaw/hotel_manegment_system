<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\RoomModel;
use App\Models\GuestModel;
use App\Models\PaymentModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $roomModel = new RoomModel();
        $guestModel = new GuestModel();
        $paymentModel = new PaymentModel();
        
        // Statistics
        $data['total_rooms'] = $roomModel->countAll();
        $data['available_rooms'] = $roomModel->where('status', 'available')->countAll();
        $data['occupied_rooms'] = $roomModel->where('status', 'occupied')->countAll();
        $data['maintenance_rooms'] = $roomModel->where('status', 'maintenance')->countAll();
        
        $data['total_bookings'] = $bookingModel->countAll();
        $data['confirmed_bookings'] = $bookingModel->where('booking_status', 'confirmed')->countAll();
        $data['pending_bookings'] = $bookingModel->where('booking_status', 'pending')->countAll();
        $data['cancelled_bookings'] = $bookingModel->where('booking_status', 'cancelled')->countAll();
        
        $data['total_guests'] = $guestModel->countAll();
        
        // Today's revenue
        $today = date('Y-m-d');
        $data['today_revenue'] = $paymentModel->selectSum('amount')
                                              ->where('DATE(payment_date)', $today)
                                              ->get()
                                              ->getRowArray()['amount'] ?? 0;
        
        // Today's check-ins and check-outs
        $data['today_checkins'] = $bookingModel->getTodaysCheckins();
        $data['today_checkouts'] = $bookingModel->getTodaysCheckouts();
        
        // Recent bookings
        $data['recent_bookings'] = $bookingModel->getRecentBookings(10);
        
        // Monthly revenue chart data
        $data['monthly_revenue'] = $paymentModel->getMonthlyRevenue(date('Y'));
        
        // Room occupancy chart data
        $data['room_occupancy'] = [
            'available' => $data['available_rooms'],
            'occupied' => $data['occupied_rooms'],
            'maintenance' => $data['maintenance_rooms']
        ];
        
        return view('dashboard/index', $data);
    }
}