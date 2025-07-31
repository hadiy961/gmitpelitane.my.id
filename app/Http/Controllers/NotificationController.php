<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $filter = $request->get('filter', 'all'); // all, unread, read

        // Get base query
        $query = $user->notifications();

        // Apply filter
        switch ($filter) {
            case 'unread':
                $query->whereNull('read_at');
                break;
            case 'read':
                $query->whereNotNull('read_at');
                break;
            default:
                // 'all' - no additional filter
                break;
        }

        $notifications = $query->paginate(20)->appends(['filter' => $filter]);

        // Get statistics for tabs
        $totalCount = $user->notifications()->count();
        $unreadCount = $user->unreadNotifications()->count();
        $readCount = $totalCount - $unreadCount;

        $stats = [
            'total' => $totalCount,
            'unread' => $unreadCount,
            'read' => $readCount
        ];

        // Tentukan view berdasarkan role
        if ($user->hasRole('admin')) {
            return view('dashboard.notifications.index');
        } else {
            return view('publik.notifications.index', compact('notifications', 'stats', 'filter'));
        }
    }

    public function markAsRead($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notifikasi telah ditandai sebagai dibaca.');
    }

    public function markAllAsRead()
    {
        Auth::user()->unreadNotifications->markAsRead();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Semua notifikasi telah ditandai sebagai dibaca.');
    }

    public function getUnreadCount()
    {
        return response()->json([
            'count' => Auth::user()->unreadNotifications->count()
        ]);
    }

    public function getRecent()
    {
        $notifications = Auth::user()->unreadNotifications()
            ->limit(5)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->data['message'] ?? '',
                    'url' => $notification->data['url'] ?? '#',
                    'created_at' => $notification->created_at->diffForHumans(),
                    'type' => $notification->data['type'] ?? 'info'
                ];
            });

        return response()->json($notifications);
    }

    public function markAsUnread($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->update(['read_at' => null]);

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notifikasi telah ditandai sebagai belum dibaca.');
    }

    public function destroy($id)
    {
        $notification = Auth::user()->notifications()->findOrFail($id);
        $notification->delete();

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    public function data(Request $request)
    {
        $user = Auth::user();

        // Get query parameters
        $draw = $request->get('draw', 1);
        $start = $request->get('start', 0);
        $length = $request->get('length', 25);
        $searchData = $request->get('search', []);
        $search = isset($searchData['value']) ? $searchData['value'] : '';
        $order = $request->get('order', []);

        // Base query with user join
        $query = $user->notifications()
                      ->leftJoin('users as target_user', 'notifications.notifiable_id', '=', 'target_user.id');

        // Apply search
        if (!empty($search)) {
            $query->where(function($q) use ($search) {
                $q->where('data->subject', 'like', "%{$search}%")
                  ->orWhere('data->message', 'like', "%{$search}%")
                  ->orWhere('data->nama', 'like', "%{$search}%")
                  ->orWhere('target_user.name', 'like', "%{$search}%");
            });
        }

        // Apply status filter from column search
        $columns = $request->get('columns', []);
        $statusFilter = '';
        if (!empty($columns) && isset($columns[0]['search']['value'])) {
            $statusFilter = $columns[0]['search']['value'];
        }

        if (!empty($statusFilter)) {
            if ($statusFilter === 'Belum Dibaca') {
                $query->whereNull('read_at');
            } elseif ($statusFilter === 'Sudah Dibaca') {
                $query->whereNotNull('read_at');
            }
        }

        // Get total count
        $totalRecords = $user->notifications()->count();
        $filteredRecords = $user->notifications()
                                ->leftJoin('users as target_user', 'notifications.notifiable_id', '=', 'target_user.id');
        
        // Apply same search and filter to count query
        if (!empty($search)) {
            $filteredRecords->where(function($q) use ($search) {
                $q->where('data->subject', 'like', "%{$search}%")
                  ->orWhere('data->message', 'like', "%{$search}%")
                  ->orWhere('data->nama', 'like', "%{$search}%")
                  ->orWhere('target_user.name', 'like', "%{$search}%");
            });
        }

        if (!empty($statusFilter)) {
            if ($statusFilter === 'Belum Dibaca') {
                $filteredRecords->whereNull('notifications.read_at');
            } elseif ($statusFilter === 'Sudah Dibaca') {
                $filteredRecords->whereNotNull('notifications.read_at');
            }
        }
        
        $filteredRecords = $filteredRecords->count();

        // Apply ordering
        if (!empty($order)) {
            $orderColumn = $order[0]['column'] ?? 5; // default to created_at
            $orderDir = $order[0]['dir'] ?? 'desc';

            $columns = ['read_at', 'type', 'subject', 'message', 'user_name', 'created_at', 'actions'];
            if ($orderColumn == 5) { // created_at column
                $query->orderBy('created_at', $orderDir);
            }
        } else {
            $query->orderBy('created_at', 'desc');
        }

        // Apply pagination and select fields
        $notifications = $query->select('notifications.*', 'target_user.name as target_user_name', 'target_user.email as target_user_email')
                              ->skip($start)
                              ->take($length)
                              ->get();

        // Format data
        $data = $notifications->map(function($notification) {
            // Determine user name from different sources
            $userName = '';
            if ($notification->target_user_name) {
                $userName = $notification->target_user_name;
            } elseif (isset($notification->data['nama'])) {
                $userName = $notification->data['nama'];
            } elseif (isset($notification->data['user_name'])) {
                $userName = $notification->data['user_name'];
            }

            // Determine subject and message
            $subject = $notification->data['subject'] ?? $notification->data['title'] ?? '';
            $message = $notification->data['message'] ?? '';
            
            // If no subject, use first part of message
            if (empty($subject) && !empty($message)) {
                $subject = substr($message, 0, 50) . (strlen($message) > 50 ? '...' : '');
            }

            // Generate action URL
            $actionUrl = null;
            if (isset($notification->data['url'])) {
                $actionUrl = $notification->data['url'];
                // Fix relative URLs
                if (!str_starts_with($actionUrl, 'http')) {
                    $actionUrl = url($actionUrl);
                }
            }

            return [
                'id' => $notification->id,
                'read_at' => $notification->read_at,
                'type' => $notification->data['type'] ?? 'general',
                'subject' => $subject,
                'message' => $message,
                'user_name' => $userName,
                'user_email' => $notification->target_user_email,
                'action_url' => $actionUrl,
                'created_at' => $notification->created_at->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'draw' => intval($draw),
            'recordsTotal' => $totalRecords,
            'recordsFiltered' => $filteredRecords,
            'data' => $data
        ]);
    }
}
