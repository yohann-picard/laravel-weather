<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ForecastExport implements FromArray, WithHeadings
{
    public function __construct(private array $forecast)
    {
    }

    public function headings(): array
    {
        return [
            'Date',
            'Temp',
            'Humidity',
        ];
    }

    public function array(): array
    {
        return array_map(
            fn ($item) => [
                $item['dt_txt'],
                $item['main']['temp'],
                $item['main']['humidity'],
            ],
            $this->forecast['list']
        );
    }
}