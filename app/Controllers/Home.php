<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $jsonPath = WRITEPATH . 'data/content.json';

        if (!file_exists($jsonPath)) {
            // Ideally should log this or show a friendly error
            throw new \RuntimeException("Content file not found at: " . $jsonPath);
        }

        $jsonContent = file_get_contents($jsonPath);
        $data = json_decode($jsonContent, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException("Invalid JSON format in content.json");
        }

        return view('home', ['content' => $data]);
    }
}
