<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stats()
    {
        // Sample data, replace with actual queries as needed
        $totalUsers = User::count();
        $pendingAccounts = User::where('status', 'PENDING')->count();
        $admins = User::where('role', 'super admin')->count();
        $students = User::where('role', 'Student')->count();
        $lecturers = User::where('role', 'Lecturer')->count();
        $active = User::where('status', 'ACTIVE')->count();
        $inactive = User::where('status', 'INACTIVE')->count();
        $suspended = User::where('status', 'SUSPENDED')->count();
        $rejected = User::where('status', 'REJECTED')->count();

        // Dummy user growth data
        $userGrowth = [
            ['month' => 'Jan', 'count' => 20],
            ['month' => 'Feb', 'count' => 30],
            ['month' => 'Mar', 'count' => 50],
            ['month' => 'Apr', 'count' => 70],
            ['month' => 'May', 'count' => 100],
        ];

        return response()->json([
            'total_users' => $totalUsers,
            'pending_accounts' => $pendingAccounts,
            'admins' => $admins,
            'students' => $students,
            'lecturers' => $lecturers,
            'active' => $active,
            'inactive' => $inactive,
            'suspended' => $suspended,
            'rejected' => $rejected,
            'user_growth' => $userGrowth,
        ]);
    }

    public function activity()
    {
        // Dummy activity data
        $activity = [
            ['time' => '10:00 AM', 'text' => 'User John registered.'],
            ['time' => '10:05 AM', 'text' => 'Admin updated profile.'],
            ['time' => '10:10 AM', 'text' => 'Lecturer created a course.'],
        ];
        return response()->json($activity);
    }

    public function notifications()
    {
        // Dummy notifications data
        $notifications = [
            ['time' => '11:00 AM', 'text' => '5 accounts pending approval.'],
            ['time' => '11:10 AM', 'text' => 'System maintenance scheduled.'],
        ];
        return response()->json($notifications);
    }
}
