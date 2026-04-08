<!DOCTYPE html>
<html lang="ja">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>カリキュラムSTEP4</title>
    <meta name="description" content="ページ説明文">
    <link rel="stylesheet" href="style.css">
  </head>

  <body>
    <div class="form-container">
      <h1><?php echo "フォーム入力"; ?></h1>

      <div class="form-box">
        <form action="confirm.php" method="post">

          <div class="form-group">
            <label for="name">名前：</label>
            <input type="text" id="name" name="name">
          </div>

          <div class="form-group">
            <label for="age">年齢：</label>
            <input type="number" id="age" name="age">
          </div>

          <div class="form-group">
            <label for="tel">電話番号：</label>
            <input type="tel" id="tel" name="tel">
          </div>

          <div class="form-group">
            <label for="email">メールアドレス：</label>
            <input type="email" id="email" name="email">
          </div>

          <div class="form-group">
            <label for="address">住所：</label>
            <input type="text" id="address" name="address">
          </div>

          <div class="form-group">
            <label for="question">質問：</label>
            <input type="text"id="question" name="question">
          </div>

          <div class="form-group">
            <label for="gender">性別：</label>
            <select id="gender" name="gender">
              <option value="male">男性</option>
              <option value="female">女性</option>
            </select>
          </div>

          <button type="submit" class="submit-btn">送信</button>

        </form>
      </div>
    </div>
  </body>
</html>