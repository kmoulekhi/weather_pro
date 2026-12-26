<?php
// Load PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer autoloader
require 'vendor/autoload.php';

require'vendor/phpmailer/phpmailer/src/Exception.php';
require'vendor/phpmailer/phpmailer/src/PHPMailer.php';
require'vendor/phpmailer/phpmailer/src/SMTP.php';

// Function to fetch weather data using file_get_contents
// function fetchWeatherData($location)
// {
//     $weatherApiKey = 'placeholder'; //  Weather API key
//     $url = "https://api.weatherapi.com/v1/current.json?key={$weatherApiKey}&q={$location}";

//     // Make HTTP request to the weather API
//     $response = file_get_contents($url);

//     // Parse JSON response
//     $weatherData = json_decode($response, true);

//     return $weatherData;
// }
// Function to fetch weather data using file_get_contents
function fetchWeatherData($location)
{

    $weatherApiKey = '0dcc0217b2244e78888154028242604'; // Weather API key
    $cleanLocation = trim($location);
    $url = "https://api.weatherapi.com/v1/current.json?key=" . urlencode($weatherApiKey) . "&q=" . urlencode($cleanLocation);


    // Make HTTP request to the weather API
    $response = @file_get_contents($url);
    if ($response === false) {
        return null;
    }

    // Parse JSON response
    $weatherData = json_decode($response, true);

    return $weatherData;
}

// Main script logic

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve location and email from form submission
    $location = isset($_POST['location']) ? $_POST['location'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';

    // Fetch weather data for the location
    $weatherData = fetchWeatherData($location);

    if ($weatherData !== null && isset($weatherData['current'])) {
        // Extract weather details
        $temperature = $weatherData['current']['temp_c'];
        $humidity = $weatherData['current']['humidity'];
        $condition = $weatherData['current']['condition']['text'];

        // Compose weather summary
       // Extract weather details
$temperature = isset($weatherData['current']['temp_c']) ? $weatherData['current']['temp_c'] : 'N/A';
$humidity = isset($weatherData['current']['humidity']) ? $weatherData['current']['humidity'] : 'N/A';
$condition = isset($weatherData['current']['condition']['text']) ? $weatherData['current']['condition']['text'] : 'N/A';


// for extracting more data
$resolvedCity = $weatherData['location']['name']?? $location;
$resolvedRegion= $weatherData['location']['region']?? '';
$resolvedCountry= $weatherData['location']['country']??'';
$resolvedLabel= trim(implode(',', array_filter([$resolvedCity, $resolvedRegion,$resolvedCountry ])));

// Compose weather summary
        $weatherSummary = "Currently in $location, it's $condition with a temperature of {$temperature}°C and humidity at 
        {$humidity}%.";

        // Send weather report via email using PHPMailer
        $mail = new PHPMailer(true);
        try {
            //Server settings
            
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;

            $mail->Username   = 'xysi@gmail.com'; //  Gmail email address
            $mail->Password   = 'lqbttjwxxjeysufz'; // Gmail password
            $mail->SMTPSecure = 'tls';
            $mail->Port       = 587;

            //Recipients
            $mail->setFrom('kanakmoulekhi@gmail.com');
            $mail->addAddress($email); // Email address to send the report

            //Content
            $mail->isHTML(false);
            $mail->Subject = 'Weather Report';
            $mail->Body    = "
            Weather Summary for $location 
            Hello Dear user,
            
            hope this email finds you well. As part of our commitment to keeping you 
            informed about the weather conditions in your area, I'm pleased to provide you 
            with a summary of the recent weather patterns in  {$resolvedLabel},.


            \n\n$weatherSummary\n\n
            Please note that this summary is based on available data and forecasts, 
            and actual conditions may vary. For the most accurate and up-to-date information, 
            I recommend checking local weather updates regularly.
            Stay safe and enjoy your day.
            ";
            
            $mail->send();
            echo " <script>
            alert('Weather report sent successfully to $email');
            document.location.href = 'index.php';
             </script> ";
        } catch (Exception $e) {
            echo "Failed to send weather report. Error: {$mail->ErrorInfo}";
        }
    } else {
        // echo "Failed to fetch weather data for $location";
        $errorMessage = "Failed to fetch weather data for". htmlspecialchars($location, ENT_QUOTES, 'UTF-8');
        ?>
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <style>
                .backdrop{
                    position: fixed;
                    inset:0;
                    background: rgba(0, 0, 0, 0.45);
                    display :flex;
                    align-items: center;
                    justify-content: center;
                    font-family: system-ui, sans-serif;
    
                }
                .popup{
                    background: "#fff";
                    border-left: 5px solid "#d93025";
                    border-radius: 8px;
                    padding: 20px 24px;
                    max-width: 380px;
                    width:90%;
                    box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
                }
                .popup h3 {  margin:0 0 8px; color: "#d93025"; font-size: 18px; }
                .popup p { margin:0 0 16px; color: "#333"; font-size: 14px}
                .popup button {
                    background: "#1a73e8";
                    color: "#fff";
                    border: 0;
                    border-radius : 6px;
                    padding: 8px 14px;
                    cursor: pointer;
                }
            </style>
        </head>
        <body>
            <div class="backdrop" id="errorPopup">
                <div class="popup">
                    <h3>Lookup Failed</h3>
                    <p><?= $errorMessage ?></p>
                    <button type="button" onclick="window.location.href='send_email.php'">Close</button>
                </div>
    
            </div>
        </body>
        </html>
        <?php
            }       
        }else {
    // Redirect to index.php if accessed directly without POST request
    header('Location: index.php');
    exit;
}



