<!DOCTYPE html>
<html>
<head>
    <title>Electricity Bill Tracker</title>
    <?php include 'styles.php'; ?>
</head>
<body>

<?php 
include 'database.php';
include 'sliding_window.php';


// Connect to MySQL database
$connection = connectDatabase();

// Process form
$results = null;
if (isset($_POST['user_name']) && isset($_POST['start_day']) && isset($_POST['end_day']) && 
    $_POST['user_name'] != '' && $_POST['start_day'] != '' && $_POST['end_day'] != '') {
    
    $userName = $_POST['user_name'];
    $startDay = (int)$_POST['start_day'];
    $endDay = (int)$_POST['end_day'];
    
    $results = calculateSlidingWindow($connection, $userName, $startDay, $endDay);
}

// Get users
$users = getAllUsers($connection);
?>

<div class="container">
    <div class="header">
        <h1>Electricity Bill Tracker</h1>
        <p>Sliding Window Algorithm</p>
    </div>
    
    <div class="form-section">
        <form method="POST">
            <div class="form-grid">
                <div class="form-group">
                    <label>Select User:</label>
                    <select name="user_name" required>
                        <option value="">Choose user...</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo htmlspecialchars($user); ?>" 
                                <?php if(isset($_POST['user_name']) && $_POST['user_name'] == $user) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($user); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Start Day:</label>
                    <select name="start_day" required>
                        <option value="">Select start...</option>
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <option value="<?php echo $i; ?>" 
                                <?php if(isset($_POST['start_day']) && $_POST['start_day'] == $i) echo 'selected'; ?>>
                                Day <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>End Day:</label>
                    <select name="end_day" required>
                        <option value="">Select end...</option>
                        <?php for ($i = 1; $i <= 7; $i++): ?>
                            <option value="<?php echo $i; ?>" 
                                <?php if(isset($_POST['end_day']) && $_POST['end_day'] == $i) echo 'selected'; ?>>
                                Day <?php echo $i; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>
            
            <button type="submit" class="submit-btn">Calculate</button>
        </form>
    </div>
    
                <?php if ($results && !isset($results['error'])): ?>
        <div class="results-section">
            <div class="results-header">
                <h2>Results for <?php echo $results['user_name']; ?></h2>
                <p>Day <?php echo $results['start_day']; ?> to Day <?php echo $results['end_day']; ?></p>
            </div>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Units</h3>
                    <div class="value"><?php echo number_format($results['total_units'], 2); ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>Total Cost</h3>
                    <div class="value">₹<?php echo number_format($results['total_cost'], 2); ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>Average Units</h3>
                    <div class="value"><?php echo number_format($results['average_units'], 2); ?></div>
                </div>
                
                <div class="stat-card">
                    <h3>Average Cost</h3>
                    <div class="value">₹<?php echo number_format($results['average_cost'], 2); ?></div>
                </div>
            </div>
            
            <table class="data-table">
                <tr>
                    <th>Day</th>
                    <th>Units</th>
                    <th>Cost</th>
                    <th>Rate</th>
                </tr>
                <?php foreach ($results['daily_data'] as $day): ?>
                    <tr>
                        <td>Day <?php echo $day['day']; ?></td>
                        <td><?php echo $day['units']; ?></td>
                        <td>₹<?php echo $day['cost']; ?></td>
                        <td>₹2.00</td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>
    <?php endif; ?>
</div>

</body>
</html>