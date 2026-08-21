<?php
// index.php
if (!file_exists('config.php')) {
    die('请先运行 install.php 完成安装配置！');
}
require 'config.php';
session_start();

// 路由解析
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// 获取首页配置
$stmt = $pdo->query("SELECT * FROM home_settings LIMIT 1");
$settings = $stmt->fetch(PDO::FETCH_ASSOC);

// --- 赛事报名逻辑 ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_reg'])) {
    $eid = intval($_POST['event_id']);
    $uid = clean_input($_POST['user_id']);
    $age = intval($_POST['age']);
    $gender = clean_input($_POST['gender']);
    $qq = clean_input($_POST['qq']);
    $pdo->prepare("INSERT INTO event_registrations (event_id, user_id, age, gender, qq) VALUES (?,?,?,?,?)")->execute([$eid, $uid, $age, $gender, $qq]);
    echo "<script>alert('报名成功！');location.href='index.php?page=events';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title><?php echo $settings['game_title']; ?> - 官网</title>
    <!-- FontAwesome 图标 API -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body { background: #0b0f15; color: #fff; font-family: "Microsoft YaHei", sans-serif; margin:0; }
        a { text-decoration: none; color: inherit; }
        /* 导航栏 */
        .navbar { background: #0b0f15; padding: 15px 50px; display: flex; align-items: center; border-bottom: 2px solid #1a1f26; }
        .navbar .logo { font-size: 24px; font-weight: bold; margin-right: 40px; display: flex; align-items: center; gap: 10px; }
        .navbar .nav-links a { color: #aaa; margin: 0 15px; font-size: 16px; transition: 0.3s; }
        .navbar .nav-links a:hover, .navbar .nav-links a.active { color: #00ffa0; }
        
        .container { max-width: 1300px; margin: 30px auto; padding: 0 20px; }
        
        /* ------- 首页 ------- */
        .home-hero { display: flex; gap: 20px; height: 400px; margin-bottom: 40px; }
        .hero-left { flex: 1.5; background: #1a1f26; border-radius: 8px; overflow: hidden; cursor: pointer; position: relative; }
        .hero-left img { width: 100%; height: 100%; object-fit: cover; }
        
        .hero-right { flex: 1; background: #1a1f26; padding: 30px; border-radius: 8px; display: flex; flex-direction: column; justify-content: space-between; }
        .hero-title { font-size: 36px; font-weight: bold; }
        .hero-btns { display: flex; gap: 15px; margin-top: 20px; }
        .btn-download { background: #00ffa0; color: #000; padding: 12px 30px; border-radius: 4px; font-weight: bold; display: flex; align-items: center; gap: 10px; border: 2px solid #00ffa0; } /* 仿图2 */
        .btn-qq { background: #000; color: #fff; padding: 12px 25px; border-radius: 4px; border: 1px solid #666; }

        /* 首页底部三栏 (仿图4) */
        .home-bottom { display: flex; gap: 20px; }
        .bottom-box { flex: 1; background: #161b22; border: 1px solid #262d36; border-radius: 8px; padding: 20px; }
        .box-header { font-weight: bold; display: flex; justify-content: space-between; border-bottom: 1px solid #262d36; padding-bottom: 10px; margin-bottom: 15px; }
        .news-list li { list-style: none; padding: 10px 0; border-bottom: 1px solid #1a1f26; display: flex; justify-content: space-between; }
        .news-list a:hover { color: #00ffa0; }
        .view-more-btn { display: block; text-align: center; border: 1px solid #00ffa0; color: #00ffa0; padding: 8px 0; margin-top: 15px; border-radius: 4px; transition: 0.3s; }
        .view-more-btn:hover { background: #00ffa0; color: #000; }

        /* ------- 新闻中心 (仿图3) ------- */
        .news-header { display: flex; align-items: center; border-bottom: 1px solid #1a1f26; padding-bottom: 15px; margin-bottom: 20px; }
        .news-header h1 { font-size: 28px; margin:0; display:flex; align-items:center; gap:10px; }
        .news-tabs { margin-left: 40px; display: flex; gap: 30px; }
        .news-tabs a { color: #666; padding-bottom: 16px; }
        .news-tabs a.active { color: #00ffa0; border-bottom: 2px solid #00ffa0; }
        
        .news-content { background: #1a1f26; border-radius: 8px; min-height: 300px; padding: 20px; }
        .news-item { border-bottom: 1px solid #262d36; padding: 15px 0; }
        
        .pagination { display: flex; justify-content: center; gap: 10px; margin-top: 20px; align-items: center; }
        .pagination a, .pagination span { border: 1px solid #1a1f26; padding: 5px 12px; border-radius: 4px; }
        .pagination .active { background: #00ffa0; color: #000; border-color: #00ffa0; }

        /* ------- 赛事中心 ------- */
        .event-card { background: #161b22; border: 1px solid #262d36; border-radius: 8px; padding: 20px; margin-bottom: 15px; display: flex; justify-content: space-between; align-items: center; }
        .btn-reg { background: #ff9800; color: #000; border: none; padding: 8px 20px; border-radius: 4px; font-weight: bold; cursor: pointer; }
        
        /* 报名弹窗 */
        #regModal { display: none; position: fixed; top:0; left:0; width:100%; height:100%; background: rgba(0,0,0,0.8); justify-content: center; align-items: center; z-index: 999; }
        .modal-box { background: #161b22; padding: 30px; border: 1px solid #333; border-radius: 8px; width: 350px; }
        .modal-box input { width: 100%; margin-bottom: 15px; padding: 10px; background: #0b0f15; border: 1px solid #333; color: #fff; box-sizing: border-box; }
        .modal-box button { background: #00ffa0; width: 100%; border: none; padding: 10px; font-weight: bold; cursor: pointer; }

        @media (max-width: 768px) { .home-hero, .home-bottom, .news-header { flex-direction: column; } }
    </style>
</head>
<body>
    <!-- 导航栏 -->
    <div class="navbar">
        <div class="logo"><i class="fas fa-gamepad"></i> 八宝粥行动</div>
        <div class="nav-links">
            <a href="index.php?page=home" class="<?php echo $page=='home'?'active':''; ?>">首页</a>
            <a href="index.php?page=news" class="<?php echo $page=='news'?'active':''; ?>">新闻资讯</a>
            <a href="index.php?page=events" class="<?php echo $page=='events'?'active':''; ?>">赛事中心</a>
            <a href="index.php?page=about" class="<?php echo $page=='about'?'active':''; ?>">游戏介绍</a>
            <a href="<?php echo $settings['qq_group_link']; ?>" target="_blank">社区中心</a>
        </div>
    </div>

    <div class="container">
        
        <?php if ($page == 'home'): ?>
        <!-- ================= 首页 ================= -->
        <div class="home-hero">
            <div class="hero-left" onclick="window.location.href='index.php?page=news'">
                <?php 
                $banner = $pdo->query("SELECT * FROM banners LIMIT 1")->fetch();
                if($banner): ?>
                    <img src="<?php echo $banner['image_url']; ?>" alt="Banner">
                <?php else: ?>
                    <div style="display:flex; justify-content:center; align-items:center; height:100%; color:#555;">暂无轮播图(去后台设置)</div>
                <?php endif; ?>
            </div>
            <div class="hero-right">
                <h1 class="hero-title"><?php echo $settings['game_title']; ?></h1>
                <div style="flex-grow:1;"></div>
                <div class="hero-btns">
                    <a href="<?php echo $settings['download_link']; ?>" class="btn-download"><i class="fas fa-download"></i> 下载游戏</a>
                    <a href="<?php echo $settings['qq_group_link']; ?>" class="btn-qq"><i class="fab fa-qq"></i> 加入Q群</a>
                </div>
            </div>
        </div>

        <div class="home-bottom">
            <div class="bottom-box">
                <div class="box-header"><span><i class="fas fa-star" style="color:#ffc107;"></i> 热门活动</span><a href="index.php?page=news" style="font-size:12px;color:#666;">+更多</a></div>
                <ul class="news-list">
                    <?php 
                    $sql = "SELECT * FROM news WHERE category='公告' ORDER BY created_at DESC LIMIT 5";
                    foreach($pdo->query($sql) as $row): 
                    ?>
                    <li><a href="index.php?page=news"><?php echo $row['title']; ?></a> <span style="color:#666;font-size:12px;"><?php echo date('m-d', strtotime($row['created_at'])); ?></span></li>
                    <?php endforeach; ?>
                </ul>
                <a href="index.php?page=news" class="view-more-btn">点击查看更多官方资讯 ></a>
            </div>
            
            <div class="bottom-box">
                <div class="box-header"><span><i class="fas fa-desktop" style="color:#00bcd4;"></i> 配置需求</span></div>
                <div style="line-height:1.8;color:#ccc;"><?php echo $settings['pc_config']; ?></div>
            </div>
            
            <div class="bottom-box">
                <div class="box-header"><span><i class="fas fa-headset" style="color:#ff9800;"></i> 联系客服</span></div>
                <div style="line-height:1.8;color:#ccc;"><?php echo $settings['contact_info']; ?></div>
            </div>
        </div>
        <?php endif; ?>


        <?php if ($page == 'news'): ?>
        <!-- ================= 新闻中心 ================= -->
        <?php 
        $cat = isset($_GET['cat']) ? $_GET['cat'] : '最新';
        $page_no = isset($_GET['p']) ? max(1, intval($_GET['p'])) : 1;
        $limit = 10; $offset = ($page_no - 1) * $limit;
        
        $sql_cnt = "SELECT COUNT(*) FROM news WHERE 1=1";
        $sql_data = "SELECT * FROM news WHERE 1=1";
        
        if ($cat != '最新') {
            $sql_cnt .= " AND category='$cat'";
            $sql_data .= " AND category='$cat'";
        }
        $total = $pdo->query($sql_cnt)->fetchColumn();
        $total_pages = ceil($total / $limit);
        $sql_data .= " ORDER BY created_at DESC LIMIT $offset, $limit";
        $news_list = $pdo->query($sql_data)->fetchAll();
        ?>
        
        <div class="news-header">
            <h1><i class="fas fa-chevron-left" style="background:#161b22;padding:10px;border-radius:4px;cursor:pointer;" onclick="history.back()"></i> 新闻资讯</h1>
            <div class="news-tabs">
                <a href="index.php?page=news" class="<?php echo $cat=='最新'?'active':''; ?>">最新</a>
                <a href="index.php?page=news&cat=公告" class="<?php echo $cat=='公告'?'active':''; ?>">公告</a>
                <a href="index.php?page=news&cat=赛事" class="<?php echo $cat=='赛事'?'active':''; ?>">赛事</a>
            </div>
        </div>

        <div class="news-content">
            <?php if($news_list): ?>
                <?php foreach($news_list as $n): ?>
                <div class="news-item">
                    <h3 style="margin:0 0 5px 0;"><?php echo $n['title']; ?></h3>
                    <div style="color:#777;font-size:14px;margin-bottom:10px;"><?php echo date('Y-m-d H:i', strtotime($n['created_at'])); ?></div>
                    <div style="color:#ccc;line-height:1.6;"><?php echo mb_substr(strip_tags($n['content']), 0, 120); ?>...</div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="display:flex; justify-content:center; align-items:center; height:300px; color:#555;">暂无相关新闻...</div>
            <?php endif; ?>
        </div>

        <?php if($total_pages > 1): ?>
        <div class="pagination">
            <a href="?page=news&cat=<?php echo $cat; ?>&p=<?php echo max(1, $page_no-1); ?>"><i class="fas fa-chevron-left"></i> 上一页</a>
            <?php 
            $start = max(1, $page_no - 2); $end = min($total_pages, $page_no + 2);
            for($i=$start; $i<=$end; $i++): 
            ?>
                <a href="?page=news&cat=<?php echo $cat; ?>&p=<?php echo $i; ?>" class="<?php echo $i==$page_no?'active':''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if($end < $total_pages) echo "<span>...</span><a href='?page=news&cat=$cat&p=$total_pages'>$total_pages</a>"; ?>
            <a href="?page=news&cat=<?php echo $cat; ?>&p=<?php echo min($total_pages, $page_no+1); ?>">下一页 <i class="fas fa-chevron-right"></i></a>
        </div>
        <?php endif; ?>
        <?php endif; ?>


        <?php if ($page == 'events'): ?>
        <!-- ================= 赛事中心 ================= -->
        <h2 style="border-bottom: 2px solid #00ffa0; padding-bottom: 10px; display: inline-block;">赛事中心</h2>
        <?php 
        $events = $pdo->query("SELECT * FROM events ORDER BY id DESC")->fetchAll();
        if(!$events): 
        ?>
            <div style="border:1px solid #333; padding:40px; text-align:center; color:#666; margin-top:20px;">当前没有比赛</div>
        <?php else: ?>
            <?php foreach($events as $e): ?>
            <div class="event-card">
                <div>
                    <h3 style="margin:0 0 5px 0;"><?php echo $e['title']; ?></h3>
                    <p style="margin:0; color:#aaa;"><i class="far fa-clock"></i> 时间: <?php echo $e['event_time']; ?> | <i class="fas fa-gift"></i> 奖励: <?php echo $e['reward']; ?></p>
                </div>
                <button class="btn-reg" onclick="openReg(<?php echo $e['id']; ?>)">报名比赛</button>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
        <?php endif; ?>


        <?php if ($page == 'about'): ?>
        <!-- ================= 游戏介绍 ================= -->
        <?php 
        $about = $pdo->query("SELECT * FROM about_info LIMIT 1")->fetch();
        $authors = explode(',', $about['authors']);
        ?>
        <div style="background:#161b22; padding:30px; border-radius:8px; border:1px solid #262d36;">
            <h2><i class="fas fa-info-circle" style="color:#00ffa0;"></i> 关于游戏</h2>
            <div style="color:#ccc; line-height:1.8; margin-top:20px; border-top:1px solid #262d36; padding-top:20px;">
                <?php echo nl2br($about['content']); ?>
            </div>
            <h3 style="margin-top:30px;">开发团队</h3>
            <div style="display:flex; gap:20px; color:#aaa;">
                <?php foreach($authors as $a): ?>
                <div style="background:#0b0f15; padding:10px 20px; border-radius:4px; border:1px solid #333;"><?php echo $a; ?></div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    </div>

    <!-- ================= 报名弹窗 ================= -->
    <div id="regModal">
        <div class="modal-box">
            <h3 style="margin-top:0;text-align:center;">填写报名信息</h3>
            <form method="post" action="index.php?page=events">
                <input type="hidden" name="event_id" id="modal_event_id">
                <input type="text" name="user_id" placeholder="请输入游戏ID" required>
                <input type="number" name="age" placeholder="请输入年龄" required>
                <input type="text" name="gender" placeholder="请输入性别" required>
                <input type="text" name="qq" placeholder="请输入QQ号" required>
                <button type="submit" name="submit_reg">提 交 报 名</button>
            </form>
            <button onclick="document.getElementById('regModal').style.display='none'" style="background:#555;color:#fff;margin-top:10px;">取消</button>
        </div>
    </div>
    <script>
        function openReg(id) { document.getElementById('modal_event_id').value = id; document.getElementById('regModal').style.display = 'flex'; }
    </script>
</body>
</html>