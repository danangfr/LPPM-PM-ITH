<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PasswordResetRequest;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Mail;
use App\Mail\PasswordResetNotification;

class PasswordResetController extends Controller
{
    public function index()
    {
        $requests = PasswordResetRequest::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.password_reset.index', compact('requests'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'new_password' => 'required|min:8',
        ]);

        $resetRequest = PasswordResetRequest::findOrFail($id);
        
        // Find user and update password
        $user = \App\Models\User::where('email', $resetRequest->email)->first();
        if ($user) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->new_password);
            $user->save();
            
            // Send email to user
            try {
                Mail::to($user->email)->send(new PasswordResetNotification($request->new_password));
                $emailStatus = "dan email notifikasi telah dikirim ke <strong>{$user->email}</strong>.";
            } catch(\Exception $e) {
                $emailStatus = "tetapi <strong>GAGAL</strong> mengirim email (Cek konfigurasi SMTP). Harap kirim manual.";
            }
        } else {
            $emailStatus = "tetapi User tidak ditemukan.";
        }

        $resetRequest->status = 'processed';
        $resetRequest->save();

        return redirect()->back()->with('success', "Password berhasil diubah menjadi: <strong>{$request->new_password}</strong> {$emailStatus}");
    }
    
    public function destroy($id)
    {
        $resetRequest = PasswordResetRequest::findOrFail($id);
        $resetRequest->delete();

        return redirect()->back()->with('success', 'Permintaan telah dihapus.');
    }
}
