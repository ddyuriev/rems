<?php

declare(strict_types=1);

namespace App\Orchid\Layouts\Dashboard;

use Orchid\Screen\Layouts\Chart;

class SalesChart extends Chart
{
    /**
     * Available options:
     * 'bar', 'line', 'scatter',
     * 'pie', 'percentage'
     */
    protected $type = 'line';

    /**
     * Determines whether to display the export button.
     */
    protected $export = true;

    /**
     * Height of the chart.
     */
    protected $height = 300;

    /**
     * Colors for the chart.
     */
    protected $colors = [
        '#28a745',
    ];

    /**
     * Labels for the chart.
     */
    protected $labels = [];

    /**
     * Data for the chart.
     */
    protected $target = 'salesData';
}
