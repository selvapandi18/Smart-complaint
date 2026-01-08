<?php
session_start();
include 'db.php';

/* 1️⃣ Get logged-in user email */
$email = $_SESSION['email'] ?? '';
$product_id = $_POST['product_id'];

/* 2️⃣ Get form data safely */
$complaint = $_POST['complaint'] ?? '';
$product_rating = (int)($_POST['product_rating'] ?? 0);
$service_rating = (int)($_POST['service_rating'] ?? 0);
$phone = $_POST['phone'] ?? '';

/* 3️⃣ Simple NLP Sentiment Analysis */
/* 3️⃣ Advanced NLP Sentiment Analysis (Rule-based) */

$positive_words = [
    "good","great","excellent","awesome","amazing","fantastic",
    "satisfied","happy","love","liked","best","perfect",
    "nice","super","wonderful","brilliant","fast","smooth",
    "reliable","helpful","positive","pleased","thank you",
    "worth","recommended","fine","quality","easy","friendly"
];

$negative_words = [
    "bad","worst","poor","terrible","awful","slow","hate",
    "disappointed","angry","delay","broken","damage",
    "problem","issue","complaint","refund","waste",
    "useless","cheap","negative","hard","difficult",
    "not working","failed","error","rude","unhelpful"
];

$neutral_words = [
    "okay","average","normal","medium","fine","no problem",
    "nothing special","acceptable","neutral","as expected",
    "regular","standard","fair","moderate","ok"
];

$text = strtolower($complaint);

$pos_count = 0;
$neg_count = 0;
$neu_count = 0;

foreach ($positive_words as $word) {
    if (str_contains($text, $word)) {
        $pos_count++;
    }
}

foreach ($negative_words as $word) {
    if (str_contains($text, $word)) {
        $neg_count++;
    }
}

foreach ($neutral_words as $word) {
    if (str_contains($text, $word)) {
        $neu_count++;
    }
}

/* Decide sentiment */
if ($pos_count > $neg_count && $pos_count > $neu_count) {
    $sentiment = "Positive";
} elseif ($neg_count > $pos_count && $neg_count > $neu_count) {
    $sentiment = "Negative";
} else {
    $sentiment = "Neutral";
}


/* 4️⃣ Validate ratings */
if ($product_rating < 1 || $product_rating > 5) {
    die("Invalid product rating");
}
if ($service_rating < 1 || $service_rating > 5) {
    die("Invalid service rating");
}

/* 5️⃣ File upload */
$filePath = "";
if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
    if (!is_dir("uploads")) {
        mkdir("uploads");
    }
    $filePath = "uploads/" . time() . "_" . basename($_FILES['file']['name']);
    move_uploaded_file($_FILES['file']['tmp_name'], $filePath);
}

/* 6️⃣ Insert into database */
$sql = "INSERT INTO complaints 
(email,product_id, complaint, product_rating, service_rating, phone, file, sentiment)
VALUES 
('$email','$product_id', '$complaint', $product_rating, $service_rating, '$phone', '$filePath', '$sentiment')";

if ($conn->query($sql)) {
    header("Location: success.html");
    exit();
} else {
    echo "Error: " . $conn->error;
}
?>
