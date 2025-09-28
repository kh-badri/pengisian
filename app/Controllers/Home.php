<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // 1. Menghitung total sesi pengisian
        $totalSesi = $db->table('dataset_charging')->countAllResults();

        // 2. Menghitung total analisis yang tersimpan
        $totalAnalisis = $db->table('history_analisis')->countAllResults();

        // 3. Menghitung durasi pengisian rata-rata
        $avgDurationQuery = $db->table('dataset_charging')->selectAvg('durasi_pengisian', 'avg_duration')->get();
        $avgDuration = $avgDurationQuery->getRow()->avg_duration ?? 0;

        // 4. Mencari lokasi terpopuler
        $popularLocationQuery = $db->table('dataset_charging')
            ->select('lokasi_pengisian, COUNT(lokasi_pengisian) as total')
            ->groupBy('lokasi_pengisian')
            ->orderBy('total', 'DESC')
            ->limit(1)
            ->get();
        $popularLocation = $popularLocationQuery->getRow() ? $popularLocationQuery->getRow()->lokasi_pengisian : 'N/A';

        $data = [
            'title'             => 'Dashboard',
            'total_sesi'        => $totalSesi,
            'total_analisis'    => $totalAnalisis,
            'avg_duration'      => round($avgDuration, 1),
            'popular_location'  => $popularLocation,
        ];

        return view('home/index', $data);
    }
}
