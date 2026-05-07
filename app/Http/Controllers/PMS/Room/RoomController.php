<?php

namespace App\Http\Controllers\PMS\Room;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use App\Models\Room;
use App\Models\Admin;
use DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Events\VideoControlEvent;
class RoomController extends Controller
{

    



    public function index(Request $request)
    {
        $query = Room::orderBy('id', 'desc');

        if ($request->filled('search_name')) {
            $query->where('name', 'like', '%' . $request->search_name . '%');
        }
   
        $items = $query->paginate(50)->withQueryString();

        return view('pms.room.list', compact('items'));
    }


    public function form($id = null)
    {
        $detail = $id ? Room::find($id) : null;
        $query = Role::orderBy('id', 'asc')->where('status', 1);
        $query->where('id', '!=', 1);
        $roles= $query->get();
        return view('pms.room.form', compact('detail', 'roles'));
    }


    public function save(Request $request)
    {
        
        $request->validate([
            'name' => 'required',
            'video_url' => 'required',
            
        ]);
       
        $data = Room::firstOrNew(['id' => $request->id]);
        $data->name = $request->name;
        $data->room_code = rand(10000000, 99999999);
        $data->video_url = $request->video_url;
        $data->host_id = Auth::guard('admin')->user()->id;
        $data->save();
        return redirect()->route('pms.room.list')
            ->with('success', $request->id ? 'Room updated successfully.' : 'Room saved successfully.');
    }

    public function toggleStatus($id)
    {
        try {
            $detail = Room::where(['id' => $id])->first();
            Room::where(['id' => $id])->update(['status' => !$detail->status]);
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Status updated successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => "Internal Error",
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function delete($id)
    {
        try {
            $user = Room::findOrFail($id);
            $user->delete();
            return response()->json([
                'status' => true,
                'data' => '',
                'message' => 'Room deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function multiDelete(Request $request)
    {
        $ids = $request->input('ids');
        if (empty($ids) || !is_array($ids)) {
            return response()->json([
                'status' => false,
                'message' => 'No Room selected for deletion.'
            ], 400);
        }
        try {
            Room::whereIn('id', $ids)->delete();
            return response()->json([
                'status' => true,
                'message' => 'Room(s) deleted successfully.'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Internal Error',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function watchRoom($code)
    {
        $room = Room::where('room_code', $code)->firstOrFail();
        $user = Auth::guard('admin')->user();
       // dd($user);
        return view('pms.room.watch', compact('room', 'user'));
    }


    public function videoControl(Request $request)
    {
        broadcast(new VideoControlEvent(
            $request->room_code,
            $request->action,
            $request->current_time
        ))->toOthers();

        return response()->json([
            'success' => true
        ]);
    }
}
