<?php

namespace App\Http\Controllers\Ecommerce;

use App\Models\Invoice;
use Illuminate\Http\Request;
use App\Models\Ecommerce\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Models\Ecommerce\ProductOrder;

class ProductOrderController extends Controller
{
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            // Validate order data
            $validated = $request->validate([
                'phone' => 'required|string|max:20',
                'email' => 'required|email|max:100',
                'total_price' => 'required|numeric',
                'product_id' => 'required|exists:products,id',
                'billing_address' => 'required|string',
                'comment' => 'nullable|string',
                'name' => (!auth('customer')->check() && !auth('investor')->check()) ? 'required|string|max:255' : 'nullable',
                'password' => (!auth('customer')->check() && !auth('investor')->check()) ? 'required|string|min:8' : 'nullable',
            ]);

            $customerId = null;

            // Create customer account if not logged in
            if (!auth('customer')->check() && !auth('investor')->check()) {
                // Validate customer registration data
                $customerValidated = $request->validate([
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|max:255|unique:customers',
                    'phone' => 'required|string|max:20|unique:customers',
                    'password' => 'required|string|min:8',
                ], [
                    'email.unique' => 'This email is already registered',
                    'phone.unique' => 'This phone number is already registered',
                ]);

                $latestId = Customer::max('id') ?? 0;
                $customerCode = $latestId + 1;

                $customer = Customer::create([
                    'name' => $customerValidated['name'],
                    'customer_code' => $customerCode,
                    'email' => $customerValidated['email'],
                    'phone' => $customerValidated['phone'],
                    'address' => $validated['billing_address'],
                    'password' => Hash::make($customerValidated['password']),
                    'status' => true,
                ]);

                $customerId = $customer->id;

                // Optionally log in the customer immediately
                auth('customer')->attempt([
                    'email' => $customerValidated['email'],
                    'password' => $customerValidated['password']
                ]);
            } else {
                // Use logged in customer's ID if available
                $customerId = auth('customer')->check() ? auth('customer')->id() : null;
            }

            $orderData = [
                'customer_id' => $customerId,
                'product_id' => $request->product_id,
                'investor_id' => auth('investor')->check() ? auth('investor')->id() : null,
                'order_completed_at' => now(),
                'comment' => $request->comment ?? null,
                'delivery_address' => $validated['billing_address'],
                'contact_no' => $validated['phone'],
                'email' => $validated['email'],
                'total_order_price' => $validated['total_price'],
                'total_payable' => $validated['total_price'],
                'order_status' => 2,
                'payment_type' => 1,
            ];

            $order = ProductOrder::create($orderData);

            $invoice = Invoice::create([
                'product_order_id' => $order->id,
                'invoice_no' => (Invoice::max('invoice_no') ?? 0) + 1,
                'amount' => $order->total_order_price,
                'type' => 9
            ]);

            $order->update([
                'invoice_no' => $invoice->invoice_no
            ]);

            DB::commit();

            return redirect()->route('checkout.thank-you')
            ->with([
                'order_number' => $order->invoice_no,
                'order_total' => $order->total_order_price,
                'order_completed_at' => $order->order_completed_at,
                'success' => 'Your order has been placed successfully!'
            ]);


        } catch (\Illuminate\Validation\ValidationException $e) {
            DB::rollBack();
            throw $e; // This will redirect back with errors
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Order could not be placed. Please try again.')
                ->withInput();
        }
    }
}
