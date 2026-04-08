<?php
$errors = [];
$name     = '';
$age      = '';
$tel      = '';
$email    = '';
$address  = '';
$question = '';
$gender   = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name     = $_POST["name"] ?? '';
  $age      = $_POST["age"] ?? '';
  $tel      = $_POST["tel"] ?? '';
  $email    = $_POST["email"] ?? '';
  $address  = $_POST["address"] ?? '';
  $question = $_POST["question"] ?? '';
  $gender   = $_POST["gender"] ?? '';

  if (!preg_match('/^[ぁ-んァ-ヶー一-龥々a-zA-Z\s]+$/u', $name)) {
      $errors[] = '名前はひらがな、カタカナ、漢字、英字のみで入力してください。';
  }

  if (!is_numeric($age) || $age < 0 || $age > 150) {
      $errors[] = '年齢は0～150の間で入力してください。';
  }

  if (!preg_match('/^[0-9\-]+$/', $tel)) {
      $errors[] = '電話番号は半角数字とハイフンのみで入力してください。';
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $errors[] = 'メールアドレスの形式が正しくありません';
  }

  if (!preg_match('/^[ぁ-んァ-ヶー一-龥々a-zA-Z0-9０-９\-\s]+$/u', $address)) {
      $errors[] = '住所はひらがな、カタカナ、漢字、英字、数字、のみで入力してください。';
  }
}
?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>入力内容確認</title>
</head>
<body>
    <h1>入力内容確認</h1>

    <?php if ($_SERVER["REQUEST_METHOD"] === "POST"): ?>
        <?php if (!empty($errors)): ?>
            <div style="color: red;">
                <h2>入力エラーがあります</h2>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" onclick="history.back()" class="submit-btn" style="background-color: #007bff;">
        入力画面に戻って修正する</button>
            </div>
        <?php else: ?>
            <p>名前：<?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>年齢：<?php echo htmlspecialchars($age, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>電話番号：<?php echo htmlspecialchars($tel, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>メールアドレス：<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>住所：<?php echo htmlspecialchars($address, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>質問：<?php echo htmlspecialchars($question, ENT_QUOTES, 'UTF-8'); ?></p>
            <p>性別：
                <?php 
                if ($gender === 'male') {
                    echo '男性';
                } elseif ($gender === 'female') {
                    echo '女性';
                } else {
                    echo htmlspecialchars($gender, ENT_QUOTES, 'UTF-8');
                }
                ?>
            </p>
        <?php endif; ?>
    <?php else: ?>
        <p>直接アクセスされました。フォームから入力してください。</p>
    <?php endif; ?>
</body>
</html>