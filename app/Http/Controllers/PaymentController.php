<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role;

        $paymentMethods = PaymentMethod::where('user_id', Auth::id())->get();
        $hasPaymentMethods = $paymentMethods->isNotEmpty();
        $view = match ($role) {
            'Flower' => 'flowers.side-bar.payment',
            'Caretaker' => 'caretaker.side-bar.payment',
            default => abort(403, 'Unauthorized action.'),
        };
        
        return view($view, compact('paymentMethods', 'hasPaymentMethods'));
    }
    public function store(Request $request)
    {
        $rules = [
            'payment_method' => 'required|string|max:50',
            'number' => 'required|string|max:20',
            'status' => 'required|in:Active,Inactive',
        ];

        $attributes = [
            'payment_method' => 'payment method',
            'status' => 'payment method status',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated();

        try {
            if ($validatedData['status'] === 'Active') {
                PaymentMethod::where('user_id', Auth::id())
                    ->where('payment_method', $validatedData['payment_method'])
                    ->update(['status' => 'Inactive']);
            }

            PaymentMethod::create([
                'payment_method' => $validatedData['payment_method'],
                'number' => $validatedData['number'],
                'status' => $validatedData['status'],
                'user_id' => Auth::id(),
            ]);

            $role = Auth::user()->role;

            if ($role === 'Flower') {
                return redirect()
                    ->route('flowershop.payment')
                    ->with('success', 'Payment method added successfully.');
            } elseif ($role === 'Caretaker') {
                return redirect()
                    ->route('caretaker.payment')
                    ->with('success', 'Payment method added successfully.');
            }

            return redirect()
                ->route('payment')
                ->with('success', 'Payment method added successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $rules = [
            'payment_method' => 'required|string|max:50',
            'number' => 'required|string|max:20',
            'status' => 'required|in:Active,Inactive',
        ];

        $attributes = [
            'payment_method' => 'payment method',
            'status' => 'payment method status',
        ];

        $validator = Validator::make($request->all(), $rules, [], $attributes);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $validatedData = $validator->validated(); // Assign validated data

        try {
            if ($validatedData['status'] === 'Active') {
                PaymentMethod::where('user_id', Auth::id())
                    ->where('payment_method', $validatedData['payment_method'])
                    ->where('id', '!=', $paymentMethod->id)
                    ->update(['status' => 'Inactive']);
            }

            $paymentMethod->update([
                'payment_method' => $validatedData['payment_method'],
                'number' => $validatedData['number'],
                'status' => $validatedData['status'],
            ]);

            $role = Auth::user()->role;

            if ($role === 'Flower') {
                return redirect()
                    ->route('flowershop.payment')
                    ->with('success', 'Payment method updated successfully.');
            } elseif ($role === 'Caretaker') {
                return redirect()
                    ->route('caretaker.payment')
                    ->with('success', 'Payment method updated successfully.');
            }

            return redirect()
                ->route('payment')
                ->with('success', 'Payment method updated successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
    public function destroy(PaymentMethod $paymentMethod)
    {
        try {
            $paymentMethod->delete();

            $role = Auth::user()->role;

            if ($role === 'Flower') {
                return redirect()
                    ->route('flowershop.payment')
                    ->with('success', 'Payment method deleted successfully.');
            } elseif ($role === 'Caretaker') {
                return redirect()
                    ->route('caretaker.payment')
                    ->with('success', 'Payment method deleted successfully.');
            }

            return redirect()
                ->route('payment')
                ->with('success', 'Payment method deleted successfully.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('exception_error', 'Something went wrong. Please try again or contact support.');
        }
    }
}
