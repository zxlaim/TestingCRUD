<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AkademikController extends Controller
{
    private $url = "https://ogienurdiana.com/career/ecc694ce4e7f6e45a5a7912cde9fe131";

     public function index()
    {
        $data = $this->getDataFromUrl();

        if (empty($data)) {
            return response()->json(['error' => 'Failed to get data'], 500);
        }

        return response()->json($data);
    }

    public function GetDatabyName($name)
    {
        $data = $this->getDataFromUrl();

        if (empty($data)) {
            return response()->json(['error' => 'Failed to get data'], 500);
        }

        $filtered = collect($data)->filter(function ($item) use ($name) {
            return stripos($item['NAMA'], $name) !== false;
        })->values();

        return response()->json($filtered);
    }

    public function GetDatabyNim($nim)
    {
        $data = $this->getDataFromUrl();

        if (empty($data)) {
            return response()->json(['error' => 'Failed to get data'], 500);
        }

        $filtered = collect($data)->filter(function ($item) use ($nim) {
            return stripos($item['NIM'], $nim) !== false;
        })->values();

        return response()->json($filtered);
    }

    public function GetDatabyYmd($ymd)
    {
        $data = $this->getDataFromUrl();

        if (empty($data)) {
            return response()->json(['error' => 'Failed to get data'], 500);
        }

        $filtered = collect($data)->filter(function ($item) use ($ymd) {
            return stripos($item['YMD'], $ymd) !== false;
        })->values();

        return response()->json($filtered);
    }

    private function getDataFromUrl()
    {

        $response = Http::get($this->url);
        $datajson = $response->json();

        $csvString = $datajson['DATA'] ?? '';
        $rows = explode("\n", $csvString);
        $header = explode("|", array_shift($rows));
        $result = [];
        foreach ($rows as $row) {
            if (trim($row) === '') continue;
            $values = explode("|", $row);
            $result[] = array_combine($header, $values);
        }

        return $result;
    }
}
