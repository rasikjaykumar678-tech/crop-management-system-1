<!DOCTYPE html>
<html>
<?php include ('header.php'); ?>

<body class="bg-white" id="top">

<?php include ('nav.php'); ?>

<section class="section section-shaped section-lg">
    <div class="shape shape-style-1 shape-primary">
        <span></span><span></span><span></span><span></span><span></span>
        <span></span><span></span><span></span><span></span><span></span>
    </div>

<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto text-center">
            <span class="badge badge-danger badge-pill mb-3">Prediction</span>
        </div>
    </div>
    
    <div class="row row-content">
        <div class="col-md-12 mb-3">
            <div class="card text-white bg-gradient-success mb-3">
                <form role="form" action="#" method="post">  
                    <div class="card-header">
                        <span class="text-info display-4">Yield Prediction</span>    
                    </div>

                    <div class="card-body text-dark">
                        <table class="table table-striped table-hover table-bordered bg-gradient-white text-center display" id="myTable">
                            <thead>
                                <tr class="font-weight-bold text-default">
                                    <th><center>State</center></th>
                                    <th><center>District</center></th>
                                    <th><center>Season</center></th>
                                    <th><center>Crop</center></th>
                                    <th><center>Area</center></th>
                                    <th><center>Prediction</center></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="text-center">
                                    <td>
                                        <div class="form-group">
                                            <select id="state" name="state" class="form-control" required>
                                                <option value="">Select State</option>
                                                <option value="Karnataka">Karnataka</option>
                                                <option value="Maharashtra">Maharashtra</option>
                                                <option value="Tamil Nadu">Tamil Nadu</option>
                                                <option value="Uttar Pradesh">Uttar Pradesh</option>
                                            </select>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="form-group">
                                            <select id="district" name="district" class="form-control" required>
                                                <option value="">Select a district</option>
                                            </select>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="form-group">
                                            <select name="Season" class="form-control" id="season" required>
                                                <option value="">Select Season...</option>
                                                <option value="Kharif">Kharif</option>
                                                <option value="Rabi">Rabi</option>
                                                <option value="Summer">Summer</option>
                                                <option value="WholeYear">Whole Year</option>
                                            </select>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="form-group">
                                            <select id="crop" class="form-control" name="crops" required>
                                                <option value="">Select crop</option>
                                            </select>
                                        </div>
                                    </td>

                                    <td>
                                        <div class="form-group">
                                            <input type="number" step=0.01 name="area" placeholder="Area in Hectares" required class="form-control">
                                        </div>
                                    </td>

                                    <td>
                                        <center>
                                            <div class="form-group">
                                                <button type="submit" value="Yield" name="Yield_Predict" class="btn btn-success btn-submit">Predict</button>
                                            </div>
                                        </center>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>

            <div class="card text-white bg-gradient-success mb-3">
                <div class="card-header">
                    <span class="text-success display-4">Result</span>                    
                </div>
                <h4>
                    <?php 
                    if(isset($_POST['Yield_Predict'])){
                        $state = trim($_POST['state']);
                        $district = trim($_POST['district']);
                        $season = trim($_POST['Season']);
                        $crops = trim($_POST['crops']);
                        $area = trim($_POST['area']);

                        // Secure arguments using escapeshellarg()
                        $Jstate = escapeshellarg($state);
                        $Jdistrict = escapeshellarg($district);
                        $Jseason = escapeshellarg($season);
                        $Jcrops = escapeshellarg($crops);
                        $Jarea = escapeshellarg($area);

                        // Full Python path (Modify if needed)
                        $pythonPath = "C:\\Users\\admin\\AppData\\Local\\Programs\\Python\\Python39\\python.exe";
                        $scriptPath = "ML/yield_prediction/yield_prediction.py";

                        // Command execution
                        $command = "$pythonPath $scriptPath $Jstate $Jdistrict $Jseason $Jcrops $Jarea";
                        $output = shell_exec($command);

                        // Handle empty output
                        if (empty($output)) {
                            $output = "N/A";
                        }

                        // Display result with "Quintal"
                        echo "Predicted crop yield (in Quintal) is: " . $output . " Quintal";
                    }
                    ?>
                </h4>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById("state").addEventListener("change", function() {
    const stateDropdown = document.getElementById('state');
    const districtDropdown = document.getElementById('district');

    const districtData = {
        "Karnataka": ["Bagalkot", "Bangalore Rural", "Belgaum", "Bellary", "Mysore"],
        "Maharashtra": ["Mumbai", "Pune", "Nagpur", "Nashik", "Aurangabad"],
        "Tamil Nadu": ["Chennai", "Coimbatore", "Madurai", "Salem", "Tiruchirapalli"],
        "Uttar Pradesh": ["Lucknow", "Kanpur", "Varanasi", "Agra", "Meerut"]
    };

    const selectedState = stateDropdown.value;
    districtDropdown.innerHTML = '<option value="">Select a district</option>';

    if (selectedState in districtData) {
        for (const district of districtData[selectedState]) {
            const option = document.createElement('option');
            option.value = district;
            option.text = district;
            districtDropdown.appendChild(option);
        }
    }
});

document.getElementById("season").addEventListener("change", function() {
    const seasonDropdown = document.getElementById('season');
    const cropDropdown = document.getElementById('crop');

    const cropData = {
        "Kharif": ["Rice", "Maize", "Bajra", "Jowar", "Cotton", "Groundnut", "Soybean"],
        "Rabi": ["Wheat", "Barley", "Mustard", "Peas", "Gram"],
        "Summer": ["Watermelon", "Muskmelon", "Cucumber", "Bitter Gourd", "Pumpkin"],
        "WholeYear": ["Sugarcane", "Banana", "Coconut", "Papaya", "Guava"]
    };

    const selectedSeason = seasonDropdown.value;
    cropDropdown.innerHTML = '<option value="">Select crop</option>';

    if (selectedSeason in cropData) {
        for (const crop of cropData[selectedSeason]) {
            const option = document.createElement('option');
            option.value = crop;
            option.text = crop;
            cropDropdown.appendChild(option);
        }
    }
});
</script>

<?php require("footer.php"); ?>

</body>
</html>
