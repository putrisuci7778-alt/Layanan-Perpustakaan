<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $notifications = [];

        // ================= ADMIN =================
        if ($user->role == 'admin') {

            $notifications = [
                [
                    'title' => 'Peminjaman Baru',
                    'message' => 'Ada peminjaman buku baru',
                    'time' => '2 menit lalu',
                    'status' => 'unread'
                ],
                [
                    'title' => 'Pengembalian Buku',
                    'message' => 'Buku telah dikembalikan',
                    'time' => '1 jam lalu',
                    'status' => 'read'
                ],
            ];
        }

        // ================= KEPALA =================
        elseif ($user->role == 'kepala') {

            $notifications = [
                [
                    'title' => 'Laporan Baru',
                    'message' => 'Admin mengajukan laporan baru',
                    'time' => '5 menit lalu',
                    'status' => 'unread'
                ],
            ];
        }

        // ================= PEMINJAM =================
        elseif ($user->role == 'peminjam') {

            $notifications = [
                [
                    'title' => 'Batas Pengembalian',
                    'message' => 'Segera kembalikan buku sebelum terlambat',
                    'time' => '1 hari lalu',
                    'status' => 'unread'
                ],
            ];
        }

        // Hitung notif unread
        $unreadCount = collect($notifications)
            ->where('status', 'unread')
            ->count();

        return view('notification.index', compact('notifications', 'unreadCount'));
    }
}

// namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
// use Illuminate\Http\Request;

// class NotificationController extends Controller
// {
//     public function index()
// {
//     // Contoh mengambil notifikasi terbaru (bisa dari tabel khusus notifikasi)
//     // Untuk sementara, kita pakai data dummy dulu ya biar kamu bisa lihat tampilannya
//     $notifications = [
//         ['title' => 'Peminjaman Baru', 'message' => 'Siswa Andi meminjam buku Laskar Pelangi', 'time' => '2 jam yang lalu', 'status' => 'unread'],
//         ['title' => 'Denda Terlambat', 'message' => 'Siswa Budi belum membayar denda Rp 5.000', 'time' => '1 hari yang lalu', 'status' => 'read'],
//         ['title' => 'Stok Buku', 'message' => 'Buku "Matematika VII" tersisa 1 eksemplar', 'time' => '3 hari yang lalu', 'status' => 'read'],
//     ];

//     return view('admin.notification.index', compact('notifications'));
// }
// }
