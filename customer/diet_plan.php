
<?php
session_start();

include('config/config.php');
include('config/checklogin.php');

check_login();

$diet_plan = [];
$err = '';

$age = '';
$weight = '';
$height = '';
$gender = '';
$activity = '';
$goal = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
    $weight = filter_input(INPUT_POST, 'weight', FILTER_VALIDATE_FLOAT);
    $height = filter_input(INPUT_POST, 'height', FILTER_VALIDATE_FLOAT);

    $gender = $_POST['gender'] ?? '';
    $activity = $_POST['activity'] ?? '';
    $goal = $_POST['goal'] ?? '';

    $activity_factors = [
        "sedentary" => 1.2,
        "light" => 1.375,
        "moderate" => 1.55,
        "active" => 1.725,
        "very active" => 1.9
    ];

    $valid_genders = ['male', 'female'];
    $valid_goals = ['lose', 'maintain', 'gain'];

    if (
        $age === false || $age === null ||
        $age < 18 || $age > 100 ||
        $weight === false || $weight === null ||
        $weight < 20 || $weight > 300 ||
        $height === false || $height === null ||
        $height < 100 || $height > 250 ||
        !in_array($gender, $valid_genders, true) ||
        !isset($activity_factors[$activity]) ||
        !in_array($goal, $valid_goals, true)
    ) {

        $err = "Please enter valid details in all fields.";

    } else {

        // Harris-Benedict BMR calculation
        if ($gender === "male") {
            $bmr = 88.362
                + (13.397 * $weight)
                + (4.799 * $height)
                - (5.677 * $age);
        } else {
            $bmr = 447.593
                + (9.247 * $weight)
                + (3.098 * $height)
                - (4.330 * $age);
        }

        // Calculate daily calorie requirement
        $factor = $activity_factors[$activity];
        $maintenance_calories = $bmr * $factor;

        $calories = $maintenance_calories;

        if ($goal === "lose") {
            $calories -= 500;
        } elseif ($goal === "gain") {
            $calories += 500;
        }

        // BMI calculation
        $height_m = $height / 100;
        $bmi = $weight / ($height_m * $height_m);

        if ($bmi < 18.5) {
            $bmi_category = "Underweight";
        } elseif ($bmi < 25) {
            $bmi_category = "Normal weight";
        } elseif ($bmi < 30) {
            $bmi_category = "Overweight";
        } else {
            $bmi_category = "Obesity range";
        }

        // Macronutrient distribution
        $protein = ($calories * 0.30) / 4;
        $carbs = ($calories * 0.40) / 4;
        $fats = ($calories * 0.30) / 9;

        $diet_plan = [
            "Calories" => round($calories),
            "Maintenance" => round($maintenance_calories),
            "BMR" => round($bmr),
            "Protein" => round($protein),
            "Carbs" => round($carbs),
            "Fats" => round($fats),
            "BMI" => round($bmi, 1),
            "BMI_Category" => $bmi_category
        ];
    }
}

?>

<?php require_once('partials/_head.php'); ?>

<style>
    :root {
        --nutri-orange: #FF6F00;
        --nutri-orange-light: #FFF3E8;
        --nutri-dark: #343A40;
    }

    .diet-header {
        background: linear-gradient(120deg, #FF6F00, #FFA040);
        border-radius: 15px;
        padding: 30px;
        color: #fff;
        margin-bottom: 25px;
    }

    .diet-header h2 {
        color: #fff;
        font-weight: 700;
    }

    .diet-header p {
        margin-bottom: 0;
        opacity: .9;
    }

    .diet-card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0,0,0,.05);
        overflow: hidden;
    }

    .diet-card .card-header {
        background: #fff;
        border-bottom: 1px solid #eee;
        padding: 20px;
    }

    .diet-card .card-header h3 {
        color: var(--nutri-dark);
        font-weight: 700;
        margin: 0;
    }

    .form-group label {
        color: #444;
        font-weight: 600;
    }

    .form-control {
        border-radius: 8px;
        min-height: 44px;
    }

    .form-control:focus {
        border-color: var(--nutri-orange);
        box-shadow: 0 0 0 .15rem rgba(255,111,0,.15);
    }

    .btn-nutri {
        background: var(--nutri-orange);
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 12px 20px;
        font-weight: 600;
    }

    .btn-nutri:hover {
        background: #E65F00;
        color: #fff;
    }

    .result-section {
        margin-top: 30px;
        border-top: 1px solid #eee;
        padding-top: 25px;
    }

    .result-card {
        border-radius: 12px;
        padding: 20px;
        background: var(--nutri-orange-light);
        height: 100%;
    }

    .result-card h6 {
        color: #777;
        margin-bottom: 8px;
        font-size: 13px;
    }

    .result-card h3 {
        color: var(--nutri-orange);
        font-weight: 700;
        margin: 0;
    }

    .result-card small {
        color: #777;
    }

    .bmi-card {
        background: #F5F7FA;
        border-radius: 12px;
        padding: 20px;
    }

    .bmi-value {
        font-size: 28px;
        font-weight: 700;
        color: var(--nutri-orange);
    }

    .macro-card {
        background: #fff;
        border: 1px solid #eee;
        border-radius: 12px;
        padding: 18px;
        height: 100%;
    }

    .macro-card h5 {
        color: var(--nutri-dark);
        font-weight: 700;
    }

    .macro-card h3 {
        color: var(--nutri-orange);
        font-weight: 700;
    }

    .diet-note {
        background: #FFF8E8;
        border-left: 4px solid #F0AD4E;
        padding: 15px;
        border-radius: 6px;
        color: #725522;
        font-size: 13px;
        margin-top: 20px;
    }

    @media (max-width: 767px) {
        .diet-header {
            padding: 22px;
        }
    }
</style>

<body>

<?php require_once('partials/_sidebar.php'); ?>

<div class="main-content">

    <?php require_once('partials/_topnav.php'); ?>

    <div class="container-fluid pt-4">

        <!-- Page Header -->
        <div class="diet-header">
            <h2>
                <i class="fas fa-heartbeat mr-2"></i>
                Personalized Diet Plan
            </h2>

            <p>
                Enter your details to estimate your daily nutritional requirements.
            </p>
        </div>

        <div class="card diet-card">

            <div class="card-header">
                <h3>
                    <i class="fas fa-user-circle mr-2"
                       style="color:#FF6F00;"></i>
                    Your Details
                </h3>
            </div>

            <div class="card-body p-4">

                <?php if ($err !== ''): ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($err); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="diet_plan.php">

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Age (years)</label>

                                <input
                                    type="number"
                                    name="age"
                                    class="form-control"
                                    min="18"
                                    max="100"
                                    value="<?php echo htmlspecialchars((string)$age); ?>"
                                    placeholder="Enter your age"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Weight (kg)</label>

                                <input
                                    type="number"
                                    name="weight"
                                    class="form-control"
                                    min="20"
                                    max="300"
                                    step="0.1"
                                    value="<?php echo htmlspecialchars((string)$weight); ?>"
                                    placeholder="Enter your weight"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Height (cm)</label>

                                <input
                                    type="number"
                                    name="height"
                                    class="form-control"
                                    min="100"
                                    max="250"
                                    step="0.1"
                                    value="<?php echo htmlspecialchars((string)$height); ?>"
                                    placeholder="Enter your height"
                                    required
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Gender</label>

                                <select name="gender" class="form-control" required>
                                    <option value="">Select Gender</option>

                                    <option value="male"
                                        <?php echo $gender === 'male' ? 'selected' : ''; ?>>
                                        Male
                                    </option>

                                    <option value="female"
                                        <?php echo $gender === 'female' ? 'selected' : ''; ?>>
                                        Female
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Activity Level</label>

                                <select name="activity" class="form-control" required>
                                    <option value="">Select Activity Level</option>

                                    <option value="sedentary"
                                        <?php echo $activity === 'sedentary' ? 'selected' : ''; ?>>
                                        Sedentary - Little or no exercise
                                    </option>

                                    <option value="light"
                                        <?php echo $activity === 'light' ? 'selected' : ''; ?>>
                                        Light - 1 to 3 days/week
                                    </option>

                                    <option value="moderate"
                                        <?php echo $activity === 'moderate' ? 'selected' : ''; ?>>
                                        Moderate - 3 to 5 days/week
                                    </option>

                                    <option value="active"
                                        <?php echo $activity === 'active' ? 'selected' : ''; ?>>
                                        Active - 6 to 7 days/week
                                    </option>

                                    <option value="very active"
                                        <?php echo $activity === 'very active' ? 'selected' : ''; ?>>
                                        Very Active - Intense activity
                                    </option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Health Goal</label>

                                <select name="goal" class="form-control" required>
                                    <option value="">Select Your Goal</option>

                                    <option value="lose"
                                        <?php echo $goal === 'lose' ? 'selected' : ''; ?>>
                                        Lose Weight
                                    </option>

                                    <option value="maintain"
                                        <?php echo $goal === 'maintain' ? 'selected' : ''; ?>>
                                        Maintain Weight
                                    </option>

                                    <option value="gain"
                                        <?php echo $goal === 'gain' ? 'selected' : ''; ?>>
                                        Gain Weight
                                    </option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <button type="submit" class="btn btn-nutri btn-block mt-3">
                        <i class="fas fa-calculator mr-1"></i>
                        Generate My Diet Plan
                    </button>

                </form>

                <?php if (!empty($diet_plan)): ?>

                    <div class="result-section">

                        <h3 class="font-weight-bold mb-4">
                            <i class="fas fa-chart-pie mr-2"
                               style="color:#FF6F00;"></i>
                            Your Nutrition Summary
                        </h3>

                        <!-- Calories -->
                        <div class="row mb-4">

                            <div class="col-md-4 mb-3">
                                <div class="result-card">
                                    <h6>Daily Calorie Target</h6>

                                    <h3>
                                        <?php echo $diet_plan['Calories']; ?>
                                        <small>kcal</small>
                                    </h3>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="result-card">
                                    <h6>Maintenance Calories</h6>

                                    <h3>
                                        <?php echo $diet_plan['Maintenance']; ?>
                                        <small>kcal</small>
                                    </h3>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="result-card">
                                    <h6>Basal Metabolic Rate (BMR)</h6>

                                    <h3>
                                        <?php echo $diet_plan['BMR']; ?>
                                        <small>kcal</small>
                                    </h3>
                                </div>
                            </div>

                        </div>

                        <!-- BMI -->
                        <div class="bmi-card mb-4">

                            <h5 class="font-weight-bold">
                                Body Mass Index (BMI)
                            </h5>

                            <div class="bmi-value">
                                <?php echo $diet_plan['BMI']; ?>
                            </div>

                            <strong>
                                <?php echo htmlspecialchars($diet_plan['BMI_Category']); ?>
                            </strong>

                            <p class="text-muted mb-0 mt-2">
                                BMI is a screening measure and does not independently determine overall health.
                            </p>

                        </div>

                        <!-- Macronutrients -->
                        <h4 class="font-weight-bold mb-3">
                            Daily Macronutrient Targets
                        </h4>

                        <div class="row">

                            <div class="col-md-4 mb-3">
                                <div class="macro-card">
                                    <h5>
                                        <i class="fas fa-drumstick-bite mr-2"
                                           style="color:#FF6F00;"></i>
                                        Protein
                                    </h5>

                                    <h3>
                                        <?php echo $diet_plan['Protein']; ?> g
                                    </h3>

                                    <small class="text-muted">
                                        30% of daily calories
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="macro-card">
                                    <h5>
                                        <i class="fas fa-bread-slice mr-2"
                                           style="color:#FF6F00;"></i>
                                        Carbohydrates
                                    </h5>

                                    <h3>
                                        <?php echo $diet_plan['Carbs']; ?> g
                                    </h3>

                                    <small class="text-muted">
                                        40% of daily calories
                                    </small>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <div class="macro-card">
                                    <h5>
                                        <i class="fas fa-seedling mr-2"
                                           style="color:#FF6F00;"></i>
                                        Fats
                                    </h5>

                                    <h3>
                                        <?php echo $diet_plan['Fats']; ?> g
                                    </h3>

                                    <small class="text-muted">
                                        30% of daily calories
                                    </small>
                                </div>
                            </div>

                        </div>

                        <div class="diet-note">
                            <strong>
                                <i class="fas fa-info-circle mr-1"></i>
                                Important:
                            </strong>

                            These values are estimates based on the information provided.
                            They are not a medical prescription. Individual nutritional
                            requirements can vary depending on health conditions,
                            medications and other factors.
                        </div>

                    </div>

                <?php endif; ?>

            </div>
        </div>

        <?php require_once('partials/_footer.php'); ?>

    </div>
</div>

<?php require_once('partials/_scripts.php'); ?>

</body>
</html>
