<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        return view('users.index', [
            'customers' => Customer::query()->latest()->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $customer = Customer::create($this->validatedData($request));

        return response()->json([
            'message' => 'Customer added successfully.',
            'customer' => $customer,
        ], 201);
    }

    public function update(Request $request, Customer $customer): JsonResponse
    {
        $customer->update($this->validatedData($request));

        return response()->json([
            'message' => 'Customer updated successfully.',
            'customer' => $customer->fresh(),
        ]);
    }

    public function destroy(Customer $customer): JsonResponse
    {
        $customer->delete();

        return response()->json([
            'message' => 'Customer deleted successfully.',
        ]);
    }

    /** @return array<string, string> */
    private function validatedData(Request $request): array
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100', 'regex:/^\p{L}+(?:[ -]\p{L}+)*$/u'],
            'last_name' => ['required', 'string', 'max:100', 'regex:/^\p{L}+(?:[ -]\p{L}+)*$/u'],
            'phone_number' => ['required', 'string', 'regex:/^(?:\+63\s?)?9\d{2}\s?\d{3}\s?\d{4}$/'],
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        $digits = (string) preg_replace('/\D+/', '', $validated['phone_number']);

        if (str_starts_with($digits, '63')) {
            $digits = substr($digits, 2);
        }

        $validated['phone_number'] = sprintf(
            '+63 %s %s %s',
            substr($digits, 0, 3),
            substr($digits, 3, 3),
            substr($digits, 6, 4),
        );

        return $validated;
    }
}
