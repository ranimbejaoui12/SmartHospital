<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Enums\UserRoles;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // ==============================
        // USERS
        // ==============================
        $doctors  = User::where('role', UserRoles::DOCTOR)->count();
        $patients = User::where('role', UserRoles::PATIENT)->count();

        // ==============================
        // APPOINTMENTS
        // ==============================
        $appointmentsTotal     = Appointment::count();
        $appointmentsConfirmed = Appointment::where('status', 'confirmed')->count();
        $appointmentsPending   = Appointment::where('status', 'pending')->count();
        $appointmentsCanceled  = Appointment::where('status', 'canceled')->count();

        $appointmentsConfirmedPercent = $appointmentsTotal 
            ? round(($appointmentsConfirmed / $appointmentsTotal) * 100, 2) : 0;

        $appointmentsPendingPercent = $appointmentsTotal 
            ? round(($appointmentsPending / $appointmentsTotal) * 100, 2) : 0;

        $appointmentsCanceledPercent = $appointmentsTotal 
            ? round(($appointmentsCanceled / $appointmentsTotal) * 100, 2) : 0;

        // ==============================
        // INVOICES
        // ==============================
        $totalInvoices = Invoice::count();

        // مجموع المبالغ حسب الحالة
        $totalPaid   = Invoice::where('status', 'Paid')->sum('amount');
        $totalUnpaid = Invoice::where('status', 'Unpaid')->sum('amount');

        // إجمالي الإيرادات (Paid فقط)
        $totalRevenue = $totalPaid;

        // عدد الفواتير حسب الحالة
        $totalPaidCount   = Invoice::where('status', 'Paid')->count();
        $totalUnpaidCount = Invoice::where('status', 'Unpaid')->count();

        // ==============================
        // MONTHLY REVENUE (Current Year)
        // ==============================
        $monthlyRevenue = [];
        for ($month = 1; $month <= 12; $month++) {
            $monthlyRevenue[] = Invoice::whereYear('created_at', Carbon::now()->year)
                ->whereMonth('created_at', $month)
                ->where('status', 'Paid')
                ->sum('amount');
        }

        return view('dashboard', compact(
            'patients',
            'doctors',
            'appointmentsTotal',
            'appointmentsConfirmed',
            'appointmentsPending',
            'appointmentsCanceled',
            'appointmentsConfirmedPercent',
            'appointmentsPendingPercent',
            'appointmentsCanceledPercent',
            'totalInvoices',
            'totalRevenue',
            'totalPaid',
            'totalUnpaid',
            'totalPaidCount',
            'totalUnpaidCount',
            'monthlyRevenue'
        ));
    }
}