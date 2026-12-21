<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Inquiry;
use App\Models\Product;
use App\Models\Section;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\DigitalProduct;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Yajra\DataTables\Facades\DataTables;

class IndexController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'product' => 'nullable|exists:products,slug',
            'name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
            'message' => 'required',
        ]);

        $product = null;
        $productId = null;
        
        if ($request->product) {
            $product = Product::with(['category.section', 'images'])
                ->where('slug', $request->product)
                ->where('status', 1)
                ->first();
            
            if ($product) {
                $productId = $product->id;
            }
        }

        try {
            Inquiry::create([
                'product_id' => $productId,
                'name' => $request->name,
                'email' => $request->email,
                'phone_number' => $request->phone_number,
                'message' => $request->message,
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        try {
            Mail::send('emails.inquiry', [
                'customerName' => $request->name,
                'customerEmail' => $request->email,
                'customerPhoneNumber' => $request->phone_number,
                'customerMessage' => $request->message,
                'product' => $product,
            ], function ($message) use ($request) {
                $setting = Setting::where('status', 1)->latest()->first();
                $message->to($setting->email)
                        ->subject('New Product Inquiry from ' . $request->name);
                $message->replyTo($request->email, $request->name);
            });
        } catch (\Exception $e) {
            Log::error($e->getMessage());
        }

        $text = "Hi,\n\n";
        $text .= "I would like to inquire about the following:\n\n";

        if ($product) {
            $productLink = route('product-detail', [
                'section' => $product->category->section->slug,
                'category' => $product->category->slug,
                'slug' => $product->slug,
            ]);

            $text .= "Product Name : {$product->name}\n";
            $text .= "Product Link : {$productLink}\n\n";
        }

        $text .= "Name : {$request->name}\n";
        $text .= "Email : {$request->email}\n";
        $text .= "Phone Number : {$request->phone_number}\n\n";
        $text .= "Message :\n{$request->message}";

        $setting = Setting::where('status', 1)->latest()->first();
        $phoneNumber = $setting->phone_number;

        $phone = preg_replace('/[^0-9]/', '', $phoneNumber);

        $url = "https://api.whatsapp.com/send?phone={$phone}&text=" . urlencode($text);

        return response()->json([
            'success' => true,
            'url' => $url,
            'message' => 'Inquiry saved successfully'
        ]);
    }



}
