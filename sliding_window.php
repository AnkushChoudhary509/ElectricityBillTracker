
<!-- // sliding_window.php - Sliding Window Algorithm

// function calculateSlidingWindow($connection, $userName, $startDay, $endDay) {
    
//     // Input validation and sanitization
//     if (empty($userName) || empty($startDay) || empty($endDay)) {
//         return ['error' => 'All fields are required'];
//     }
    
//     $startDay = (int)$startDay;
//     $endDay = (int)$endDay;
    
//     if ($startDay > $endDay) {
//         return ['error' => 'Start day cannot be greater than end day'];
//     }
//     if ($startDay < 1 || $endDay > 7) {
//         return ['error' => 'Days must be between 1 and 7'];
//     }
    
//     // Get data from database
//     $data = getUsageData($connection, $userName, $startDay, $endDay);
    
//     if (count($data) == 0) {
//         return ['error' => 'No data found for this user and day range'];
//     }
    
//     // SLIDING WINDOW ALGORITHM
//     $totalUnits = 0;
//     $totalCost = 0;
//     $dailyData = [];
//     $windowSize = $endDay - $startDay + 1;
    
//     // Process each day in the window
//     foreach ($data as $row) {
//         $dayUnits = $row['units_consumed'];
//         $costPerUnit = 2.00;
//         $dayCost = $dayUnits * $costPerUnit;
        
//         $totalUnits = $totalUnits + $dayUnits;
//         $totalCost = $totalCost + $dayCost;
        
//         $dailyData[] = [
//             'day' => $row['day'],
//             'units' => number_format($dayUnits, 2),
//             'cost' => number_format($dayCost, 2)
//         ];
//     }
    
//     // Calculate averages
//     $averageUnits = $totalUnits / $windowSize;
//     $averageCost = $totalCost / $windowSize;
    
//     // Return results
//     return [
//         'user_name' => $userName,
//         'start_day' => $startDay,
//         'end_day' => $endDay,
//         'window_size' => $windowSize,
//         'total_units' => $totalUnits,
//         'total_cost' => $totalCost,
//         'average_units' => $averageUnits,
//         'average_cost' => $averageCost,
//         'daily_data' => $dailyData
//     ];
// }
// ?>  -->




 <?php
function calculateSlidingWindow($connection, $userName, $startDay, $endDay) {
    // Validate input
    if (empty($userName) || empty($startDay) || empty($endDay)) {
        return ['error' => 'All fields are required'];
    }

    $startDay = (int)$startDay;
    $endDay = (int)$endDay;

    if ($startDay > $endDay) {
        return ['error' => 'Start day cannot be greater than end day'];
    }

    if ($startDay < 1 || $endDay > 7) {
        return ['error' => 'Days must be between 1 and 7'];
    }

    // Get data from database
    $data = getUsageData($connection, $userName, $startDay, $endDay);

    if (count($data) == 0) {
        return ['error' => 'No data found for this user and day range'];
    }

    $units = [];
    $dailyData = [];
    $costPerUnit = 2.00;

    // Collect units and calculate daily cost
    foreach ($data as $row) {
        $dayUnits = $row['units_consumed'];
        $units[] = $dayUnits;
        $dailyData[] = [
            'day' => $row['day'],
            'units' => number_format($dayUnits, 2),
            'cost' => number_format($dayUnits * $costPerUnit, 2)
        ];
    }

    $windowSize = 3; // fixed window size like in JS
    $totalUnits = array_sum($units);
    $totalCost = $totalUnits * $costPerUnit;
    $averageUnits = $totalUnits / count($units);
    $averageCost = $totalCost / count($units);

    // Initialize sliding window sums
    $maxSum = 0;
    $minSum = PHP_INT_MAX;
    $maxStart = 0;
    $minStart = 0;

    $currentSum = array_sum(array_slice($units, 0, $windowSize));
    $maxSum = $currentSum;
    $minSum = $currentSum;

    // Slide the window
    for ($i = 1; $i <= count($units) - $windowSize; $i++) {
        $currentSum = $currentSum - $units[$i - 1] + $units[$i + $windowSize - 1];

        if ($currentSum > $maxSum) {
            $maxSum = $currentSum;
            $maxStart = $i;
        }

        if ($currentSum < $minSum) {
            $minSum = $currentSum;
            $minStart = $i;
        }
    }

    // Return results in the same structure as method 1
    return [
        'user_name' => $userName,
        'start_day' => $startDay,
        'end_day' => $endDay,
        'window_size' => count($units),
        'total_units' => $totalUnits,
        'total_cost' => $totalCost,
        'average_units' => $averageUnits,
        'average_cost' => $averageCost,
        'daily_data' => $dailyData,
        'peak_3_day_units' => $maxSum,
        'peak_3_day_range' => ['start_day' => $maxStart + 1, 'end_day' => $maxStart + $windowSize],
        'lowest_3_day_units' => $minSum,
        'lowest_3_day_range' => ['start_day' => $minStart + 1, 'end_day' => $minStart + $windowSize],
    ];
}
?>

