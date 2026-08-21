<?php
// admin.php
require 'config.php';
session_start();

// 后台登录逻辑
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login_pwd'])) {
        $input_pwd = md5($_POST['login_pwd']);
        $stmt = $pdo->query("SELECT password FROM admin LIMIT 1");
        $db_pwd = $stmt->fetchColumn();
        if ($input_pwd === $db_pwd) {
            $_SESSION['admin_logged_in'] = true;
        } else {
            $error = "密码错误！";
        }
    }
    if (!isset($_SESSION['admin_logged_in'])) {
        echo '<div style="background:#0b0f15;color:#fff;height:100vh;display:flex;justify-content:center;align-items:center;">
            <form method="post" style="background:#161b22;padding:30px;border:1px solid #333;border-radius:8px;width:300px;text-align:center;">
                <h2>后台登录</h2>
                <input type="password" name="login_pwd" placeholder="输入密码" style="width:100%;padding:10px;margin:15px 0;background:#111;border:1px solid #444;color:#fff;">
                <button type="submit" style="background:#00ffa0;border:none;padding:10px;width:100%;font-weight:bold;">登录</button>
                ' . (isset($error) ? "<p style='color:red;'>$error</p>" : "") . '
            </form>
        </div>';
        exit;
    }
}

// 操作处理
$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

// 表单提交处理
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action == 'home') {
        $title = $_POST['title']; $dl = $_POST['download']; $qq = $_POST['qq']; $pc = $_POST['pc']; $contact = $_POST['contact'];
        $pdo->exec("UPDATE home_settings SET game_title='$title', download_link='$dl', qq_group_link='$qq', pc_config='$pc', contact_info='$contact'");
        if (!empty($_FILES['banner_img']['name'])) {
            $target = "uploads/" . basename($_FILES['banner_img']['name']);
            move_uploaded_file($_FILES['banner_img']['tmp_name'], $target);
            $pdo->exec("DELETE FROM banners"); // 只保留最新一张
            $pdo->exec("INSERT INTO banners (image_url) VALUES ('$target')");
        }
        echo "<script>alert('保存成功！');location.href='admin.php?action=home';</script>";
    }
    if ($action == 'news') {
        if (isset($_POST['add_news'])) {
            $cat = $_POST['cat']; $title = $_POST['title']; $content = $_POST['content'];
            $pdo->exec("INSERT INTO news (category, title, content) VALUES ('$cat', '$title', '$content')");
            echo "<script>alert('发布成功！');location.href='admin.php?action=news';</script>";
        }
        if (isset($_POST['del_news'])) {
            $pdo->exec("DELETE FROM news WHERE id=" . intval($_POST['id']));
            echo "<script>alert('删除成功！');location.href='admin.php?action=news';</script>";
        }
    }
    if ($action == 'events') {
        if (isset($_POST['add_event'])) {
            $title = $_POST['title']; $time = $_POST['time']; $reward = $_POST['reward'];
            $pdo->exec("INSERT INTO events (title, event_time, reward) VALUES ('$title', '$time', '$reward')");
            echo "<script>alert('比赛发布成功！');location.href='admin.php?action=events';</script>";
        }
    }
    if ($action == 'about') {
        $content = $_POST['content']; $authors = $_POST['authors'];
        $pdo->exec("UPDATE about_info SET content='$content', authors='$authors'");
        echo "<script>alert('保存成功！');location.href='admin.php?action=about';</script>";
    }
    if ($action == 'community') {
        $link = $_POST['community_link'];
        $pdo->exec("UPDATE home_settings SET qq_group_link='$link'");
        echo "<script>alert('链接已更新！');location.href='admin.php?action=community';</script>";
    }
}

// 简单的后台UI
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>八宝粥行动 管理后台</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #0b0f15; color: #fff; font-family: sans-serif; margin: 0; display: flex; }
        .sidebar { width: 220px; background: #161b22; height: 100vh; padding: 20px 0; border-right: 1px solid #262d36; position: fixed; }
        .sidebar h2 { text-align: center; border-bottom: 1px solid #262d36; padding-bottom: 15px; margin-top:0; }
        .sidebar a { display: block; padding: 15px 25px; color: #aaa; text-decoration: none; transition: 0.3s; border-left: 3px solid transparent; }
        .sidebar a:hover, .sidebar a.active { background: #1a1f26; color: #00ffa0; border-left-color: #00ffa0; }
        .main { margin-left: 220px; flex: 1; padding: 30px; }
        .card { background: #161b22; border: 1px solid #262d36; border-radius: 8px; padding: 20px; margin-bottom: 20px; }
        input, textarea, select { width: 100%; padding: 10px; background: #0b0f15; border: 1px solid #333; color: #fff; margin-bottom: 15px; box-sizing: border-box; border-radius: 4px; }
        button { background: #00ffa0; border: none; padding: 10px 25px; font-weight: bold; border-radius: 4px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #262d36; padding: 10px; text-align: left; }
        th { background: #1a1f26; }
        .btn-danger { background: #ff4444; color: #fff; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h2><i class="fas fa-cogs"></i> 管理面板</h2>
        <a href="admin.php?action=dashboard" class="<?php echo $action=='dashboard'?'active':''; ?>"><i class="fas fa-tachometer-alt"></i> 仪表盘</a>
        <a href="admin.php?action=home" class="<?php echo $action=='home'?'active':''; ?>"><i class="fas fa-home"></i> 管理首页</a>
        <a href="admin.php?action=news" class="<?php echo $action=='news'?'active':''; ?>"><i class="fas fa-newspaper"></i> 管理新闻中心</a>
        <a href="admin.php?action=events" class="<?php echo $action=='events'?'active':''; ?>"><i class="fas fa-trophy"></i> 管理赛事中心</a>
        <a href="admin.php?action=about" class="<?php echo $action=='about'?'active':''; ?>"><i class="fas fa-info-circle"></i> 管理游戏介绍</a>
        <a href="admin.php?action=community" class="<?php echo $action=='community'?'active':''; ?>"><i class="fas fa-link"></i> 管理社区中心</a>
        <a href="admin.php?action=logout" style="color:#ff4444;margin-top:50px;"><i class="fas fa-sign-out-alt"></i> 退出登录</a>
    </div>

    <div class="main">
        <?php if($action == 'logout') { session_destroy(); echo "<script>alert('已退出');location.href='admin.php';</script>"; } ?>

        <?php if($action == 'dashboard'): ?>
            <h2>仪表盘 <span style="font-size:14px;font-weight:normal;color:#aaa;">欢迎回来，管理员</span></h2>
            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:20px; margin-top:20px;">
                <div class="card"><h3>新闻总数</h3><p style="font-size:24px;color:#00ffa0;"><?php echo $pdo->query("SELECT COUNT(*) FROM news")->fetchColumn(); ?></p></div>
                <div class="card"><h3>赛事总数</h3><p style="font-size:24px;color:#ff9800;"><?php echo $pdo->query("SELECT COUNT(*) FROM events")->fetchColumn(); ?></p></div>
                <div class="card"><h3>报名总人数</h3><p style="font-size:24px;color:#ffc107;"><?php echo $pdo->query("SELECT COUNT(*) FROM event_registrations")->fetchColumn(); ?></p></div>
            </div>
        <?php endif; ?>

        <?php if($action == 'home'): 
            $home = $pdo->query("SELECT * FROM home_settings LIMIT 1")->fetch();
        ?>
            <h2>管理首页</h2>
            <div class="card">
                <form method="post" enctype="multipart/form-data">
                    <label>游戏标题</label><input type="text" name="title" value="<?php echo $home['game_title']; ?>">
                    <label>下载游戏链接</label><input type="text" name="download" value="<?php echo $home['download_link']; ?>">
                    <label>首页左侧轮播图 (上传新图片替换)</label><input type="file" name="banner_img">
                    <label>PC配置需求 (支持HTML)</label><textarea name="pc" rows="4"><?php echo $home['pc_config']; ?></textarea>
                    <label>联系客服信息 (支持HTML)</label><textarea name="contact" rows="4"><?php echo $home['contact_info']; ?></textarea>
                    <button type="submit">保存首页设置</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if($action == 'news'): ?>
            <h2>管理新闻中心</h2>
            <div class="card">
                <h3>发布新新闻</h3>
                <form method="post">
                    <label>分类</label>
                    <select name="cat"><option value="公告">公告</option><option value="赛事">赛事</option></select>
                    <label>标题</label><input type="text" name="title" required>
                    <label>内容</label><textarea name="content" rows="6" required></textarea>
                    <button type="submit" name="add_news">发布新闻</button>
                </form>
            </div>
            <div class="card">
                <h3>已发布列表</h3>
                <table>
                    <tr><th>ID</th><th>分类</th><th>标题</th><th>时间</th><th>操作</th></tr>
                    <?php foreach($pdo->query("SELECT * FROM news ORDER BY id DESC") as $n): ?>
                    <tr>
                        <td><?php echo $n['id']; ?></td>
                        <td><?php echo $n['category']; ?></td>
                        <td><?php echo $n['title']; ?></td>
                        <td><?php echo date('Y-m-d', strtotime($n['created_at'])); ?></td>
                        <td>
                            <form method="post" onsubmit="return confirm('确定删除吗？');" style="margin:0;">
                                <input type="hidden" name="id" value="<?php echo $n['id']; ?>">
                                <button type="submit" name="del_news" class="btn-danger" style="padding:5px 10px;font-size:12px;">删除</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>

        <?php if($action == 'events'): ?>
            <h2>管理赛事中心</h2>
            <div class="card">
                <h3>发布新比赛</h3>
                <form method="post">
                    <label>比赛名称</label><input type="text" name="title" required>
                    <label>比赛时间</label><input type="text" name="time" placeholder="例如：2026年8月15日" required>
                    <label>比赛奖励</label><input type="text" name="reward" required>
                    <button type="submit" name="add_event">发布比赛</button>
                </form>
            </div>
            <div class="card">
                <h3>已发布比赛及报名人员</h3>
                <?php foreach($pdo->query("SELECT * FROM events ORDER BY id DESC") as $e): ?>
                <div style="border:1px solid #262d36;padding:15px;margin-bottom:15px;border-radius:4px;">
                    <h4 style="margin:0;"><?php echo $e['title']; ?></h4>
                    <p style="color:#aaa;font-size:14px;">时间: <?php echo $e['event_time']; ?> | 奖励: <?php echo $e['reward']; ?></p>
                    <button onclick="document.getElementById('regs_<?php echo $e['id']; ?>').style.display='block'" style="padding:5px 15px;">查看报名人员</button>
                    <div id="regs_<?php echo $e['id']; ?>" style="display:none;margin-top:10px;">
                        <table>
                            <tr><th>ID</th><th>年龄</th><th>性别</th><th>QQ</th><th>报名时间</th></tr>
                            <?php 
                            $regs = $pdo->prepare("SELECT * FROM event_registrations WHERE event_id=?");
                            $regs->execute([$e['id']]);
                            if($regs->rowCount() > 0):
                                while($r = $regs->fetch()): 
                            ?>
                            <tr>
                                <td><?php echo $r['user_id']; ?></td>
                                <td><?php echo $r['age']; ?></td>
                                <td><?php echo $r['gender']; ?></td>
                                <td><?php echo $r['qq']; ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($r['created_at'])); ?></td>
                            </tr>
                            <?php endwhile; else: ?>
                            <tr><td colspan="5" style="color:#aaa;">暂无报名</td></tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if($action == 'about'): 
            $about = $pdo->query("SELECT * FROM about_info LIMIT 1")->fetch();
        ?>
            <h2>管理游戏介绍</h2>
            <div class="card">
                <form method="post">
                    <label>游戏简介内容</label><textarea name="content" rows="6"><?php echo $about['content']; ?></textarea>
                    <label>作者信息 (3个人，请用英文逗号隔开)</label><input type="text" name="authors" value="<?php echo $about['authors']; ?>">
                    <button type="submit">保存设置</button>
                </form>
            </div>
        <?php endif; ?>

        <?php if($action == 'community'): 
            $home = $pdo->query("SELECT * FROM home_settings LIMIT 1")->fetch();
        ?>
            <h2>管理社区中心</h2>
            <div class="card">
                <form method="post">
                    <label>点击导航栏“社区中心”跳转的链接</label>
                    <input type="text" name="community_link" value="<?php echo $home['qq_group_link']; ?>">
                    <button type="submit">更新跳转链接</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>