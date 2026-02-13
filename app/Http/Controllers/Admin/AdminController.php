<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\Room;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\OurteamModel;
class AdminController extends Controller
{

        public function inventoryIndex(): View

    {
        return view('admin.inventory.index');
    }
    public function index(): View
    {
        $totalRooms = Room::sum('total_room');
        $reservedRoom = Order::whereDate('check_in', '>=', Carbon::now())->count();
        return view('admin.index', compact('totalRooms', 'reservedRoom'));
    }
      public function customers(): View
    {
        $customers = User::all();
        
        return view('admin.customers', compact('customers'));
    }

     public function viewteam(Request $request)
    {
        $search = $request->input('search', '');
        $ourpartners = OurteamModel::where('title', 'like', '%' . $search . '%')
            ->orWhere('category', 'like', '%' . $search . '%')
            ->orWhere('subtitle', 'like', '%' . $search . '%')
            ->orWhere('meet_our_team', 'like', '%' . $search . '%')
            ->paginate(20);

        return view('admin.team.viewteam', compact('ourpartners', 'search'));
    }

    public function addteam(Request $request)
    {
        if ($request->isMethod("post")) {

            $request->validate([
                'title' => 'required',
                'category' => 'required',
                'subtitle' => 'required',
                'meet_our_team' => 'required',
                'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            ]);

            $file = null;

            if ($image = $request->file('image')) {
                $destinationPath = public_path('storage/images');
                $profileImage = date('YmdHis') . "." . $image->getClientOriginalExtension();
                $image->move($destinationPath, $profileImage);
                $file = 'storage/images/' . $profileImage;
            }

            OurteamModel::create([
                "title" => $request->title,
                "category" => $request->category,
                "subtitle" => $request->subtitle,
                "category" => $request->category,
                "meet_our_team" => $request->meet_our_team,
                'image' => asset($file),

            ]);

            return redirect()->route('admin.team.viewteam')
                ->with('success', 'Partner has been successfully added.');
        }

        return view("admin.team.addteam");
    }
    public function updateteam(Request $request, $id)
    {

        if ($image = $request->hasfile('image')) {
            $destinationPath = public_path('storage/images');
            $profileImage = date('YmdHis') . "." . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move($destinationPath, $profileImage);
            $file = 'storage/images/' . $profileImage;

            $updated = OurteamModel::where('id', $id)->update([
                'image' => asset('storage/images/' . $profileImage),
            ]);
        }

        $updated = OurteamModel::where('id', $id)->update([
            "title" => $request->title,
            "category" => $request->category,
            "subtitle" => $request->subtitle,
            "meet_our_team" => $request->meet_our_team,
        ]);

        if ($updated) {

            return redirect()->route('admin.team.viewteam')
                ->with('success', 'Team member updated successfully!');
        } else {

            return redirect()->route('admin.team.viewteam')
                ->with('error', 'Failed to update team member!');
        }
    }
    public function editteam($id)
    {

        $ourpartner = OurteamModel::findOrFail($id);
        return view('admin.team.editteam', compact('ourpartner'));
    }
    public function deleteteam($id)
    {
        OurteamModel::where('id', $id)->delete();
        return redirect()->route('admin.team.viewteam')
            ->with('success', 'Our Partner deleted successfully.');
    }
}