<?php
namespace App\Http\Controllers;

use App\Models\MamaFuaProfile;
use App\Support\Sms;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $profiles = MamaFuaProfile::with('user')->orderByRaw("status = 'pending' desc")->latest()->get();

        return view('admin.index',compact('profiles'));
    }
    public function setStatus(Request $request,MamaFuaProfile $profile)
    {
        $data = $request->validate([
            'status'   => 'required|in:approved,rejected,suspended',
            'reason'   => 'nullable|required_if:status,rejected|string|max:255',
        ]);

        $profile->update([
            'status'   => $data['status'],
            'reject_reason' => $data['status'] === 'rejected' ? $data['reason'] : null,
        ]);

        if($data['status'] === 'approved') {
            Sms::send($profile->whatsappNumber(), 'You Mama Fua account is approved. You can now receive bookings.');
        }

        return back();
    }

    // ID photos live on the private disk; only the admin route can show them
    public function idPhoto(MamaFuaProfile $profile)
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('local');
        abort_unless($profile->id_photo && $disk->exists($profile->id_photo), 404);

        return $disk->response($profile->id_photo);
    }
}