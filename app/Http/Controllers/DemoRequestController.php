<?php

namespace App\Http\Controllers;

use App\Models\DemoRequest;
use Illuminate\Http\Request;

class DemoRequestController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot
        if ($request->filled('website')) {
            return response()->json([
                'status'  => true,
                'message' => 'Thank you! Your free demo request has been received. We will contact you shortly.',
            ], 201);
        }
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => [
                'required',
                'regex:/^(?:\+92|92|0)?3\d{9}$/',
            ],
            'business_name' => 'nullable|string|max:255',
        ], [
            'phone.regex' => 'Please enter a valid Pakistani mobile number.',
        ]);

        // Normalize phone to a consistent format (03XXXXXXXXX)
        $phone = $this->normalizePhone($validated['phone']);

        // Check if this phone already requested a demo (efficient query)
        if (DemoRequest::where('phone', $phone)->exists()) {
            return response()->json([
                'status'  => false,
                'message' => 'This phone number is already registered for a demo. Our team will contact you soon.',
            ], 409); // Frontend shows amber “Already Registered” modal
        }

        DemoRequest::create([
            'name'          => $validated['name'],
            'phone'         => $phone,
            'business_name' => $validated['business_name'] ?? null,
            'ip_address'    => $request->ip(),
            'user_agent'    => $request->userAgent(),
        ]);

        return response()->json([
            'status'  => true,
            'message' => 'Thank you! Your free demo request has been received. We will contact you shortly.',
        ], 201); // Frontend shows green success modal
    }

    /**
     * Normalize Pakistani mobile numbers to 03XXXXXXXXX format
     */
    private function normalizePhone(string $phone): string
    {
        // Keep only digits
        $phone = preg_replace('/\D/', '', $phone);

        // Convert +92 / 92 → 0
        if (str_starts_with($phone, '92') && strlen($phone) === 12) {
            $phone = '0' . substr($phone, 2);
        }

        // Safety: ensure it starts with 03 and has 11 digits
        if (strlen($phone) === 10 && str_starts_with($phone, '3')) {
            $phone = '0' . $phone;
        }

        return $phone;
    }
}