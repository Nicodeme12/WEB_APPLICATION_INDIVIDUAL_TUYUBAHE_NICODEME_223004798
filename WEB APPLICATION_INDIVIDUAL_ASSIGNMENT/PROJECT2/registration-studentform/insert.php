x_board,x_percent,x_year,
xii_board,xii_percent,xii_year,
grad_board,grad_percent,grad_year,
masters_board,masters_percent,masters_year) VALUES (
'".($_POST['first_name'] ?? '')."',
'".($_POST['last_name'] ?? '')."',
'".($_POST['day'] ?? '')."',
'".($_POST['month'] ?? '')."',
'".($_POST['year'] ?? '')."',
'".($_POST['email'] ?? '')."',
'".($_POST['mobile'] ?? '')."',
'".($_POST['gender'] ?? '')."',
'".($_POST['address'] ?? '')."',
'".($_POST['city'] ?? '')."',
'".($_POST['pin_code'] ?? '')."',
'".($_POST['state'] ?? '')."',
'".($_POST['country'] ?? '')."',
'".$hobbies."',
'".($_POST['course'] ?? '')."',

<?php
require 'db.php';

// Collect and sanitize input
$fields = [
    'first_name', 'last_name', 'day', 'month', 'year', 'email', 'mobile', 'gender',
    'address', 'city', 'pin_code', 'state', 'country', 'hobbies', 'course',
    'x_board', 'x_percent', 'x_year',
    'xii_board', 'xii_percent', 'xii_year',
    'grad_board', 'grad_percent', 'grad_year',
    'masters_board', 'masters_percent', 'masters_year'
];

$data = [];
foreach ($fields as $field) {
    if ($field === 'hobbies') {
        $data[$field] = isset($_POST['hobbies']) ? implode(",", $_POST['hobbies']) : '';
    } else {
        $data[$field] = isset($_POST[$field]) ? trim($_POST[$field]) : '';
    }
}

$sql = "INSERT INTO students (
    first_name, last_name, day, month, year, email, mobile, gender, address, city, pin_code, state, country, hobbies, course,
    x_board, x_percent, x_year,
    xii_board, xii_percent, xii_year,
    grad_board, grad_percent, grad_year,
    masters_board, masters_percent, masters_year
) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param(
    "sssssssssssssssssssssssssssss",
    $data['first_name'],
    $data['last_name'],
    $data['day'],
    $data['month'],
    $data['year'],
    $data['email'],
    $data['mobile'],
    $data['gender'],
    $data['address'],
    $data['city'],
    $data['pin_code'],
    $data['state'],
    $data['country'],
    $data['hobbies'],
    $data['course'],
    $data['x_board'],
    $data['x_percent'],
    $data['x_year'],
    $data['xii_board'],
    $data['xii_percent'],
    $data['xii_year'],
    $data['grad_board'],
    $data['grad_percent'],
    $data['grad_year'],
    $data['masters_board'],
    $data['masters_percent'],
    $data['masters_year']
);

if ($stmt->execute()) {
    echo "<div style='color:green;text-align:center;margin-top:20px;'>Data inserted successfully</div>";
} else {
    echo "<div style='color:red;text-align:center;margin-top:20px;'>Error: " . $stmt->error . "</div>";
}

$stmt->close();
$conn->close();
?>
