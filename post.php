<?php 
include 'header.php';
$data = json_decode(file_get_contents('data/site_data.json'), true);
$post = null;

if (isset($_GET['id'])) {
    foreach ($data['blog_posts'] as $p) {
        if ($p['id'] == $_GET['id']) { $post = $p; break; }
    }
}

if (!$post): echo "Příspěvek nenalezen."; exit; endif;
?>

<article class="container" style="padding-top: 120px; padding-bottom: 80px; max-width: 800px;">
    <img src="<?= $post['image'] ?>" style="width:100%; border-radius:15px; margin-bottom:30px;">
    <p style="color: #4caf50; font-weight: bold;"><?= $post['date'] ?></p>
    <h1 style="font-size: 3em; margin-bottom: 20px;"><?= $post['title'] ?></h1>
    <div style="line-height: 1.8; font-size: 1.1em; white-space: pre-wrap;"><?= $post['text'] ?></div>
    
    <div style="margin-top: 50px;">
        <a href="blog.php" style="color: #004d40; font-weight: bold;"><i class="fas fa-arrow-left"></i> Zpět na přehled</a>
    </div>
</article>

<?php include 'footer.php'; ?>