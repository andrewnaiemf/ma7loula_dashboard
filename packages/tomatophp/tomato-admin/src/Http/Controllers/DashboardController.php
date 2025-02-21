<?php

namespace TomatoPHP\TomatoAdmin\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\View\View;
use Modules\Accounts\App\Models\Client;
use Modules\Accounts\App\Models\User;
use Modules\Accounts\App\Models\Vendor;
use Modules\Orders\App\Models\Order;
use Modules\Orders\App\Models\OrderVendor;

class DashboardController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        // Orders by type
        $ordersByType = Order::selectRaw('type, COUNT(*) as count')
            ->groupBy('type')
            ->get();

        // Orders by status
        $ordersByStatus = Order::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->get();

        // Monthly revenue
        $monthlyRevenue = Order::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total) as revenue')
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Vendor performance
        $vendorPerformance = OrderVendor::selectRaw('vendors.name, COUNT(*) as orders_count, AVG(order_rates.worker) as rating')
            ->join('vendors', 'order_vendors.vendor_id', '=', 'vendors.id')
            ->leftJoin('order_rates', 'order_vendors.order_id', '=', 'order_rates.order_id')
            ->groupBy('vendors.id', 'vendors.name')
            ->get();

        return view('tomato-admin::pages.dashboard', compact(
            'ordersByType',
            'ordersByStatus',
            'monthlyRevenue',
            'vendorPerformance'
        ));
    }

    public function switchLang(Request $request){
        if($request->has('lang') && $request->get('lang')){
            Cookie::queue('lang', json_encode(["id" => $request->get('lang')['key'], "name" => $request->get('lang')['label']]));
            app()->setLocale($request->get('lang')['key']);
        }
        else {
            if(!Cookie::has('lang')){
                Cookie::queue('lang', json_encode(["id" => "en", "name" => "English"]));
                app()->setLocale("en");
            }

            if( json_decode(Cookie::get('lang'))->id == "en"){
                Cookie::queue('lang', json_encode(["id" => "ar", "name" => "Arabic"]));
                app()->setLocale("ar");
            }
            else {
                Cookie::queue('lang', json_encode(["id" => "en", "name" => "English"]));
                app()->setLocale("en");
            }
        }

        return redirect()->back();

    }

    public function getOrderStats()
    {
        return Order::selectRaw('COUNT(*) as count, DATE_FORMAT(created_at, "%Y-%m") as month')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

    }

    public function getVendorStats()
    {
        return [['name' => 'test', 'revenue' => 10]];
        return Vendor::withCount('orders')
            ->withSum('orders', 'total_amount')
            ->get()
            ->map(function ($vendor) {
                return [
                    'name' => $vendor->name,
                    'revenue' => $vendor->orders_sum_total_amount ?? 0
                ];
            });

    }

    public function getClientStats()
    {
        return User::selectRaw('COUNT(*) as count, role_id')
            ->groupBy('role_id')
            ->get();

    }

}
