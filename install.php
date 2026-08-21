<?php
// install.php
if (file_exists('config.php')) {
    die('系统已安装，请删除 config.php 文件后重新安装。');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>八宝粥行动 - 网页安装程序</title>
    <style>
        body { background: #0b0f15; color: #fff; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .install-box { background: #161b22; padding: 30px; border: 1px solid #333; border-radius: 8px; width: 400px; }
        input { width: 100%; margin-bottom: 10px; padding: 10px; background: #111; border: 1px solid #333; color: #fff; box-sizing: border-box; }
        button { background: #00ffa0; border: none; width: 100%; padding: 10px; font-weight: bold; cursor: pointer; }
        h2 { text-align: center; border-bottom: 1px solid #333; padding-bottom: 15px; }
    </style>
</head>
<body>
    <div class="install-box">
        <h2>八宝粥行动 安装程序</h2>
        <form method="post">
            <p>数据库地址</p><input type="text" name="db_host" value="localhost" required>
            <p>数据库名</p><input type="text" name="db_name" value="bazhou_action" required>
            <p>数据库账号</p><input type="text" name="db_user" value="root" required>
            <p>数据库密码</p><input type="password" name="db_pass">
            <button type="submit" name="install">一键安装并配置</button>
        </form>
        <?php
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
            $host = $_POST['db_host'];
            $dbname = $_POST['db_name'];
            $user = $_POST['db_user'];
            $pass = $_POST['db_pass'];

            try {
                // 1. 连接并创建数据库
                $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $user, $pass);
                $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
                $pdo->exec("USE `$dbname`");

                // 2. 创建表
                $sql = "
                CREATE TABLE `admin` (`id` int(11) NOT NULL AUTO_INCREMENT, `password` varchar(255) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                CREATE TABLE `home_settings` (`id` int(11) NOT NULL AUTO_INCREMENT, `game_title` varchar(255) DEFAULT '八宝粥行动', `download_link` varchar(500) DEFAULT '#', `qq_group_link` varchar(500) DEFAULT '#', `pc_config` text, `contact_info` text, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                CREATE TABLE `banners` (`id` int(11) NOT NULL AUTO_INCREMENT, `image_url` varchar(500) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                CREATE TABLE `news` (`id` int(11) NOT NULL AUTO_INCREMENT, `category` enum('最新','公告','赛事') DEFAULT '最新', `title` varchar(255) NOT NULL, `content` text NOT NULL, `created_at` datetime DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                CREATE TABLE `events` (`id` int(11) NOT NULL AUTO_INCREMENT, `title` varchar(255) NOT NULL, `event_time` varchar(255) NOT NULL, `reward` varchar(255) NOT NULL, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                CREATE TABLE `event_registrations` (`id` int(11) NOT NULL AUTO_INCREMENT, `event_id` int(11) NOT NULL, `user_id` varchar(50) NOT NULL, `age` int(11) NOT NULL, `gender` varchar(10) NOT NULL, `qq` varchar(20) NOT NULL, `created_at` datetime DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                CREATE TABLE `about_info` (`id` int(11) NOT NULL AUTO_INCREMENT, `content` text, `authors` text, PRIMARY KEY (`id`)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
                ";
                $pdo->exec($sql);

                // 3. 写入初始数据 (密码是 冉染牛逼666)
                $pwd = md5('冉染牛逼666');
                $pdo->exec("INSERT INTO `admin` (`password`) VALUES ('$pwd');");
                $pdo->exec("INSERT INTO `home_settings` (`game_title`, `download_link`, `qq_group_link`, `pc_config`, `contact_info`) VALUES ('八宝粥行动', '#', '#', '系统: Win7<br>CPU: Intel/AMD Dual core<br>内存: 4GB', '客服热线: 400-683-4399');");
                $pdo->exec("INSERT INTO `about_info` (`content`, `authors`) VALUES ('这里填写游戏简介...', '作者1,作者2,作者3');");

                // 4. 生成 config.php
                $config_content = "<?php
\$host = '$host';
\$dbname = '$dbname';
\$username = '$user';
\$password = '$pass';
try {
    \$pdo = new PDO(\"mysql:host=\$host;dbname=\$dbname;charset=utf8mb4\", \$username, \$password);
    \$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException \$e) {
    die(\"数据库连接失败: \" . \$e->getMessage());
}
function clean_input(\$data) { return htmlspecialchars(stripslashes(trim(\$data))); }
?>";
                file_put_contents('config.php', $config_content);

                echo "<p style='color:#00ffa0; margin-top:15px;'>✅ 安装成功！<br><a href='index.php' style='color:#fff;'>前往网站前台</a> | <a href='admin.php' style='color:#fff;'>前往后台(密码: 冉染牛逼666)</a></p>";
            } catch (PDOException $e) {
                echo "<p style='color:#ff4444; margin-top:15px;'>❌ 安装失败: " . $e->getMessage() . "</p>";
            }
        }
        ?>
    </div>
</body>
</html>