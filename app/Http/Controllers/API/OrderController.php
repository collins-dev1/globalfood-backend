<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    // GET ALL USER ORDERS
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with('items')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    // CREATE NEW ORDER
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer.firstName' => 'required|string',
            'customer.lastName' => 'required|string',
            'customer.email' => 'required|email',
            'customer.phone' => 'required|string',
            'shipping.address' => 'required|string',
            'shipping.city' => 'required|string',
            'shipping.state' => 'required|string',
            'shipping.zipCode' => 'required|string',
            'shipping.country' => 'required|string',
            'payment.method' => 'required|string',
            'payment.subtotal' => 'required|numeric',
            'payment.shipping' => 'required|numeric',
            'payment.tax' => 'required|numeric',
            'payment.total' => 'required|numeric',
            'items' => 'required|array|min:1',
            'items.*.name' => 'required|string',
            'items.*.price' => 'required|numeric',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            $orderNumber = 'GF' . date('Y') . str_pad(rand(1, 999999), 6, '0', STR_PAD_LEFT);

            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => $orderNumber,
                'first_name' => $request->customer['firstName'],
                'last_name' => $request->customer['lastName'],
                'email' => $request->customer['email'],
                'phone' => $request->customer['phone'],
                'address' => $request->shipping['address'],
                'city' => $request->shipping['city'],
                'state' => $request->shipping['state'],
                'zip_code' => $request->shipping['zipCode'],
                'country' => $request->shipping['country'],
                'subtotal' => $request->payment['subtotal'],
                'shipping' => $request->payment['shipping'],
                'tax' => $request->payment['tax'],
                'discount' => $request->payment['discount'] ?? 0,
                'total' => $request->payment['total'],
                'payment_method' => $request->payment['method'],
                'notes' => $request->notes ?? null,
                'status' => 'pending'
            ]);

            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_name' => $item['name'],
                    'product_icon' => $item['icon'] ?? null,
                    'product_price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity']
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Order placed successfully',
                'order_number' => $order->order_number,
                'order_id' => $order->id
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create order: ' . $e->getMessage()
            ], 500);
        }
    }

    // GET SINGLE ORDER
    public function show(Request $request, $orderNumber)
    {
        $order = Order::with('items')
            ->where('order_number', $orderNumber)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }
}
