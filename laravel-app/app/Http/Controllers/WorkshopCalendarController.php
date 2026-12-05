<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\WorkshopCalendar;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Http\Request;

class WorkshopCalendarController extends Controller
{
    public function index(Request $request)
    {
        $workshop = auth()->user()->workshops()->first();

        if (!$workshop) {
            return view('dashboard.workshop-setup');
        }

        try {
            $baseDate = $request->filled('week')
                ? Carbon::parse((string) $request->input('week'))
                : now();
        } catch (\Throwable $e) {
            $baseDate = now();
        }

        $weekStart = $baseDate->copy()->startOfWeek(CarbonInterface::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);
        $prevWeek = $weekStart->copy()->subWeek()->toDateString();
        $nextWeek = $weekStart->copy()->addWeek()->toDateString();

        $weekBookings = Booking::where('workshop_id', $workshop->id)
            ->whereDate('booking_date', '>=', $weekStart->toDateString())
            ->whereDate('booking_date', '<=', $weekEnd->toDateString())
            ->where('status', '!=', 'cancelled')
            ->with(['user', 'vehicle', 'bookingDetails.service'])
            ->orderBy('booking_date')
            ->orderBy('booking_time')
            ->get();

        $grouped = [];
        foreach ($weekBookings as $booking) {
            if (!$booking->booking_date) {
                continue;
            }
            $ymd = $booking->booking_date->toDateString();
            $timeKey = substr((string) $booking->booking_time, 0, 5);
            $grouped[$ymd][$timeKey][] = $booking;
        }

        $capacity = $workshop->slotCapacity();
        $days = [];
        $allTimeSlots = [];

        foreach (WorkshopCalendar::buildWeekDays($weekStart) as $dayDate) {
            $ymd = $dayDate->toDateString();
            $specialClosed = $workshop->isClosedOnDate($ymd);
            $hoursLabel = $specialClosed
                ? 'Libur Khusus'
                : WorkshopCalendar::resolveDayHours($workshop->opening_hours, $dayDate->dayOfWeek);

            $parsed = $specialClosed
                ? ['closed' => true, 'open' => 0, 'close' => 0, 'slots' => []]
                : WorkshopCalendar::parseSlotHours($hoursLabel);

            $daySlots = [];
            $dayBooked = 0;

            foreach ($parsed['slots'] as $timeSlot) {
                $slotBookings = collect($grouped[$ymd][$timeSlot] ?? []);
                $count = $slotBookings->count();
                $dayBooked += $count;
                $allTimeSlots[$timeSlot] = true;

                $daySlots[$timeSlot] = [
                    'time' => $timeSlot,
                    'bookings' => $slotBookings,
                    'booked_count' => $count,
                    'capacity' => $capacity,
                    'state' => WorkshopCalendar::occupancyState($count, $capacity, false),
                ];
            }

            // Include any out-of-hours existing bookings so they stay visible
            foreach (($grouped[$ymd] ?? []) as $timeKey => $extraBookings) {
                if (!isset($daySlots[$timeKey])) {
                    $extraCol = collect($extraBookings);
                    $count = $extraCol->count();
                    $dayBooked += $count;
                    $allTimeSlots[$timeKey] = true;

                    $daySlots[$timeKey] = [
                        'time' => $timeKey,
                        'bookings' => $extraCol,
                        'booked_count' => $count,
                        'capacity' => $capacity,
                        'state' => WorkshopCalendar::occupancyState($count, $capacity, $parsed['closed']),
                    ];
                }
            }

            $days[] = [
                'date' => $ymd,
                'label' => WorkshopCalendar::formatShortDay($dayDate),
                'is_today' => $dayDate->isToday(),
                'is_closed' => $parsed['closed'],
                'hours_label' => $hoursLabel,
                'total_bookings' => $dayBooked,
                'total_capacity' => $parsed['closed'] ? 0 : (count($parsed['slots']) * $capacity),
                'slots' => $daySlots,
            ];
        }

        if (empty($allTimeSlots)) {
            foreach (['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00'] as $defaultSlot) {
                $allTimeSlots[$defaultSlot] = true;
            }
        }
        $timeRows = array_keys($allTimeSlots);
        sort($timeRows);

        $summary = [
            'week_total' => $weekBookings->count(),
            'week_pending' => $weekBookings->where('status', 'pending')->count(),
            'week_in_progress' => $weekBookings->whereIn('status', ['confirmed', 'on_process'])->count(),
            'week_completed' => $weekBookings->where('status', 'completed')->count(),
            'slot_capacity' => $capacity,
        ];

        $weekRangeLabel = WorkshopCalendar::formatShortDay($weekStart) . ' — ' . WorkshopCalendar::formatShortDay($weekEnd);

        return view('dashboard.workshop-calendar', compact(
            'workshop',
            'days',
            'timeRows',
            'summary',
            'weekStart',
            'weekEnd',
            'prevWeek',
            'nextWeek',
            'weekRangeLabel'
        ));
    }
}
