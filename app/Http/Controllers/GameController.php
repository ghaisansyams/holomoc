<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Setting;
use App\Models\GameRent;
use App\Models\GameOrder;
use App\Models\GameOrderEquipment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class GameController extends Controller
{
    public function games()
    {
        $setting = Setting::where('status', 1)->latest()->first();
        if ($setting && !$setting->show_games) {
            return view('unavailable');
        }

        if (request()->wantsJson()) {
            $search = request('search', '');
            $sort = request('sort', 'desc');

            $games = Game::where('status', 1)
                ->with(['images'])
                ->when($search, function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%');
                })
                ->orderBy('created_at', strtoupper($sort) === 'ASC' ? 'ASC' : 'DESC')
                ->paginate(16);

            return response()->json([
                'games' => $games->items(),
                'pagination' => [
                    'current_page' => $games->currentPage(),
                    'last_page' => $games->lastPage(),
                    'per_page' => $games->perPage(),
                    'total' => $games->total(),
                ]
            ]);
        }

        return app(CatalogController::class)->shop(\App\Support\Shop::games(\App\Models\Game::with('images')->where('status', 1)->latest()->get()));
    }

    

}