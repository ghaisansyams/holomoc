<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\DigitalProduct;
use App\Models\DigitalProductOrder;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class DigitalProductController extends Controller
{
    public function digitalProducts()
    {
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_digital_products) {
            return view('unavailable');
        }

        if (request()->wantsJson()) {
            $search = request('search', '');
            $sort = request('sort', 'desc');

            $digitalProducts = DigitalProduct::where('status', 1)
                ->with(['images'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(16);

            return response()->json([
                'digitalProducts' => $digitalProducts->items(),
                'pagination' => [
                    'current_page' => $digitalProducts->currentPage(),
                    'last_page' => $digitalProducts->lastPage(),
                    'per_page' => $digitalProducts->perPage(),
                    'total' => $digitalProducts->total(),
                ]
            ]);
        }

        return app(CatalogController::class)->shop(\App\Support\Shop::digital(\App\Models\DigitalProduct::with('images')->where('status', 1)->latest()->get()));
    }

    

}
