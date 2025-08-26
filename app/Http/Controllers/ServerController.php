<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class ServerController extends Controller
{
    public function index()
    {
        return view('servers.index');
    }

    public function getStatus()
    {
        $locations = ["Data Center A", "Data Center B", "Head Office", "Cloud Region East", "Remote Site"];
        $servers = [];

        for ($i = 1; $i <= 50; $i++) {
            $status = rand(0, 1) ? "Online" : "Offline";
            $servers[] = [
                "id" => $i,
                "hostname" => "server-$i",
                "status" => $status,
                "uptime_days" => $status === "Online" ? rand(1, 40) : 0,
                "cpu_usage" => $status === "Online" ? rand(10, 90) : 0,
                "memory_usage" => $status === "Online" ? rand(10, 90) : 0,
                "ip_address" => "192.168.1." . ($i + 100),
                "location" => $locations[array_rand($locations)]
            ];
        }

        return response()->json($servers);
    }
}