<?php

namespace App\Http\Controllers;

use App\Support\Config;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        return view('panel.settings', ['cfg' => Config::all(), 'days' => Config::workDays()]);
    }

    public function save(Request $r)
    {
        $d = $r->validate([
            'office_name' => 'required|max:100',
            'office_lat' => 'nullable|numeric|between:-90,90', 'office_lng' => 'nullable|numeric|between:-180,180',
            'radius' => 'required|integer|min:20|max:5000', 'max_accuracy' => 'required|integer|min:10|max:1000',
            'work_start' => 'nullable|date_format:H:i', 'late_after' => 'nullable|date_format:H:i', 'earliest_out' => 'nullable|date_format:H:i',
            'work_days' => 'nullable|array', 'work_days.*' => 'integer|between:1,7',
        ]);
        Config::set([
            'office_name' => $d['office_name'], 'office_lat' => $d['office_lat'] ?? '', 'office_lng' => $d['office_lng'] ?? '',
            'radius' => $d['radius'], 'max_accuracy' => $d['max_accuracy'], 'selfie_required' => $r->boolean('selfie_required') ? '1' : '0',
            'work_start' => $d['work_start'] ?? '', 'late_after' => $d['late_after'] ?? '', 'earliest_out' => $d['earliest_out'] ?? '',
            'work_days' => implode(',', $d['work_days'] ?? []),
        ]);
        return back()->with('ok', 'Pengaturan disimpan.');
    }
}
