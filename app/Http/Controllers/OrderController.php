<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use App\Models\order;
use Illuminate\Http\Request;
use App\Models\CompleteOrder;
use App\Models\CancelledOrder;

class OrderController extends Controller
{
    public function indexFlower(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $flowerShopUserId = auth()->id();

        $query = order::with(['user', 'flower'])->whereHas('flower', function ($q) use ($flowerShopUserId) {
            $q->where('user_id', $flowerShopUserId);
        });

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', '%' . $search . '%')->orWhereHas('user', function ($q2) use ($search) {
                    $q2->where('username', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $query->orderBy('created_at', 'desc');

        if ($request->ajax()) {
            $orders = $query->get();

            $ordersData = [];
            foreach ($orders as $order) {
                $ordersData[] = [
                    'id' => $order->id ?? '--',
                    'user' => [
                        'username' => $order->user->username ?? 'N/A',
                    ],
                    'flower' => [
                        'name' => $order->flower->name ?? 'N/A',
                    ],
                    'quantity' => $order->quantity,
                    'created_at_formatted' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : 'N/A',
                    'status_formatted' => ucfirst($order->status) ?? '--',
                ];
            }

            return response()->json($ordersData);
        }

        $orders = $query->paginate(10);

        return view('flowers.side-bar.order', compact('orders'));
    }

    public function showFlower($id)
    {
        $order = Order::with(['user', 'flower', 'payment', 'deceased'])->findOrFail($id);

        $completedOrder = CompleteOrder::where('order_id', $id)->first();
        $cancelledOrder = CancelledOrder::where('order_id', $id)->first();

        $paymentImageUrl = $order->payment && $order->payment->image
        ? Storage::url($order->payment->image)
        : null;

        $flowerImageUrl = $completedOrder && $completedOrder->flower_image
            ? Storage::url($completedOrder->flower_image)
            : null;

        $deliveryProofUrl = $completedOrder && $completedOrder->delivery_image
            ? Storage::url($completedOrder->delivery_image)
            : null;

        $refundProofUrl = $cancelledOrder && $cancelledOrder->refund_image
            ? Storage::url($cancelledOrder->refund_image)
            : null;

        return response()->json([
            'id' => $order->id,
            'user' => [
                'username' => $order->user->username ?? 'N/A',
            ],
            'flower' => [
                'name' => $order->flower->name ?? 'N/A',
            ],
            'quantity' => $order->quantity,
            'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : 'N/A',
            'status' => strtolower($order->status),  // Ensure status is lowercase
            'total_fee' => $order->total_fee,
            'delivery_fee' => $order->delivery_fee,
            'payment' => [
                'sender_name' => $order->payment->sender_name ?? 'N/A',
                'sender_num' => $order->payment->sender_num ?? 'N/A',
                'payment_method' => $order->payment->payment_method ?? 'N/A',
                'transaction_rn' => $order->payment->transaction_rn ?? 'N/A',
                'amount' => $order->payment->amount ?? 'N/A',
                'image' => $order->payment->image ?? null,
            ],
            'deceased' => [
                'first_dname' => $order->deceased->first_dname ?? 'N/A',
                'middle_dname' => $order->deceased->middle_dname ?? 'N/A',
                'last_dname' => $order->deceased->last_dname ?? 'N/A',
                'birth_date' => $order->deceased->birth_date ?? 'N/A',
                'death_date' => $order->deceased->death_date ?? 'N/A',
                'location' => $order->deceased->location ?? 'N/A',
            ],
            'completedOrder' => $completedOrder ? [
                'flower_image_url' => $flowerImageUrl,
                'delivery_proof_url' => $deliveryProofUrl,
            ] : null,
            'cancelledOrder' => $cancelledOrder ? [
                'reason' => $cancelledOrder->reasons,
                'refund_proof_url' => $refundProofUrl,
                'reference_number' => $cancelledOrder->transaction_rn ?? null,
                'date' => $cancelledOrder->created_at->format('Y-m-d H:i'),
            ] : null,
        ]);
    }

    public function indexTomb(Request $request)
    {
        $status = $request->input('status');
        $search = $request->input('search');

        $caretakerId = auth()->id();

        $query = order::with(['user', 'tomb'])->whereHas('tomb', function ($q) use ($caretakerId) {
            $q->where('user_id', $caretakerId);
        });

        if ($status) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', '%' . $search . '%')->orWhereHas('user', function ($q2) use ($search) {
                    $q2->where('username', 'LIKE', '%' . $search . '%');
                });
            });
        }

        $query->orderBy('created_at', 'desc');

        if ($request->ajax()) {
            $orders = $query->get();

            $ordersData = [];
            foreach ($orders as $order) {
                $ordersData[] = [
                    'id' => $order->id ?? '--',
                    'user' => [
                        'username' => $order->user->username ?? 'N/A',
                    ],
                    'tomb' => [
                        'type' => $order->tomb->type ?? 'N/A',
                    ],
                    'created_at_formatted' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : 'N/A',
                    'status_formatted' => ucfirst($order->status) ?? '--',
                ];
            }

            return response()->json($ordersData);
        }

        $orders = $query->paginate(10);

        return view('caretaker.side-bar.order', compact('orders'));
    }

    public function showTomb($id)
    {
        $order = order::with(['user', 'tomb', 'payment', 'deceased'])->findOrFail($id);
        $completedOrder = CompleteOrder::where('order_id', $id)->first();
        $cancelledOrder = CancelledOrder::where('order_id', $id)->first();

        $paymentImageUrl = $order->payment && $order->payment->image
        ? Storage::url($order->payment->image)
        : null;

        $flowerImageUrl = $completedOrder && $completedOrder->flower_image
            ? Storage::url($completedOrder->flower_image)
            : null;

        $deliveryProofUrl = $completedOrder && $completedOrder->delivery_image
            ? Storage::url($completedOrder->delivery_image)
            : null;

        $refundProofUrl = $cancelledOrder && $cancelledOrder->refund_image
            ? Storage::url($cancelledOrder->refund_image)
            : null;

        return response()->json([
            'id' => $order->id,
            'user' => [
                'username' => $order->user->username ?? 'N/A',
            ],
            'tomb' => [
                'type' => $order->tomb->type ?? 'N/A',
            ],
            'created_at' => $order->created_at ? $order->created_at->format('Y-m-d H:i') : 'N/A',
            'status' => strtolower($order->status), 
            'total_fee' => $order->total_fee,
            'payment' => [
                'sender_name' => $order->payment->sender_name ?? 'N/A',
                'sender_num' => $order->payment->sender_num ?? 'N/A',
                'payment_method' => $order->payment->payment_method ?? 'N/A',
                'transaction_rn' => $order->payment->transaction_rn ?? 'N/A',
                'amount' => $order->payment->amount ?? 'N/A',
                'image' => $order->payment->image ?? null,
            ],
            'deceased' => [
                'first_dname' => $order->deceased->first_dname ?? 'N/A',
                'middle_dname' => $order->deceased->middle_dname ?? 'N/A',
                'last_dname' => $order->deceased->last_dname ?? 'N/A',
                'birth_date' => $order->deceased->birth_date ?? 'N/A',
                'death_date' => $order->deceased->death_date ?? 'N/A',
                'location' => $order->deceased->location ?? 'N/A',
            ],
            'completedOrder' => $completedOrder ? [
                'flower_image_url' => $flowerImageUrl,
                'delivery_proof_url' => $deliveryProofUrl,
            ] : null,
            'cancelledOrder' => $cancelledOrder ? [
                'reason' => $cancelledOrder->reasons,
                'refund_proof_url' => $refundProofUrl,
                'reference_number' => $cancelledOrder->transaction_rn ?? null,
                'date' => $cancelledOrder->created_at->format('Y-m-d H:i'),
            ] : null,
        ]);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
    
        // Validation rules
        $request->validate([
            'status' => 'required|in:accepted,cancelled',
            'flower_image' => 'required_if:status,accepted|image|mimes:jpeg,png,jpg,gif|max:2048',
            'delivery_proof' => 'required_if:status,accepted|image|mimes:jpeg,png,jpg,gif|max:2048',
            'reasons' => 'required_if:status,cancelled',
            'reference_number' => 'required_if:reasons,"customer request","payment issue","out of stock"|max:255',
            'refund_proof' => 'required_if:reasons,"customer request","payment issue","out of stock"|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        // Check existing completion or cancellation record
        $existingComplete = CompleteOrder::where('order_id', $order->id)->exists();
        $existingCancelled = CancelledOrder::where('order_id', $order->id)->exists();
    
        $status = $request->input('status');
    
        if ($status === 'accepted' && $existingCancelled) {
            return response()->json([
                'error' => 'This order has already been cancelled and cannot be marked as completed.'
            ], 400); 
        }
        
        if ($status === 'cancelled' && $existingComplete) {
            return response()->json([
                'error' => 'This order has already been completed and cannot be marked as cancelled.'
            ], 400); 
        }
        
        
        $flowerImagePath = $deliveryProofPath = $refundProofPath = null;
    
        if ($status === 'accepted') {
            $order->status = 'Completed';
    
            if ($request->hasFile('flower_image') && $request->file('flower_image')->isValid()) {
                $flowerImagePath = $request->file('flower_image')->store('images/order', 'public');
            }
    
            if ($request->hasFile('delivery_proof') && $request->file('delivery_proof')->isValid()) {
                $deliveryProofPath = $request->file('delivery_proof')->store('images/order', 'public');
            }
    
            $order->save();
    
            // Update if record exists, otherwise create a new one
            CompleteOrder::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'flower_image' => $flowerImagePath,
                    'delivery_image' => $deliveryProofPath,
                ]
            );
        } elseif ($status === 'cancelled') {
            $order->status = 'Cancelled';
    
            if ($request->input('reasons') !== 'payment not received') {
                $request->reference_number = $request->input('reference_number');
    
                if ($request->hasFile('refund_proof') && $request->file('refund_proof')->isValid()) {
                    $refundProofPath = $request->file('refund_proof')->store('images/order', 'public');
                }
            }
    
            $order->save();
    
            // Update if record exists, otherwise create a new one
            CancelledOrder::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'reasons' => $request->input('reasons'),
                    'transaction_rn' => $request->reference_number ?? null,
                    'refund_image' => $refundProofPath,
                ]
            );
        }
    
        session()->flash('success', 'Order action processed successfully.');
        return response()->json(['success' => true]);
    }    
}