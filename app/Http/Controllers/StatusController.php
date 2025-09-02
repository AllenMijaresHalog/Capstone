<?php

namespace App\Http\Controllers;

use App\Models\Rent;
use App\Models\order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StatusController extends Controller
{
    public function indexFlower(Request $request)
{
    $user = Auth::user();

    $query = order::with([
        'flower',
        'deceased',
        'payment',
        'complete',
        'cancel'
    ])
    ->where('user_id', $user->id)
    ->whereNotNull('flower_id') // Only include orders with a flower
    ->orderBy('created_at', 'desc');

    // Optional: Apply status filter if given
    if ($request->filled('status') && $request->status !== 'all') {
        $status = ucfirst(strtolower($request->status));
        if (in_array($status, ['Pending', 'Completed', 'Cancelled'])) {
            $query->where('status', $status);
        }
    }

    $orders = $query->get();
    if ($request->ajax()) {
        $ordersData = [];
        foreach ($orders as $order) {
            // Skip the order if tomb_id exists (no tomb orders should show in indexFlower)
            if ($order->tomb_id) {
                continue;
            }

            $orderData = [
                'id' => $order->id,
                'status' => ucfirst($order->status),
                'created_at' => $order->created_at->format('F j, Y'),
                'status_lower' => strtolower($order->status),
                'updated_at' => $order->updated_at->toDateTimeString(),
                'quantity' => $order->quantity,
                'delivery_fee' => $order->delivery_fee,
                'total_fee' => $order->total_fee,
                'flower' => [
                    'name' => $order->flower->name ?? 'N/A',
                    'price' => $order->flower->price ?? 0,
                ],
                'deceased' => [
                    'DName' => $order->deceased->DName ?? 'N/A',
                    'BirthDate' => $order->deceased->BirthDate ?? 'N/A',
                    'DeathDate' => $order->deceased->DeathDate ?? 'N/A',
                    'Location' => $order->deceased->Location ?? 'N/A',
                ],
                'complete' => [
                    'flower_image' => $order->complete->flower_image ?? null,
                    'delivery_image' => $order->complete->delivery_image ?? null,
                ],
                'cancel' => [
                    'refund_image' => $order->cancel->refund_image ?? null,
                    'reasons' => $order->cancel->reasons ?? null,
                ],
            ];

            $ordersData[] = $orderData;
        }
        return response()->json(['orders' => $ordersData]);
    }
    // Initialize rents and unread notifications
    $rents = collect();
    $unreadNotifications = 0;

    // Retrieve rents connected to the user with their deceased details if the user is logged in
    if (Auth::check()) {
        $rents = Rent::whereHas('deceased', function ($query) {
            $query->where('user_id', Auth::id());
        })
            ->with('deceased')
            ->whereIn('notif', ['2', '1'])
            ->get();

        $unreadNotifications = $rents->where('notif', '2')->count();
    }
    return view('customer.header.flower-order', compact('orders', 'rents', 'unreadNotifications'));
}
public function indexTomb(Request $request)
{
    $user = Auth::user();

    $query = order::with([
        'tomb',
        'deceased',
        'payment',
        'complete',
        'cancel'
    ])
    ->where('user_id', $user->id)
    ->whereNotNull('tomb_id') // Only include orders with a tomb
    ->orderBy('created_at', 'desc');

    // Optional: Apply status filter if given
    if ($request->filled('status') && $request->status !== 'all') {
        $status = ucfirst(strtolower($request->status));
        if (in_array($status, ['Pending', 'Completed', 'Cancelled'])) {
            $query->where('status', $status);
        }
    }

    $orders = $query->get();
    if ($request->ajax()) {
        $ordersData = [];
        foreach ($orders as $order) {
            // Skip the order if flower_id exists (no flower orders should show in indexTomb)
            if ($order->flower_id) {
                continue;
            }

            $orderData = [
                'id' => $order->id,
                'status' => ucfirst($order->status),
                'created_at' => $order->created_at->format('F j, Y'),
                'status_lower' => strtolower($order->status),
                'updated_at' => $order->updated_at->toDateTimeString(),
                'total_fee' => $order->total_fee,
                'tomb' => [
                    'name' => $order->tomb->type ?? 'N/A',
                ],
                'deceased' => [
                    'DName' => $order->deceased->DName ?? 'N/A',
                    'BirthDate' => $order->deceased->BirthDate ?? 'N/A',
                    'DeathDate' => $order->deceased->DeathDate ?? 'N/A',
                    'Location' => $order->deceased->Location ?? 'N/A',
                ],
                'complete' => [
                    'flower_image' => $order->complete->flower_image ?? null,
                    'delivery_image' => $order->complete->delivery_image ?? null,
                ],
                'cancel' => [
                    'refund_image' => $order->cancel->refund_image ?? null,
                    'reasons' => $order->cancel->reasons ?? null,
                ],
            ];

            $ordersData[] = $orderData;
        }
        return response()->json(['orders' => $ordersData]);
    }
    // Initialize rents and unread notifications
    $rents = collect();
    $unreadNotifications = 0;

    // Retrieve rents connected to the user with their deceased details if the user is logged in
    if (Auth::check()) {
        $rents = Rent::whereHas('deceased', function ($query) {
            $query->where('user_id', Auth::id());
        })
            ->with('deceased')
            ->whereIn('notif', ['2', '1'])
            ->get();

        $unreadNotifications = $rents->where('notif', '2')->count();
    }
    return view('customer.header.tomb-order', compact('orders', 'rents', 'unreadNotifications'));
}

}