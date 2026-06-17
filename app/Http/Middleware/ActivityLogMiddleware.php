<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;

class ActivityLogMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Hanya log jika user sudah login dan method bukan GET (berarti ada perubahan data)
        // Kita juga tambahkan method GET untuk rute login/logout jika ada, tapi lebih aman fokus ke POST/PUT/DELETE
        if (Auth::check() && in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            
            // Hindari me-log request yang sifatnya terlalu sering/bukan aktivitas user (opsional)
            $path = $request->path();
            
            // Buat deskripsi sederhana dari URL
            $actionName = $request->method() . ' ' . $path;
            
            $description = 'Mengubah data pada sistem';
            if ($request->method() == 'POST') $description = 'Menambahkan data baru di ' . $path;
            if ($request->method() == 'DELETE') $description = 'Menghapus data di ' . $path;

            ActivityLog::insert([
                'user_id' => Auth::id(),
                'action' => $actionName,
                'description' => $description,
                'ip_address' => $request->ip(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        return $response;
    }
}
