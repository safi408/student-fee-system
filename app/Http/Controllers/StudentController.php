<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class StudentController extends Controller
{
     // Show all students
    public function index()
    {
        $students = Student::all();
        return view('welcome', compact('students'));
    }

    // Show create form
    public function create()
    {
        return view('students.create');
    }

    // Store student
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'class' => 'required',
            'fee_amount' => 'required|numeric'
        ]);

        Student::create([
            'name' => $request->name,
            'class' => $request->class,
            'fee_amount' => $request->fee_amount,
            'payment_status' => 'unpaid'
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student Added Successfully');
    }

    // Cash Payment
    public function payCash($id)
    {
        $student = Student::findOrFail($id);

        $student->update([
            'payment_method' => 'cash',
            'payment_status' => 'paid'
        ]);

        return back()->with('success', 'Cash Payment Successful');
    }

    // Stripe Checkout
    public function checkout($id)
    {
        $student = Student::findOrFail($id);

        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = StripeSession::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Student Fee Payment',
                    ],
                    'unit_amount' => $student->fee_amount * 100, 
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('students.success', $student->id) . '?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('students.cancel', $student->id),
        ]);


    

        // Redirect user to Stripe Checkout
        return redirect($session->url);
    }

    // Success after Stripe payment
    public function success(Request $request, $id)
    {
        $sessionId = $request->query('session_id'); // get session_id from URL query

        if (!$sessionId) {
            return redirect()->route('students.index')
                ->with('error', 'No Stripe session ID found');
        }

        Stripe::setApiKey(env('STRIPE_SECRET'));

        try {
            // Retrieve the session using the session ID string
            $session = StripeSession::retrieve($sessionId);

            if ($session->payment_status === 'paid') {
                $student = Student::findOrFail($id);

                $student->update([
                    'payment_method' => 'stripe',
                    'payment_status' => 'paid',
                    'transaction_id' => $session->payment_intent
                ]);

                return redirect()->route('students.index')
                    ->with('success', 'Payment Successful');
            }

            return redirect()->route('students.index')
                ->with('error', 'Payment Not Completed');

        } catch (\Exception $e) {
            return redirect()->route('students.index')
                ->with('error', 'Stripe Error: ' . $e->getMessage());
        }
    }

    // Cancel Payment
    public function cancel($id)
    {
        return redirect()->route('students.index')
            ->with('error', 'Payment Cancelled');
    }


}
