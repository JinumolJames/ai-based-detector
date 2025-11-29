<?php
$plain = "648422";
$hash = '$2y$10$c0HsAqhDp25rwtinfVN40ufzVm5zhPTDbhkvTdrFTh0XqJ3/94xN6';

if (password_verify($plain, $hash)) {
    echo "✅ Password matches!";
} else {
    echo "❌ Password does NOT match!";
}
?>
