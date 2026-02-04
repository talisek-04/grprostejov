<?php
session_start();

// 1. CONFIGURATION
$hashed_password = trim('$2y$12$8snRQv/ecFifgFr0po7Y4eYCYjWLeup84Khm1/6EQmcdedz06UVEq');
$dataFile = 'data/site_data.json';
$uploadDir = 'images/';

// POMOCNÁ FUNKCE PRO MAZÁNÍ SLOŽEK
function deleteFolder($dir) {
    if (!file_exists($dir)) return true;
    if (!is_dir($dir)) return unlink($dir);
    foreach (scandir($dir) as $item) {
        if ($item == '.' || $item == '..') continue;
        if (!deleteFolder($dir . DIRECTORY_SEPARATOR . $item)) return false;
    }
    return rmdir($dir);
}

// 2. LOGIN LOGIC
$error = '';
if (isset($_POST['login'])) {
    if (password_verify($_POST['password'], $hashed_password)) {
        session_regenerate_id(true); 
        $_SESSION['logged_in'] = true;
    } else {
        $error = "Špatné heslo!";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit;
}

// Check Auth
if (!isset($_SESSION['logged_in'])) {
?>
    <!DOCTYPE html>
    <html lang="cs">
    <head>
        <title>Přihlášení | Administrace</title>
        <link rel="stylesheet" href="style.css">
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
        <link rel="icon" type="image/png" sizes="32x32" href="favicon.png">
    </head>
    <body style="display:flex; justify-content:center; align-items:center; height:100vh; background: #f0f2f5; margin:0; font-family: 'Inter', sans-serif;">
        <form method="post" style="background:white; padding:50px; border-radius:12px; text-align:center; box-shadow:0 10px 25px rgba(0,0,0,0.05); width:100%; max-width:400px; border: 1px solid #e1e4e8;">
            <h2 style="margin-bottom:30px; color:#1a1a1a; font-weight:700;">Vítejte v administraci</h2>
            <?php if($error): ?><p style="color:#d93025; background:#fce8e6; padding:12px; border-radius:8px; font-size:14px;"><?= $error; ?></p><?php endif; ?>
            <input type="password" name="password" placeholder="Heslo" required style="padding:14px; width:100%; margin-bottom:20px; border:1px solid #4caf50; border-radius:8px; font-size:16px; outline:none; font-family:inherit;">
            <button type="submit" name="login" class="cta-button" style="width:100%; padding:14px; font-weight:600;">PŘIHLÁSIT SE</button>
            
            <a href="index.php" style="display:inline-block; margin-top:25px; font-size:11px; font-weight:600; color:#64748b; text-decoration:none; text-transform:uppercase; letter-spacing:1px; opacity:0.7; transition:opacity 0.3s; border-bottom: 1px solid transparent;">
               <i class="fas fa-home"></i> Zpět na domovskou stránku
            </a>
        </form>
    </body>
    </html>
<?php
    exit;
}

// 3. LOGIC FOR SLUGS AND DATA LOADING
function createSlug($string) {
    $table = array('š'=>'s', 'č'=>'c', 'ř'=>'r', 'ž'=>'z', 'ý'=>'y', 'á'=>'a', 'í'=>'i', 'é'=>'e', 'ť'=>'t', 'ň'=>'n', 'ď'=>'d', 'ů'=>'u', 'ú'=>'u', 'ó'=>'o', 'Š'=>'S', 'Č'=>'C', 'Ř'=>'R', 'Ž'=>'Z', 'Ý'=>'Y', 'Á'=>'A', 'Í'=>'I', 'É'=>'E', 'Ť'=>'T', 'Ň'=>'N', 'Ď'=>'D', 'Ů'=>'U', 'Ú'=>'U', 'Ó'=>'O');
    $string = strtr($string, $table);
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9-]+/', '-', $string);
    return trim($string, '-');
}

$data = json_decode(file_get_contents($dataFile), true);
if (!$data) { $data = ['trainers' => [], 'prices' => [], 'gallery_categories' => [], 'blog_posts' => [], 'featured_ids' => []]; }

// 4. HANDLE POST REQUESTS WITH ANCHOR REDIRECTS
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $anchor = "";
    if (isset($_POST['save_prices'])) { $data['prices'] = $_POST['prices']; $anchor = "#prices"; }
    if (isset($_POST['update_trainer'])) {
        $index = $_POST['trainer_index'];
        $data['trainers'][$index]['name'] = $_POST['name'];
        $data['trainers'][$index]['bio'] = $_POST['bio'];
        if (!empty($_FILES['trainer_img']['name'])) {
            $target = $uploadDir . time() . "_" . basename($_FILES['trainer_img']['name']);
            if (move_uploaded_file($_FILES['trainer_img']['tmp_name'], $target)) { $data['trainers'][$index]['image'] = $target; }
        }
        $anchor = "#trainers";
    }
    if (isset($_POST['add_trainer'])) {
        $newTrainer = ['name' => $_POST['name'], 'bio' => $_POST['bio'], 'image' => 'images/logo.png'];
        if (!empty($_FILES['trainer_img']['name'])) {
            $target = $uploadDir . time() . "_" . basename($_FILES['trainer_img']['name']);
            if(move_uploaded_file($_FILES['trainer_img']['tmp_name'], $target)) $newTrainer['image'] = $target;
        }
        $data['trainers'][] = $newTrainer; $anchor = "#trainers";
    }
    if (isset($_POST['delete_trainer'])) { array_splice($data['trainers'], $_POST['trainer_index'], 1); $anchor = "#trainers"; }
    if (isset($_POST['add_category'])) {
        $catId = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['cat_title'])));
        $newCat = ['id' => $catId, 'title' => $_POST['cat_title'], 'desc' => '', 'cover_image' => 'images/logo.png', 'images' => []];
        if (!empty($_FILES['cat_cover']['name'])) {
            $target = $uploadDir . time() . "_" . basename($_FILES['cat_cover']['name']);
            move_uploaded_file($_FILES['cat_cover']['tmp_name'], $target); $newCat['cover_image'] = $target;
        }
        $data['gallery_categories'][] = $newCat; $anchor = "#gallery";
    }
    if (isset($_POST['update_category'])) {
        $index = $_POST['category_index'];
        $data['gallery_categories'][$index]['title'] = $_POST['cat_title'];
        if (!empty($_FILES['cat_cover']['name'])) {
            $target = $uploadDir . time() . "_" . basename($_FILES['cat_cover']['name']);
            if(move_uploaded_file($_FILES['cat_cover']['tmp_name'], $target)) { $data['gallery_categories'][$index]['cover_image'] = $target; }
        }
        $anchor = "#gallery";
    }
    if (isset($_POST['delete_category'])) {
        $folderPath = $uploadDir . 'gallery_' . $data['gallery_categories'][$_POST['category_index']]['id'];
        deleteFolder($folderPath); array_splice($data['gallery_categories'], $_POST['category_index'], 1); $anchor = "#gallery";
    }
    if (isset($_POST['upload_gallery_photos'])) {
        $catFolder = $uploadDir . 'gallery_' . $data['gallery_categories'][$_POST['category_index']]['id'] . '/';
        if (!file_exists($catFolder)) mkdir($catFolder, 0777, true);
        foreach($_FILES['photos']['tmp_name'] as $i => $tmp) {
            if ($tmp != ""){ $newPath = $catFolder . time() . "_" . $_FILES['photos']['name'][$i]; move_uploaded_file($tmp, $newPath); $data['gallery_categories'][$_POST['category_index']]['images'][] = $newPath; }
        }
        $anchor = "#gallery";
    }
    if (isset($_POST['save_blog'])) {
        $blogId = $_POST['blog_id'] ?: time();
        $slug = createSlug($_POST['blog_title']);
        $newPost = ['id' => $blogId, 'slug' => $slug, 'title' => $_POST['blog_title'], 'teaser' => $_POST['blog_teaser'], 'text' => $_POST['blog_text'], 'date' => date('d.m.Y'), 'image' => 'images/logo.png'];
        if($_POST['blog_id']) { foreach($data['blog_posts'] as $p) { if($p['id'] == $blogId) $newPost['image'] = $p['image']; } }
        $found = false; foreach ($data['blog_posts'] as $key => $post) { if ($post['id'] == $blogId) { $data['blog_posts'][$key] = $newPost; $found = true; break; } }
        if (!$found) $data['blog_posts'][] = $newPost; $anchor = "#blog";
    }
    if (isset($_POST['save_featured'])) { $data['featured_ids'] = $_POST['featured']; $anchor = "#blog"; }

    file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: admin.php" . $anchor); exit;
}

if (isset($_GET['delete_blog'])) {
    $id = $_GET['delete_blog']; foreach($data['blog_posts'] as $key => $p) { if($p['id'] == $id) unset($data['blog_posts'][$key]); }
    $data['blog_posts'] = array_values($data['blog_posts']); file_put_contents($dataFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    header("Location: admin.php#blog"); exit;
}
$all_posts = !empty($data['blog_posts']) ? array_reverse($data['blog_posts']) : [];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrace | Golf Resort</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #004d40; --accent: #4caf50; --bg: #f8fafc; --border: #e2e8f0; --text-main: #1e293b; }
        body { background: var(--bg); font-family: 'Inter', sans-serif; color: var(--text-main); margin: 0; padding-top: 0; }
        .admin-sidebar { background: var(--primary); color: white; position: fixed; width: 100%; top: 0; z-index: 1000; padding: 15px 0; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); }
        .admin-sidebar .container { display: flex; justify-content: space-between; align-items: center; }
        .admin-nav-links a { color: #cbd5e1; text-decoration: none; font-size: 14px; font-weight: 500; padding: 8px 12px; border-radius: 6px; transition: 0.2s; }
        .admin-nav-links a:hover { color: white; background: rgba(255,255,255,0.1); }
        .admin-section { background: white; padding: 30px; margin-bottom: 30px; border-radius: 12px; border: 1px solid var(--border); box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .section-header { display: flex; align-items: center; gap: 12px; margin-bottom: 25px; border-bottom: 1px solid var(--border); padding-bottom: 15px; }
        .section-header h2 { margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--primary); text-align: left; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; color: #64748b; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.5px; }
        input[type="text"], input[type="file"], select, textarea { width: 100%; padding: 12px; border: 1px solid var(--accent); border-radius: 8px; font-family: 'Inter', sans-serif; font-size: 15px; color: var(--text-main); outline: none; transition: 0.2s; margin-top: 5px; }
        input:focus, textarea:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1); }
        textarea { height: 160px; resize: none; overflow-y: auto; }
        .textarea-small { height: 80px; }
        .btn-save { background: var(--accent); color: white; padding: 12px 24px; border-radius: 8px; border: none; font-weight: 600; cursor: pointer; transition: 0.2s; display: inline-flex; align-items: center; gap: 8px; }
        .btn-save:hover { background: #3d8b40; transform: translateY(-1px); }
        .post-row { display: flex; justify-content: space-between; align-items: center; padding: 16px; background: #fff; border: 1px solid var(--border); border-radius: 10px; margin-bottom: 10px; }
        .trainer-card-admin { display: grid; grid-template-columns: 80px 1fr auto; gap: 20px; background: #f8fafc; padding: 20px; border-radius: 10px; border: 1px solid var(--border); margin-bottom: 15px; align-items: center; }
        .preview-circle { width: 70px; height: 70px; border-radius: 50%; object-fit: cover; border: 2px solid white; }
        .table-header { padding: 0 20px; margin-bottom: 10px; font-size: 11px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1px; }
    </style>
</head>
<body>

    <header class="admin-sidebar">
        <div class="container">
            <span style="font-weight:700; font-size:1.1rem;">Vítejte v administraci</span>
            <nav class="admin-nav-links">
                <a href="#prices">Ceník</a>
                <a href="#trainers">Trenéři</a>
                <a href="#gallery">Galerie</a>
                <a href="#blog">Blog</a>
                <a href="index.php" target="_blank" style="color:var(--accent);">Web <i class="fas fa-external-link-alt"></i></a>
                <a href="?logout=true" style="color:#f87171;">Odhlásit</a>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 40px 0;">
        <div class="admin-section" id="prices">
            <div class="section-header"><i class="fas fa-tags"></i><h2>Ceník Členství</h2></div>
            <form method="post">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div class="form-group"><label>Plné členství</label><input type="text" name="prices[full_membership]" value="<?= $data['prices']['full_membership'] ?? '' ?>"></div>
                    <div class="form-group"><label>Studentské</label><input type="text" name="prices[student_membership]" value="<?= $data['prices']['student_membership'] ?? '' ?>"></div>
                    <div class="form-group"><label>Juniorské</label><input type="text" name="prices[junior_membership]" value="<?= $data['prices']['junior_membership'] ?? '' ?>"></div>
                    <div class="form-group"><label>Seniorské</label><input type="text" name="prices[senior_membership]" value="<?= $data['prices']['senior_membership'] ?? '' ?>"></div>
                </div>
                <button type="submit" name="save_prices" class="btn-save"><i class="fas fa-save"></i> Uložit ceny</button>
            </form>
        </div>

        <div class="admin-section" id="trainers">
            <div class="section-header"><i class="fas fa-user-friends"></i><h2>Trenéři</h2></div>
            
            <div class="table-header" style="display:grid; grid-template-columns: 100px 1fr 2fr 1fr 100px;">
                <span>Foto</span>
                <span>Jméno</span>
                <span>Bio</span>
                <span>Změnit foto</span>
                <span></span>
            </div>

            <?php foreach ($data['trainers'] as $index => $trainer): ?>
                <div class="trainer-card-admin">
                    <img src="<?= $trainer['image'] ?>" class="preview-circle">
                    <form method="post" enctype="multipart/form-data" style="display:grid; grid-template-columns: 1fr 2fr 1fr auto; gap:15px; align-items: center;">
                        <input type="hidden" name="trainer_index" value="<?= $index ?>">
                        <input type="text" name="name" value="<?= htmlspecialchars($trainer['name']) ?>">
                        <textarea name="bio" class="textarea-small"><?= htmlspecialchars($trainer['bio']) ?></textarea>
                        <input type="file" name="trainer_img" style="font-size: 10px; border:none; padding:0;">
                        <button type="submit" name="update_trainer" class="btn-save" style="padding:10px;"><i class="fas fa-sync"></i></button>
                    </form>
                    <form method="post" onsubmit="return confirm('Smazat?');">
                         <input type="hidden" name="trainer_index" value="<?= $index ?>">
                         <button type="submit" name="delete_trainer" style="background:none; border:none; color:#ef4444; cursor:pointer;"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </div>
            <?php endforeach; ?>
            <div style="background:#f1f5f9; padding:25px; border-radius:12px; margin-top:20px;">
                <h3 style="margin-top:0;">Nový trenér</h3>
                <form method="post" enctype="multipart/form-data">
                    <div class="form-group"><label>Jméno</label><input type="text" name="name" required></div>
                    <div class="form-group"><label>Bio</label><textarea name="bio" class="textarea-small" required></textarea></div>
                    <div class="form-group"><label>Foto</label><input type="file" name="trainer_img" required></div>
                    <button type="submit" name="add_trainer" class="btn-save">Přidat trenéra</button>
                </form>
            </div>
        </div>

        <div class="admin-section" id="gallery">
            <div class="section-header"><i class="fas fa-images"></i><h2>Fotogalerie</h2></div>
            <div style="display:grid; grid-template-columns: 1fr 1fr; gap:30px;">
                <div>
                    <h3 style="font-size:16px;">Vytvořit složku</h3>
                    <form method="post" enctype="multipart/form-data">
                        <div class="form-group"><label>Název galerie</label><input type="text" name="cat_title" required></div>
                        <div class="form-group"><label>Titulní obrázek</label><input type="file" name="cat_cover" required></div>
                        <button type="submit" name="add_category" class="btn-save">Vytvořit složku</button>
                    </form>
                </div>
                <div style="background:#f8fafc; padding:20px; border-radius:10px;">
                    <h3 style="font-size:16px;">Existující galerie</h3>
                    
                    <div class="table-header" style="display:grid; grid-template-columns: 1fr 1fr 100px; gap:10px; padding:0 10px;">
                        <span>Název složky</span>
                        <span>Úvodní foto</span>
                        <span></span>
                    </div>

                    <?php foreach($data['gallery_categories'] as $index => $cat): ?>
                        <div style="margin-bottom:20px; border-bottom:1px solid #e2e8f0; padding-bottom:15px; padding:10px;">
                            <form method="post" enctype="multipart/form-data" style="display:grid; grid-template-columns: 1fr 1fr auto auto; gap:10px; align-items:center;">
                                <input type="hidden" name="category_index" value="<?= $index ?>">
                                <input type="text" name="cat_title" value="<?= htmlspecialchars($cat['title']) ?>">
                                <input type="file" name="cat_cover" style="font-size:10px; border:none; padding:0;">
                                <button type="submit" name="update_category" class="btn-save" style="padding:8px;"><i class="fas fa-save"></i></button>
                                <button type="submit" name="delete_category" formmethod="post" onclick="return confirm('Smazat celou galerii?');" style="background:none; border:none; color:#ef4444; cursor:pointer;"><i class="fas fa-trash-alt"></i></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="background: #e8f5e9; padding: 20px; border-radius: 12px; margin-top: 20px;">
                <h3>Nahrát fotky do galerie</h3>
                <form method="post" enctype="multipart/form-data" style="display:flex; gap:15px; align-items:flex-end;">
                    <div class="form-group" style="flex:1; margin-bottom:0;"><label>Složka</label><select name="category_index"><?php foreach($data['gallery_categories'] as $index => $cat): ?><option value="<?= $index ?>"><?= $cat['title'] ?></option><?php endforeach; ?></select></div>
                    <div class="form-group" style="flex:1; margin-bottom:0;"><label>Fotografie</label><input type="file" name="photos[]" multiple required></div>
                    <button type="submit" name="upload_gallery_photos" class="btn-save">Nahrát</button>
                </form>
            </div>
        </div>

        <div class="admin-section" id="blog">
            <div class="section-header"><i class="fas fa-newspaper"></i><h2>Správa aktualit</h2></div>
            <form method="post" id="blogForm" style="background:#fffcf9; padding:30px; border-radius:12px; border:1px solid #fbbf24; margin-bottom:40px;">
                <h3 id="form-title" style="margin-top:0; color:#d97706;">Napsat nový článek</h3>
                <input type="hidden" name="blog_id" id="blog_id" value="">
                <div class="form-group"><label>Nadpis aktuality</label><input type="text" name="blog_title" id="blog_title" required></div>
                <div class="form-group"><label>Krátká upoutávka</label><textarea name="blog_teaser" id="blog_teaser" class="textarea-small" required></textarea></div>
                <div class="form-group"><label>Obsah článku</label><textarea name="blog_text" id="blog_text" required></textarea></div>
                <div style="display:flex; gap:12px;">
                    <button type="submit" name="save_blog" class="btn-save" id="submit-btn" style="background:#d97706;">Uložit a publikovat</button>
                    <button type="button" id="cancel-btn" onclick="resetBlogForm()" style="background:#64748b; color:white; border:none; padding:12px 20px; border-radius:8px; cursor:pointer; display:none;">Zrušit úpravu</button>
                </div>
            </form>
            <div style="background:#f1f5f9; padding:25px; border-radius:12px; margin-bottom:30px;">
                <h3>Připnuté na úvodu</h3>
                <form method="post" style="display:flex; gap:15px;">
                    <?php for($i=0; $i<3; $i++): ?>
                        <select name="featured[]" style="flex:1;">
                            <option value="">-- Pozice <?= $i+1 ?> --</option>
                            <?php foreach($data['blog_posts'] as $p): ?>
                                <option value="<?= $p['id'] ?>" <?= (isset($data['featured_ids'][$i]) && $data['featured_ids'][$i] == $p['id']) ? 'selected' : '' ?>><?= htmlspecialchars($p['title']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php endfor; ?>
                    <button type="submit" name="save_featured" class="btn-save">Uložit výběr</button>
                </form>
            </div>
            <h3>Historie článků</h3>
            <?php foreach($all_posts as $post): ?>
                <div class="post-row">
                    <div><b><?= htmlspecialchars($post['title']) ?></b><div style="font-size:12px; color:#64748b;"><?= $post['date'] ?></div></div>
                    <div style="display:flex; gap:10px;">
                        <button type="button" onclick="editBlog('<?= base64_encode(json_encode($post)) ?>')" style="background:#f1f5f9; border:1px solid #cbd5e1; padding:6px 12px; border-radius:6px; cursor:pointer;">Upravit</button>
                        <a href="?delete_blog=<?= $post['id'] ?>" onclick="return confirm('Smazat?');" style="color:#ef4444;"><i class="fas fa-trash-alt"></i></a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
    function editBlog(encodedData) {
        const post = JSON.parse(atob(encodedData));
        document.getElementById('blog_id').value = post.id;
        document.getElementById('blog_title').value = post.title;
        document.getElementById('blog_teaser').value = post.teaser;
        document.getElementById('blog_text').value = post.text;
        document.getElementById('form-title').innerText = "Úprava článku: " + post.title;
        document.getElementById('submit-btn').innerText = "Uložit změny";
        document.getElementById('cancel-btn').style.display = "inline-block";
        document.getElementById('blogForm').scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
    function resetBlogForm() {
        document.getElementById('blogForm').reset();
        document.getElementById('blog_id').value = "";
        document.getElementById('form-title').innerText = "Napsat nový článek";
        document.getElementById('submit-btn').innerText = "Uložit a publikovat";
        document.getElementById('cancel-btn').style.display = "none";
    }
    </script>
</body>
</html>