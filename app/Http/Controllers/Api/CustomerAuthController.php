<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use App\Models\CustomerStory;
use App\Models\Review;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class CustomerAuthController extends Controller
{
    public function checkUser(Request $request)
    {
        $phone = $request->phone;
        if (empty($phone)) {
            return response()->json([
                'status' => false,
                'message' => 'Phone number is required'
            ], 400);
        }

        $customer = Customer::where('phone', $phone)->first();

        if ($customer && !empty($customer->name)) {
            return response()->json([
                'status' => true,
                'exists' => true,
                'name' => $customer->name,
                'type' => 'existing_user'
            ]);
        }

        return response()->json([
            'status' => true,
            'exists' => false,
            'name' => '',
            'type' => 'new_user'
        ]);
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'nullable|string|email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
        $phone = $request->user()->phone;

        $customer = Customer::updateOrCreate(['phone' => $phone], [
            'name' => $request->name,
            'email' => $request->email ?? '',
            'address' => $request->address ?? '',
            'password' => '',
            'status' => 'active',
        ]);

        return response()->json([
            'message' => 'Profile Updated successful',
            'customer' => $customer,
        ], 201);
    }

    public function login(Request $request)
    {
        $phone = $request->phone;
        $name = trim($request->name ?? '');
        $email = trim($request->email ?? '');
        $address = trim($request->address ?? '');

        $customer = Customer::where('phone', $phone)->first();
        $type = 'existing_user';
        if (empty($customer)) {
            $customer = Customer::create([
                'name' => $name,
                'email' => $email,
                'address' => $address,
                'password' => '',
                'phone' => $phone,
                'status' => 'active',
            ]);
            $type = 'new_user';
        } else {
            $updateData = [];
            if (!empty($name) && empty($customer->name)) {
                $updateData['name'] = $name;
            }
            if (!empty($email) && empty($customer->email)) {
                $updateData['email'] = $email;
            }
            if (!empty($address) && empty($customer->address)) {
                $updateData['address'] = $address;
            }
            if (!empty($updateData)) {
                $customer->update($updateData);
            }
        }
        if ($request->otp == 0) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $customer->createToken('CustomerToken')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'token' => $token,
            'customer' => $customer,
            'type' => $type
        ]);
    }

    public function profile(Request $request)
    {
        return response()->json($request->user());
    }
    public function createStory(Request $request)
    {
        $user = $request->user();

        if ($request->hasFile('video')) {

            $image = $request->file('video');

            // Set folder inside LFM
            $folder = 'Stories';

            // create folder if not exists
            Storage::disk('public')->makeDirectory("photos/1/{$folder}");

            // filename
            $filename = time() . '.' . $image->getClientOriginalExtension();

            // save image
            Storage::disk('public')->put(
                "photos/1/{$folder}/{$filename}",
                file_get_contents($image)
            );
            $url = env('APP_URL') . "/storage/photos/1/{$folder}/{$filename}";

            $customer = CustomerStory::create(
                [
                    'c_id' => $user->id,
                    'name' => $user->name,
                    'url' => $url,
                    'status' => '0',
                ]
            );

            return response()->json([
                'message' => 'Story Updated successful',
                'customer' => $customer,
            ], 200);
        } else {
            return response()->json(['message' => 'Please try again later.'], 401);
        }
    }
    public function createReview(Request $request)
    {
        $user = $request->user();

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            // Set folder inside LFM
            $folder = 'Review';

            // create folder if not exists
            Storage::disk('public')->makeDirectory("photos/1/{$folder}");

            // filename
            $filename = time() . '.' . $image->getClientOriginalExtension();

            // save image
            Storage::disk('public')->put(
                "photos/1/{$folder}/{$filename}",
                file_get_contents($image)
            );
            $url = env('APP_URL') . "/storage/photos/1/{$folder}/{$filename}";

            $customer = Review::create(
                [
                    'rating' => $request->rating,
                    'name' => $request->name,
                    'description' => $request->description,
                    'image' => $url,
                    'status' => '1',
                ]
            );

            return response()->json([
                'status' => true,
                'message' => 'Review Updated successful',
                'customer' => $customer,
            ], 200);
        } else {
            return response()->json(['message' => 'Please try again later.'], 401);
        }
    }
    public function getStory()
    {
        return response()->json([
            'message' => 'Success',
            'customer' => CustomerStory::where('status', 1)->get(),
        ], 201);
    }



    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out']);
    }
}
