<?php
$title='Shop';
require 'partials/header.php';
require_login();

if(isset($_GET['add'])){
    $_SESSION['cart']=$_SESSION['cart']??[];
    $id=(int)$_GET['add'];
    $q=db()->prepare('SELECT id,name,stock FROM products WHERE id=?');
    $q->execute([$id]);
    $prod=$q->fetch(PDO::FETCH_ASSOC);
    if($prod && (int)$prod['stock']>0){
        $currentQty=(int)($_SESSION['cart'][$id]??0);
        if($currentQty < (int)$prod['stock']){
            $_SESSION['cart'][$id]=$currentQty+1;
            flash($prod['name'].' added to your cart.');
        }else flash('Only '.$prod['stock'].' left in stock.');
    }
    $back='shop.php';
    if(!empty($_GET['cat'])) $back.='?cat='.urlencode($_GET['cat']);
    header('Location: '.$back); exit;
}

$cat=trim((string)($_GET['cat']??''));
$search=trim((string)($_GET['q']??''));
$sort=$_GET['sort']??'featured';

$sql='SELECT * FROM products WHERE stock>0';
$params=[];
if($cat){$sql.=' AND category=?';$params[]=$cat;}
if($search){
    $sql.=' AND (name LIKE ? OR description LIKE ? OR category LIKE ?)';
    $like='%'.$search.'%'; $params[]=$like; $params[]=$like; $params[]=$like;
}
$sql.=$sort==='price_low'?' ORDER BY price ASC':($sort==='price_high'?' ORDER BY price DESC':' ORDER BY id ASC');
$q=db()->prepare($sql); $q->execute($params); $products=$q->fetchAll(PDO::FETCH_ASSOC);
$cats=db()->query('SELECT category,COUNT(*) total FROM products GROUP BY category ORDER BY category')->fetchAll(PDO::FETCH_ASSOC);
$cartCount=array_sum($_SESSION['cart']??[]);

$categoryImages=[
 'Food'=>'assets/shop/prod-1.jpg','Toys'=>'assets/shop/prod-2.jpg','Grooming'=>'assets/shop/prod-3.jpg',
 'Accessories'=>'assets/shop/prod-4.jpg','Care'=>'assets/shop/prod-5.jpg','Medicines'=>'assets/shop/prod-6.jpg'
];
?>
<div class="shop-shell">
  <section class="shop-hero-ui">
    <div class="shop-hero-copy">
      <span class="shop-kicker">PETCARE+ / EVERYDAY ESSENTIALS</span>
      <h1>Good care starts<br>with the <em>right things.</em></h1>
      <p>Food, toys, grooming, hygiene and everyday essentials selected to make pet care simpler.</p>
      <div class="shop-hero-features"><span>✓ Pet-first selection</span><span>✓ Clear product details</span><span>✓ Easy checkout</span></div>
      <div class="shop-hero-actions"><a class="btn" href="#products">Shop products →</a><a class="shop-cart-link" href="cart.php">Cart <b><?=e($cartCount)?></b></a></div>
    </div>
    <div class="shop-hero-image"><img src="https://images.unsplash.com/photo-1573435567032-ff5982925350?auto=format&fit=crop&w=1200&q=85" alt="Happy pets"><div class="hero-note">made for<br>everyday care</div></div>
  </section>

  <section class="shop-benefit-strip">
    <div><strong>Pet-first</strong><span>Useful everyday essentials</span></div>
    <div><strong>Fresh stock</strong><span>Availability from your catalog</span></div>
    <div><strong>Simple cart</strong><span>Add, review and checkout</span></div>
    <div><strong>Care support</strong><span>PetCare help when needed</span></div>
  </section>

  <div class="category-mini-grid">
    <a class="category-mini <?=!$cat?'active':''?>" href="shop.php"><img src="https://images.unsplash.com/photo-1573435567032-ff5982925350?auto=format&fit=crop&w=200&q=80" alt="All products"><div><strong>All products</strong><span><?=count($products)?> shown</span></div></a>
    <?php foreach($cats as $c): $name=$c['category']; ?>
      <a class="category-mini <?=$cat===$name?'active':''?>" href="?cat=<?=urlencode($name)?>"><img src="<?=e($categoryImages[$name]??'assets/shop/offer.jpg')?>" alt="<?=e($name)?>"><div><strong><?=e($name)?></strong><span><?=e($c['total'])?> products</span></div></a>
    <?php endforeach; ?>
  </div>

  <div class="shop-store-layout" id="products">
    <aside class="shop-sidebar">
      <div class="shop-side-card">
        <h3>Shop by category</h3>
        <a class="side-cat <?=!$cat?'selected':''?>" href="shop.php"><span>✦</span>All products<b><?=count($products)?></b></a>
        <?php foreach($cats as $c): $name=$c['category']; ?>
          <a class="side-cat <?=$cat===$name?'selected':''?>" href="?cat=<?=urlencode($name)?>"><span>•</span><?=e($name)?><b><?=e($c['total'])?></b></a>
        <?php endforeach; ?>
      </div>
      <div class="shop-side-card shop-filter">
        <h3>Quick search</h3>
        <form method="get"><input class="input" name="q" value="<?=e($search)?>" placeholder="Food, toy, grooming..."><button class="btn" style="width:100%;margin-top:9px">Search</button></form>
        <?php if($search || $cat): ?><a href="shop.php" style="font-size:11px;color:#0f5cfa;font-weight:700">Clear filters</a><?php endif; ?>
      </div>
      <div class="shop-offer"><img src="assets/shop/offer.jpg" alt="Pet care offer"><div><small>PetCare+ pick</small><strong>Everyday care</strong><span>Simple essentials for dogs & cats.</span><a href="#products">Browse now →</a></div></div>
    </aside>

    <section>
      <div class="shop-search-row">
        <div class="products-heading"><div><span class="shop-kicker">CURATED FOR PETS</span><h2><?= $cat?e($cat):'All essentials' ?></h2></div><a href="cart.php">View cart →</a></div>
        <div class="shop-sort"><form method="get"><input type="hidden" name="q" value="<?=e($search)?>"><input type="hidden" name="cat" value="<?=e($cat)?>"><label>Sort <select name="sort" onchange="this.form.submit()"><option value="featured" <?=$sort==='featured'?'selected':''?>>Featured</option><option value="price_low" <?=$sort==='price_low'?'selected':''?>>Price: low to high</option><option value="price_high" <?=$sort==='price_high'?'selected':''?>>Price: high to low</option></select></label></form></div>
      </div>

      <div class="products-shop-grid">
        <?php foreach($products as $p): $low=(int)$p['stock']<=5; $image=$p['image']?:('assets/shop/prod-'.max(1,min(12,(int)$p['id'])).'.jpg'); ?>
        <article class="shop-product-card reveal">
          <div class="shop-product-photo"><img src="<?=e($image)?>" alt="<?=e($p['name'])?>" loading="lazy"><span class="stock-badge <?=$low?'low':''?>"><?=$low?'Low stock':'In stock'?></span><button class="heart-btn" type="button" aria-label="Save product">♡</button></div>
          <div class="shop-product-body"><span class="product-cat-label"><?=e($p['category'])?></span><h3><a href="product.php?id=<?=$p['id']?>"><?=e($p['name'])?></a></h3><div class="stars">★★★★★ <small>PetCare selection</small></div><p class="muted" style="font-size:11px;line-height:1.55;margin:7px 0 0"><?=e($p['description'])?></p><div class="shop-price-row"><strong>₹<?=e(number_format((float)$p['price'],0))?></strong></div><a class="add-cart-btn" href="?add=<?=$p['id']?><?= $cat?'&cat='.urlencode($cat):'' ?>">Add to cart</a></div>
        </article>
        <?php endforeach; ?>
      </div>
      <?php if(!$products): ?><div class="card empty" style="margin-top:18px">No products match your search. <a href="shop.php" style="color:#0f5cfa;font-weight:700">View all products</a></div><?php endif; ?>
    </section>
  </div>
</div>
<?php require 'partials/footer.php'; ?>
