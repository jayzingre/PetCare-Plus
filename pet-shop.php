<?php
$title='Pet Shop'; require_once 'partials/header.php';
$categories=[
 ['Food','🥣','assets/shop/cat-1.jpg','Daily nutrition for dogs, cats and growing companions.'],
 ['Toys','🧸','assets/shop/cat-2.jpg','Play, enrichment and interactive toys.'],
 ['Clothes','👕','assets/shop/cat-3.jpg','Cute, comfortable outfits and everyday wear.'],
 ['Grooming','🧴','assets/shop/cat-4.jpg','Brushes, shampoos and grooming essentials.'],
 ['Accessories','🦮','assets/shop/cat-5.jpg','Collars, leads, beds, bowls and more.'],
 ['Health & Care','💊','assets/shop/cat-6.jpg','Dental, hygiene and everyday wellness care.']
];
?>
<section class="pet-shop-landing">
  <div class="pet-shop-tagline">Find exactly what your companion needs.</div>
  <div class="pet-shop-grid">
    <?php foreach($categories as $c): ?>
      <a class="pet-shop-tile reveal" href="shop.php?cat=<?=urlencode($c[0])?>">
        <img src="<?=e($c[2])?>" alt="<?=e($c[0])?>">
        <span class="pet-shop-overlay"></span>
        <div class="pet-shop-content"><div><span class="pet-shop-icon"><?=e($c[1])?></span><h2><?=e($c[0])?></h2><p><?=e($c[3])?></p></div><b class="pet-shop-arrow">→</b></div>
      </a>
    <?php endforeach; ?>
  </div>
</section>
<?php require_once 'partials/footer.php'; ?>
