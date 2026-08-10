<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;
use App\Models\RoomModel;

class Reports extends BaseController
{
    public function index()
    {
        return view('reports/index');
    }

    public function occupancy()
    {
        $roomModel = new RoomModel();
        $bookingModel = new BookingModel();
        
        $month = $this->request->getGet('month') ?: date('m');
        $year = $this->request->getGet('year') ?: date('Y');
        
        // Get all rooms
        $rooms = $roomModel->findAll();
        $occupancy_data = [];
        
        foreach ($rooms as $room) {
            $days_in_month = cal_days_in_month(CAL_GREGORIAN, $month, $year);
            $occupied_days = 0;
            
            // Get bookings for this room in the selected month
            $bookings = $bookingModel->where('room_id', $room['id'])
                                     ->where('booking_status !=', 'cancelled')
                                     ->where('check_in_date <=', "$year-$month-$days_in_month")
                                     ->where('check_out_date >=', "$year-$month-01")
                                     ->findAll();
            
            foreach ($bookings as $booking) {
                $check_in = new \DateTime($booking['check_in_date']);
                $check_out = new \DateTime($booking['check_out_date']);
                $month_start = new \DateTime("$year-$month-01");
                $month_end = new \DateTime("$year-$month-$days_in_month");
                
                // Calculate overlapping days
                $start = max($check_in, $month_start);
                $end = min($check_out, $month_end);
                
                if ($start <= $end) {
                    $interval = $start->diff($end);
                    $occupied_days += $interval->days + 1;
                }
            }
            
            $occupancy_rate = ($occupied_days / $days_in_month) * 100;
            
            $occupancy_data[] = [
                'room' => $room,
                'occupied_days' => $occupied_days,
                'occupancy_rate' => round($occupancy_rate, 2)
            ];
        }
        
        $data['occupancy_data'] = $occupancy_data;
        $data['month'] = $month;
        $data['year'] = $year;
        $data['month_name'] = date('F', mktime(0, 0, 0, $month, 1));
        
        return view('reports/occupancy', $data);
    }

    public function revenue()
    {
        $paymentModel = new PaymentModel();
        
        $year = $this->request->getGet('year') ?: date('Y');
        
        // Get monthly revenue
        $monthly_revenue = $paymentModel->getMonthlyRevenue($year);
        
        // Fill in missing months
        $revenue_data = [];
        for ($i = 1; $i <= 12; $i++) {
            $found = false;
            foreach ($monthly_revenue as $mr) {
                if ($mr['month'] == $i) {
                    $revenue_data[] = $mr;
                    $found = true;
                    break;
                }
            }
            if (!$found) {
                $revenue_data[] = [
                    'month' => $i,
                    'month_name' => date('F', mktime(0, 0, 0, $i, 1)),
                    'total' => 0
                ];
            }
        }
        
        // Get payment method breakdown
        $payment_methods = $paymentModel->select('payment_method, SUM(amount) as total')
                                        ->where('YEAR(payment_date)', $year)
                                        ->groupBy('payment_method')
                                        ->findAll();
        
        $data['revenue_data'] = $revenue_data;
        $data['payment_methods'] = $payment_methods;
        $data['year'] = $year;
        $data['total_revenue'] = array_sum(array_column($revenue_data, 'total'));
        
        return view('reports/revenue', $data);
    }

    public function bookings()
    {
        $bookingModel = new BookingModel();
        
        $from_date = $this->request->getGet('from_date') ?: date('Y-m-01');
        $to_date = $this->request->getGet('to_date') ?: date('Y-m-t');
        
        // Get bookings in date range
        $bookings = $bookingModel->select('bookings.*, guests.first_name, guests.last_name, rooms.room_number')
                                 ->join('guests', 'guests.id = bookings.guest_id')
                                 ->join('rooms', 'rooms.id = bookings.room_id')
                                 ->where('bookings.created_at >=', $from_date . ' 00:00:00')
                                 ->where('bookings.created_at <=', $to_date . ' 23:59:59')
                                 ->orderBy('bookings.created_at', 'DESC')
                                 ->findAll();
        
        // Booking status breakdown
        $status_breakdown = $bookingModel->select('booking_status, COUNT(*) as count')
                                         ->where('created_at >=', $from_date . ' 00:00:00')
                                         ->where('created_at <=', $to_date . ' 23:59:59')
                                         ->groupBy('booking_status')
                                         ->findAll();
        
        $data['bookings'] = $bookings;
        $data['status_breakdown'] = $status_breakdown;
        $data['from_date'] = $from_date;
        $data['to_date'] = $to_date;
        $data['total_bookings'] = count($bookings);
        
        return view('reports/bookings', $data);
    }

    public function generate()
    {
        $report_type = $this->request->getPost('report_type');
        $from_date = $this->request->getPost('from_date');
        $to_date = $this->request->getPost('to_date');
        
        switch ($report_type) {
            case 'occupancy':
                return redirect()->to("/reports/occupancy?month=" . date('m', strtotime($from_date)) . "&year=" . date('Y', strtotime($from_date)));
            case 'revenue':
                return redirect()->to("/reports/revenue?year=" . date('Y', strtotime($from_date)));
            case 'bookings':
                return redirect()->to("/reports/bookings?from_date=$from_date&to_date=$to_date");
            default:
                return redirect()->to('/reports')->with('error', 'Invalid report type');
        }
    }
}