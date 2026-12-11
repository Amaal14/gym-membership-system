<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AttendanceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttendanceController extends Controller
{
    // GET /api/attendance?member_id=5&date=2026-10-28
    public function index(Request $request)
    {
        $records = AttendanceRecord::query();

        if ($request->filled('member_id')) {
            $records->where('member_id', $request->member_id);
        }

        if ($request->filled('date')) {
            $records->whereDate('check_in', $request->date);
        }

        return $records->latest('check_in')->get();
    }

    // POST /api/attendance  -> member checks in now
    public function store(Request $request)
    {
        $request->validate(['member_id' => 'required|integer']);

        $stillInside = AttendanceRecord::where('member_id', $request->member_id)
            ->whereNull('check_out')
            ->exists();

        if ($stillInside) {
            return response()->json(['errors' => ['member_id' => [__('This member is already checked in.')]]], 422);
        }

        $record = AttendanceRecord::create([
            'member_id' => $request->member_id,
            'check_in' => now(),
        ]);

        return response()->json($record, 201);
    }

    // PUT /api/attendance/{id}/check-out
    public function checkOut(AttendanceRecord $record)
    {
        $record->update(['check_out' => now()]);

        return $record;
    }

    // GET /api/attendance/{id}
    public function show(AttendanceRecord $record)
    {
        return $record;
    }

    // PUT /api/attendance/{id}  -> the admin fixes the times of a visit
    public function update(Request $request, AttendanceRecord $record)
    {
        $data = $request->validate([
            'check_in' => 'required|date',
            'check_out' => 'nullable|date|after_or_equal:check_in',
        ]);

        // save the times in the same format as the other records
        $record->update([
            'check_in' => Carbon::parse($data['check_in'])->format('Y-m-d H:i:s'),
            'check_out' => empty($data['check_out']) ? null : Carbon::parse($data['check_out'])->format('Y-m-d H:i:s'),
        ]);

        return $record;
    }

    // DELETE /api/attendance/{id}
    public function destroy(AttendanceRecord $record)
    {
        $record->delete();

        return response()->noContent();
    }
}
